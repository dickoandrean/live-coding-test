<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_barang_nasional_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permintaan_barang_nasional_id')
                ->constrained('permintaan_barang_nasionals')
                ->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedInteger('qty_requested');
            $table->unsignedInteger('qty_approved')->nullable();
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();

            $table->index(['permintaan_barang_nasional_id', 'product_id'], 'pbn_items_pbn_product_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_barang_nasional_items');
    }
};
