<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
{
    Schema::table('student_class', function (Blueprint $table) {
        // ⛔️ JANGAN DROP FOREIGN KEY APAPUN
        // karena di database sudah tidak ada FK lama

        // Tambahkan FK baru yang benar
        $table->foreign('class_id')
              ->references('id')->on('classes')
              ->onDelete('cascade');

        $table->foreign('student_id')
              ->references('id')->on('users')
              ->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('student_class', function (Blueprint $table) {
        $table->dropForeign(['class_id']);
        $table->dropForeign(['student_id']);
    });
}

};
