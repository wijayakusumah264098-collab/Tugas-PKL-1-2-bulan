<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('debtors', function (Blueprint $table) {
                $table->string('status', 50)->default('LANCAR')->change();
            });
            return;
        }

        DB::statement("ALTER TABLE debtors MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'LANCAR'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE debtors MODIFY COLUMN status ENUM('LANCAR', 'PERHATIAN', 'MACET') NOT NULL DEFAULT 'LANCAR'");
    }
};
