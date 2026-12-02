<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->get();

        return response()->json(['data' => $vouchers]);
    }

    public function validateCode(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string'],
            'subtotal' => ['required', 'integer', 'min:0'],
        ]);

        $voucher = Voucher::where('code', strtoupper(trim($data['code'])))->first();

        if (! $voucher || ! $voucher->is_active || ($voucher->expires_at && $voucher->expires_at->isPast())) {
            throw ValidationException::withMessages([
                'code' => ['Kode voucher tidak valid atau sudah kedaluwarsa.'],
            ]);
        }

        if ($data['subtotal'] < $voucher->min_purchase) {
            throw ValidationException::withMessages([
                'code' => ["Minimal belanja untuk voucher ini adalah Rp ".number_format($voucher->min_purchase, 0, ',', '.').'.'],
            ]);
        }

        $discount = $voucher->calculateDiscount((int) $data['subtotal']);

        return response()->json([
            'message' => 'Voucher berhasil diterapkan!',
            'data' => [
                'code' => $voucher->code,
                'discount_amount' => $discount,
            ],
        ]);
    }
}
