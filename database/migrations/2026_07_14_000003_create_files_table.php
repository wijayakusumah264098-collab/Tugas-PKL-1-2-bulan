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
        Schema::create('files', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g., DR-09221
            $table->string('debtor_id');
            $table->string('collateral_id')->nullable();
            $table->string('tipe_produk'); // e.g., Kredit Usaha Rakyat, KPR Griya
            $table->string('nomor_rekening')->unique();
            $table->string('cif');
            $table->string('periode_pelaporan');
            $table->string('branch_cabang');
            $table->string('ruang');
            $table->string('lemari');
            $table->string('rak');
            $table->string('baris');
            $table->text('keterangan_tambahan')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('has_physical_file')->default(false);
            $table->date('tanggal_masuk');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('debtor_id')->references('id')->on('debtors')->onDelete('cascade');
            $table->foreign('collateral_id')->references('id')->on('collaterals')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
