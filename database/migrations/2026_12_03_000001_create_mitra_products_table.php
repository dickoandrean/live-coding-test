<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_id')->constrained('mitras')->cascadeOnDelete();
            $table->string('sku', 40)->unique();
            $table->string('name');
            $table->string('unit', 20)->default('pcs');
            $table->decimal('harga_modal', 15, 2);
            $table->decimal('harga_jual', 15, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['mitra_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_products');
    }
};
