<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // Relasi ke classes (kelas yang diampu instruktur)
            $table->unsignedBigInteger('class_id');

            // Relasi ke users (siswa)
            $table->unsignedBigInteger('student_id');

            // Tanggal absensi
            $table->date('date');

            // Status: Hadir / Izin / Sakit / Alpa
            $table->string('status')->default('Hadir');

            // Catatan opsional
            $table->string('note')->nullable();

            $table->timestamps();

            // FOREIGN KEY
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
    }
};
