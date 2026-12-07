<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_barang_nasionals', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pbn', 40)->unique();
            $table->foreignId('outlet_id')->constrained('outlets')->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_permintaan');
            $table->dateTime('approved_at')->nullable();
            $table->string('status', 30)->default('draft');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['outlet_id', 'status', 'tanggal_permintaan'], 'pbn_outlet_status_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_barang_nasionals');
    }
};
