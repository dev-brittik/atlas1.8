<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            // Polymorphic columns — mirrors the appointments table pattern since
            // this project has no single listings table (car_listings, beauty_listings, etc.)
            $table->unsignedBigInteger('listing_id');
            $table->string('listing_type');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('code')->nullable()->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('discount_type', ['percentage', 'fixed']);
            $table->decimal('discount_value', 8, 2);
            $table->datetime('start_date');
            $table->datetime('expiry_date');
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->index(['listing_id', 'listing_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
