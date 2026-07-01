<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->enum('criteria', ['all', 'new_user', 'specific_users'])->default('all')->after('status');
            $table->text('allowed_users')->nullable()->after('criteria');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn(['criteria', 'allowed_users']);
        });
    }
};
