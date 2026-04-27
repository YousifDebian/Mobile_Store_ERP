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
        Schema::create('products', function (Blueprint $table) {
            // Fields
            $table->id('product_id');
            $table->string('SKU', 50)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->decimal('cost_price', 10, 2);
            $table->integer('quantity');
            $table->timestamps();
            $table->softDeletes();

            // Foreign key - FIXED ✅
            $table->unsignedBigInteger('inventory_id');
            $table->foreign('inventory_id')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
