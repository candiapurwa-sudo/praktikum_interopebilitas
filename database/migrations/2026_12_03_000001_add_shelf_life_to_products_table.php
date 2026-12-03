<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->timestamp('harvest_date')->nullable()->after('moderation_status');
            $table->unsignedInteger('shelf_life_days')->nullable()->after('harvest_date');
            $table->timestamp('expiry_date')->nullable()->after('shelf_life_days');
            $table->string('storage_condition', 40)->nullable()->after('expiry_date');
            $table->string('batch_code', 40)->nullable()->after('storage_condition');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'harvest_date',
                'shelf_life_days',
                'expiry_date',
                'storage_condition',
                'batch_code',
            ]);
        });
    }
};
