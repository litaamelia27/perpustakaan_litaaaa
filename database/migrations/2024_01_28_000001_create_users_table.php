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
        Schema::create('users', function (Blueprint $table) {
            $table->id('UserID');
            $table->string('Username', 255)->unique();
            $table->string('Password', 255);
            $table->string('Email', 255)->unique();
            $table->string('NamaLengkap', 255);
            $table->text('Alamat')->nullable();
            $table->enum('Role', ['administrator', 'petugas', 'peminjam'])->default('peminjam');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
