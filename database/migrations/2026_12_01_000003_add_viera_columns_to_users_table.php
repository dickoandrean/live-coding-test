<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('outlet_id')->nullable()->after('password')->constrained('outlets')->nullOnDelete();
            $table->foreignId('mitra_id')->nullable()->after('outlet_id')->constrained('mitras')->nullOnDelete();
            $table->json('panel_access')->nullable()->after('mitra_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('outlet_id');
            $table->dropConstrainedForeignId('mitra_id');
            $table->dropColumn('panel_access');
        });
    }
};
