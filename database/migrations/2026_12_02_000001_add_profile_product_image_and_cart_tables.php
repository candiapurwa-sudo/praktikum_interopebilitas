<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('role');
            $table->string('address', 255)->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('address');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('subcategory', 60)->nullable()->after('category');
            $table->string('image')->nullable()->after('location');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('recipient_phone', 30)->nullable()->after('shipping_address');
            $table->string('payment_method', 30)->default('transfer')->after('recipient_phone');
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();

            $table->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['recipient_phone', 'payment_method']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['subcategory', 'image']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'avatar']);
        });
    }
};
