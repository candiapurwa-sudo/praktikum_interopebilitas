<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LedgerEntry;
use App\Models\Order;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SellerReportController extends Controller
{
    private function availableBalance(int $sellerId): int
    {
        $totalNet = (int) LedgerEntry::where('seller_id', $sellerId)->sum('net_seller_amount');
        $reserved = (int) Withdrawal::where('seller_id', $sellerId)
            ->whereIn('status', ['pending', 'approved'])
            ->sum('amount');

        return max(0, $totalNet - $reserved);
    }

    public function summary(Request $request)
    {
        $user = $request->user();
        $ledgerQuery = LedgerEntry::query();

        if (! $user->isAdmin()) {
            $ledgerQuery->where('seller_id', $user->id);
        }

        $gross = (int) (clone $ledgerQuery)->sum('gross_amount');
        $fee = (int) (clone $ledgerQuery)->sum('platform_fee');
        $net = (int) (clone $ledgerQuery)->sum('net_seller_amount');
        $count = (int) (clone $ledgerQuery)->count();

        $heldEscrow = (int) Order::where('escrow_status', 'held')
            ->whereIn('status', ['paid', 'shipped'])
            ->when(! $user->isAdmin(), fn ($q) => $q->whereHas('product', fn ($pq) => $pq->where('user_id', $user->id)))
            ->sum('total_price');

        $daily = (clone $ledgerQuery)
            ->selectRaw('DATE(created_at) as day, SUM(gross_amount) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->limit(7)
            ->get();

        return response()->json([
            'data' => [
                'settled_orders_count' => $count,
                'gross_amount' => $gross,
                'platform_fee' => $fee,
                'net_seller_amount' => $net,
                'held_escrow_amount' => $heldEscrow,
                'available_balance' => $user->isAdmin() ? $net : $this->availableBalance($user->id),
                'daily_revenue' => $daily,
            ],
        ]);
    }

    public function exportCsv(Request $request)
    {
        $user = $request->user();
        $entries = LedgerEntry::with('order:id,product_name,quantity,payment_method,status,created_at')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('seller_id', $user->id))
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-penjualan-taniniaga.csv"',
        ];

        return response()->stream(function () use ($entries) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Order ID', 'Produk', 'Jumlah', 'Metode', 'Status', 'Bruto (Rp)', 'Komisi Platform (Rp)', 'Bersih Penjual (Rp)', 'Tanggal']);

            foreach ($entries as $e) {
                fputcsv($out, [
                    $e->order_id,
                    $e->order?->product_name ?? '-',
                    $e->order?->quantity ?? 0,
                    $e->order?->payment_method ?? '-',
                    $e->order?->status ?? '-',
                    $e->gross_amount,
                    $e->platform_fee,
                    $e->net_seller_amount,
                    $e->created_at?->toDateTimeString(),
                ]);
            }

            fclose($out);
        }, 200, $headers);
    }

    public function withdrawals(Request $request)
    {
        $user = $request->user();
        $query = Withdrawal::with('seller:id,name,email')->latest();

        if (! $user->isAdmin()) {
            $query->where('seller_id', $user->id);
        }

        return response()->json([
            'data' => $query->get(),
            'available_balance' => $this->availableBalance($user->id),
        ]);
    }

    public function requestWithdrawal(Request $request)
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['petani', 'admin'], true), 403, 'Hanya penjual atau admin yang dapat mengajukan penarikan dana.');

        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:10000'],
            'bank_name' => ['required', 'string', 'max:80'],
            'account_number' => ['required', 'string', 'min:5', 'max:50'],
        ]);

        $withdrawal = DB::transaction(function () use ($user, $data) {
            $available = $this->availableBalance($user->id);

            if ($data['amount'] > $available) {
                throw ValidationException::withMessages([
                    'amount' => ["Saldo tersedia tidak mencukupi (tersedia: Rp {$available})."],
                ]);
            }

            return Withdrawal::create([
                'seller_id' => $user->id,
                'amount' => $data['amount'],
                'bank_name' => $data['bank_name'],
                'account_number' => $data['account_number'],
                'status' => 'pending',
            ]);
        });

        return response()->json([
            'message' => 'Pengajuan penarikan dana berhasil dibuat.',
            'data' => $withdrawal,
        ], 201);
    }

    public function processWithdrawal(int $id, Request $request)
    {
        $user = $request->user();
        abort_unless($user->isAdmin(), 403, 'Hanya admin yang dapat memproses penarikan dana.');

        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        $withdrawal = Withdrawal::findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => ['Pengajuan penarikan dana ini sudah diproses sebelumnya.'],
            ]);
        }

        $withdrawal->update([
            'status' => $data['status'],
            'processed_by' => $user->id,
            'processed_at' => now(),
        ]);

        return response()->json([
            'message' => "Penarikan dana berhasil di-{$data['status']}.",
            'data' => $withdrawal->fresh('seller:id,name'),
        ]);
    }
}
