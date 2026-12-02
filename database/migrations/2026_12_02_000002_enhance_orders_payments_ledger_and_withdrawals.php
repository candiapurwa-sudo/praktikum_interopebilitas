<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('product_name')->nullable()->after('product_id');
            $table->unsignedBigInteger('unit_price')->nullable()->after('product_name');
            $table->string('courier', 60)->nullable()->after('payment_method');
            $table->string('tracking_number', 100)->nullable()->after('courier');
            $table->timestamp('cancelled_at')->nullable()->after('tracking_number');
            $table->timestamp('completed_at')->nullable()->after('cancelled_at');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('reference_id', 80)->unique();
            $table->string('method', 30)->default('qris');
            $table->unsignedBigInteger('amount');
            $table->string('status', 30)->default('pending'); // pending | paid | expired | failed
            $table->text('qris_payload')->nullable();
            $table->string('idempotency_key', 100)->nullable()->unique();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('gross_amount');
            $table->unsignedBigInteger('platform_fee');
            $table->unsignedBigInteger('net_seller_amount');
            $table->decimal('commission_rate', 5, 4);
            $table->timestamps();
        });

        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('amount');
            $table->string('bank_name', 80);
            $table->string('account_number', 50);
            $table->string('status', 30)->default('pending'); // pending | approved | rejected
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('payments');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'product_name',
                'unit_price',
                'courier',
                'tracking_number',
                'cancelled_at',
                'completed_at',
            ]);
        });
    }
};
