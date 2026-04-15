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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rice_id');
            $table->integer('quantity_kg');
            $table->decimal('price_at_purchase', 8, 2);
            $table->decimal('total_amount', 10, 2);
            $table->string('status')->default('Unpaid');
            $table->timestamps();
            $table->foreign('rice_id')->references('id')->on('rices')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
