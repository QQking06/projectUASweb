<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();

            // relasi ke users.id
            $table->unsignedBigInteger('user_id');

            // data tambahan yang ada di desain ERD
            $table->string('specialization')->nullable(); // contoh: Piano, Gitar, Vokal
            $table->string('phone')->nullable();
            $table->integer('experience')->nullable(); // tahun pengalaman
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

            $table->timestamps();
            $table->softDeletes();

            // foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
