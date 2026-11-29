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
        Schema::table('debtors', function (Blueprint $table) {
            $table->string('nomor_rekening')->nullable()->after('id');
            $table->string('cif')->nullable()->after('nomor_rekening');
            $table->string('foto_penerimaan_agunan')->nullable()->after('status');
            $table->text('keterangan')->nullable()->after('foto_penerimaan_agunan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('debtors', function (Blueprint $table) {
            $table->dropColumn(['nomor_rekening', 'cif', 'foto_penerimaan_agunan', 'keterangan']);
        });
    }
};
