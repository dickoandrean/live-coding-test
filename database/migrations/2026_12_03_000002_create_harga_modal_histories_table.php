<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_modal_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_product_id')->constrained('mitra_products')->cascadeOnDelete();
            $table->decimal('harga_modal_lama', 15, 2);
            $table->decimal('harga_modal_baru', 15, 2);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->dateTime('changed_at');
            $table->timestamps();

            $table->index(['mitra_product_id', 'changed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_modal_histories');
    }
};
