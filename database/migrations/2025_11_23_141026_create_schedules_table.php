<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('instructor_id'); // FK ke users
            $table->string('day');       // Hari
            $table->string('time');      // Waktu
            $table->string('course');    // Nama kursus
            $table->string('room');      // Ruangan
            $table->integer('student_count')->default(0); // jumlah siswa
            $table->timestamps();

            $table->foreign('instructor_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
