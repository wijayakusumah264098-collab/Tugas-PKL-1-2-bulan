<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('unit_kerja')->nullable()->after('role')->index();
        });

        Schema::table('debtors', function (Blueprint $table) {
            $table->string('unit_kerja')->nullable()->after('lokasi_wilayah')->index();
        });

        Schema::table('files', function (Blueprint $table) {
            $table->string('unit_kerja')->nullable()->after('branch_cabang')->index();
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('unit_kerja')->nullable()->after('description')->index();
        });

        // Backfill existing CS / SUPERVISOR accounts without unit_kerja
        DB::table('users')
            ->whereIn(DB::raw('UPPER(role)'), ['CS', 'SUPERVISOR'])
            ->whereNull('unit_kerja')
            ->update(['unit_kerja' => 'BRI Unit Karanganyar Subang']);

        // Backfill existing files and debtors from branch_cabang where available
        $files = DB::table('files')->select('id', 'debtor_id', 'branch_cabang')->get();
        foreach ($files as $file) {
            $branch = trim((string) ($file->branch_cabang ?? ''));
            if ($branch === '') {
                $unit = 'BRI Unit Karanganyar Subang';
            } elseif (str_starts_with($branch, 'BRI ')) {
                $unit = $branch;
            } elseif ($branch === 'Kantor Cabang Bandung') {
                $unit = 'BRI Kantor Cabang Bandung Asia Afrika';
            } else {
                $unit = 'BRI ' . $branch;
            }

            DB::table('files')
                ->where('id', $file->id)
                ->whereNull('unit_kerja')
                ->update(['unit_kerja' => $unit]);

            if ($file->debtor_id) {
                DB::table('debtors')
                    ->where('id', $file->debtor_id)
                    ->whereNull('unit_kerja')
                    ->update(['unit_kerja' => $unit]);
            }
        }

        DB::table('debtors')
            ->whereNull('unit_kerja')
            ->update(['unit_kerja' => 'BRI Unit Karanganyar Subang']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['unit_kerja']);
            $table->dropColumn('unit_kerja');
        });

        Schema::table('files', function (Blueprint $table) {
            $table->dropIndex(['unit_kerja']);
            $table->dropColumn('unit_kerja');
        });

        Schema::table('debtors', function (Blueprint $table) {
            $table->dropIndex(['unit_kerja']);
            $table->dropColumn('unit_kerja');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['unit_kerja']);
            $table->dropColumn('unit_kerja');
        });
    }
};
