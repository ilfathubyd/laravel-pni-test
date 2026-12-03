<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('transaction_detail_id')
                ->constrained('stock_transaction_details')
                ->restrictOnDelete();

            $table->enum('movement_type', ['IN', 'OUT']);

            $table->decimal('quantity', 15, 3);

            $table->decimal('stock_before', 15, 3);

            $table->decimal('stock_after', 15, 3);

            $table->timestamps();

            $table->unique('transaction_detail_id');

            $table->index(['product_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};  