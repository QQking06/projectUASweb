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
    Schema::create('teaching_histories', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('instructor_id');
        $table->string('kursus');
        $table->string('periode');        // contoh: "Jan - Mar 2024"
        $table->integer('jumlah_siswa');
        $table->string('status')->default('Selesai'); // selesai / aktif
        $table->timestamps();

        $table->foreign('instructor_id')->references('id')->on('users');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teaching_histories');
    }
};
