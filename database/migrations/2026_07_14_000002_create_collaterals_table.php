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
        Schema::create('collaterals', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g., AGN-2023-0801
            $table->string('debtor_id');
            $table->string('jenis'); // e.g., Rumah Tinggal, Toyota Alphard
            $table->decimal('nilai_taksasi', 18, 2);
            $table->string('nomor_agunan'); // sertifikat / bpkb
            $table->string('nama_pemilik');
            $table->enum('status_verifikasi', ['Diverifikasi', 'Menunggu', 'Audit Ulang'])->default('Menunggu');
            $table->date('tanggal_audit')->nullable();
            $table->timestamps();

            $table->foreign('debtor_id')->references('id')->on('debtors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collaterals');
    }
};
