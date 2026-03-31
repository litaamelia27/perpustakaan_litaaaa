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
        // For MariaDB/MySQL, it's safer to use raw statements or recreate the column if doctrine/dbal has issues with enums/string defaults
        // Since it's a string column (not enum), we don't strictly *need* a migration unless we want to change the length or comment.
        // It's currently string('StatusPeminjaman', 50)->default('dipinjam');
        // Let's just update the comment to reflect the new statuses
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->string('StatusPeminjaman', 50)->default('dipinjam')->comment('menunggu_persetujuan, dipinjam, ditolak, menunggu_pengembalian, dikembalikan, terlambat')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->string('StatusPeminjaman', 50)->default('dipinjam')->comment('dipinjam, dikembalikan, terlambat')->change();
        });
    }
};
