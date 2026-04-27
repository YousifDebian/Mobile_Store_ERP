<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_id');

            $table->enum('order_status', ['Pending', 'Shipped', 'Cancelled'])
                ->default('Pending');

            $table->decimal('total_price', 12, 2);
            $table->string('total_amount', 30);
            $table->dateTime('order_date');

            $table->foreignId('user_id')
                ->constrained('users', 'user_id')
                ->onDelete('restrict');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
