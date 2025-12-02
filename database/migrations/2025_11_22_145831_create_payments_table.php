<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');   // user role = Siswa
            $table->unsignedBigInteger('class_id');     // class id
            $table->unsignedBigInteger('amount');       // stored as integer (Rp without punctuation)
            $table->string('method');                   // Transfer | Tunai | Kartu Kredit
            $table->string('status');                   // Lunas | Pending | Cicilan
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
