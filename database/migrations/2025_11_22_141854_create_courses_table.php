<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');                  // nama kursus
            $table->string('duration');              // durasi: "3 Bulan"
            $table->string('price');                 // harga format "Rp 2.000.000"
            $table->unsignedBigInteger('instructor_id'); // FK ke users.id
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('instructor_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
