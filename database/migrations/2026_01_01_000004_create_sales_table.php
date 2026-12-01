<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('restrict');
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->onDelete('set null');
            $table->foreignId('sold_by')
                ->constrained('users', 'id')
                ->onDelete('restrict');
            $table->integer('quantity');
            $table->decimal('total_price', 10, 2);
            $table->datetime('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
