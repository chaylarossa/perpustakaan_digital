<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('delivery_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('delivery_address');
            $table->string('phone_number');
            $table->string('delivery_speed')->default('regular'); // 'regular' or 'express'
            $table->decimal('delivery_cost', 10, 2)->default(0);
            $table->decimal('base_cost', 10, 2)->default(15000); // Biaya dasar pengiriman
            $table->decimal('express_cost', 10, 2)->default(30000); // Biaya express
            $table->text('delivery_notes')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'on_delivery', 'delivered'])->default('pending');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_requests');
    }
};
