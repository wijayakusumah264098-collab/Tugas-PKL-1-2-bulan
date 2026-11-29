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
            $table->string('no_sph')->nullable()->after('cif');
            $table->date('tanggal_pencairan')->nullable()->after('no_sph');
            $table->date('tanggal_jatuh_tempo')->nullable()->after('tanggal_pencairan');
            $table->string('status_dokumen', 50)->default('MENUNGGU VERIFIKASI')->after('status');
            $table->text('catatan_penolakan')->nullable()->after('keterangan');
            $table->unsignedBigInteger('submitted_by')->nullable()->after('catatan_penolakan');
            $table->unsignedBigInteger('verified_by')->nullable()->after('submitted_by');
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('debtors', function (Blueprint $table) {
            $table->dropColumn([
                'no_sph',
                'tanggal_pencairan',
                'tanggal_jatuh_tempo',
                'status_dokumen',
                'catatan_penolakan',
                'submitted_by',
                'verified_by',
                'verified_at',
            ]);
        });
    }
};
