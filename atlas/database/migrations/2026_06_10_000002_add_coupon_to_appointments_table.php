<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('coupon_code')->nullable()->after('zoom_link');
            $table->unsignedBigInteger('coupon_id')->nullable()->after('coupon_code');
            $table->decimal('discount_amount', 8, 2)->nullable()->after('coupon_id');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['coupon_code', 'coupon_id', 'discount_amount']);
        });
    }
};
