<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');     // siswa (users)
            $table->unsignedBigInteger('instructor_id');  // instruktur (users)
            $table->unsignedBigInteger('class_id');       // kelas instruktur
            $table->unsignedInteger('week');              // minggu ke berapa
            $table->unsignedInteger('score');             // nilai 0-100
            $table->string('feedback')->nullable();
            $table->date('date');                         // tanggal penilaian
            $table->timestamps();

            // RELASI
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('instructor_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
