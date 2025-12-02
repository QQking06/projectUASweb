<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin','instruktur','siswa','manajer'])->default('siswa');
            $table->string('phone')->nullable();
            $table->enum('status', ['Aktif','Nonaktif'])->default('Aktif');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes(); // soft delete sesuai permintaan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};