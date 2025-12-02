<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('class_schedules', function (Blueprint $table) {
    $table->id(); // unsignedBigInteger
    $table->unsignedBigInteger('instructor_id');
    $table->string('hari');
    $table->string('waktu');
    $table->string('kursus');
    $table->string('ruangan');
    $table->timestamps();

    $table->foreign('instructor_id')
          ->references('id')->on('users')
          ->onDelete('cascade');
});

}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};
