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
        Schema::create('debtors', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g., DB-98210
            $table->string('name');
            $table->string('sector');
            $table->decimal('total_plafon', 18, 2);
            $table->string('lokasi_wilayah');
            $table->enum('status', ['LANCAR', 'PERHATIAN', 'MACET'])->default('LANCAR');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debtors');
    }
};
