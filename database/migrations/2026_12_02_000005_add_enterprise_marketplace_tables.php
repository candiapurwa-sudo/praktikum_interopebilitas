<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('kyc_status', 30)->default('unverified')->after('avatar'); // unverified | pending | verified
            $table->string('kyc_document')->nullable()->after('kyc_status');
            $table->string('store_name', 120)->nullable()->after('kyc_document');
            $table->boolean('store_verified')->default(false)->after('store_name');
            $table->unsignedBigInteger('paylater_limit')->default(0)->after('store_verified');
            $table->string('otp_code', 10)->nullable()->after('paylater_limit');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('province', 80)->nullable()->after('location');
            $table->string('shipping_type', 30)->default('reguler_instan')->after('province'); // kargo_truk | reguler_instan
            $table->unsignedInteger('weight_kg')->default(1)->after('shipping_type');
            $table->json('variants')->nullable()->after('weight_kg');
            $table->json('wholesale_tiers')->nullable()->after('variants');
            $table->json('media_gallery')->nullable()->after('wholesale_tiers');
            $table->string('video_url')->nullable()->after('media_gallery');
            $table->boolean('is_flash_sale')->default(false)->after('video_url');
            $table->timestamp('flash_sale_end')->nullable()->after('is_flash_sale');
            $table->string('moderation_status', 30)->default('approved')->after('flash_sale_end'); // approved | pending | rejected
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('variant_selected', 80)->nullable()->after('unit_price');
            $table->unsignedBigInteger('shipping_cost')->default(0)->after('total_price');
            $table->unsignedBigInteger('insurance_cost')->default(0)->after('shipping_cost');
            $table->string('voucher_code', 40)->nullable()->after('insurance_cost');
            $table->unsignedBigInteger('discount_amount')->default(0)->after('voucher_code');
            $table->string('escrow_status', 30)->default('held')->after('status'); // held | released | refunded
        });

        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label', 50)->default('Rumah');
            $table->string('recipient_name', 120);
            $table->string('phone', 30);
            $table->string('province', 80);
            $table->string('address', 255);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('discount_type', 20)->default('percent'); // percent | fixed
            $table->unsignedBigInteger('discount_value');
            $table->unsignedBigInteger('min_purchase')->default(0);
            $table->unsignedBigInteger('max_discount')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('offer_price')->nullable();
            $table->unsignedInteger('offer_qty')->nullable();
            $table->string('offer_status', 20)->default('none'); // none | pending | accepted | rejected
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->string('reason', 120);
            $table->text('description');
            $table->string('status', 30)->default('open'); // open | resolved_refund | resolved_release | rejected
            $table->text('resolution_note')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disputes');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('user_addresses');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'variant_selected',
                'shipping_cost',
                'insurance_cost',
                'voucher_code',
                'discount_amount',
                'escrow_status',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'province',
                'shipping_type',
                'weight_kg',
                'variants',
                'wholesale_tiers',
                'media_gallery',
                'video_url',
                'is_flash_sale',
                'flash_sale_end',
                'moderation_status',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'kyc_status',
                'kyc_document',
                'store_name',
                'store_verified',
                'paylater_limit',
                'otp_code',
            ]);
        });
    }
};
