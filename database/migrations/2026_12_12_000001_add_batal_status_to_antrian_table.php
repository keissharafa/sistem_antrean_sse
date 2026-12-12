<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('antrian')) {
            DB::statement("ALTER TABLE antrian MODIFY COLUMN status ENUM('menunggu', 'dipanggil', 'terlambat', 'selesai', 'batal') NULL DEFAULT 'menunggu'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('antrian')) {
            DB::statement("ALTER TABLE antrian MODIFY COLUMN status ENUM('menunggu', 'dipanggil', 'terlambat', 'selesai') NULL DEFAULT 'menunggu'");
        }
    }
};
