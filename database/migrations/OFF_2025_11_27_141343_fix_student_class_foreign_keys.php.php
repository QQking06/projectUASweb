<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('student_class', function (Blueprint $table) {

            // 1. DROP foreign key existing (jika ada)
            try {
                $table->dropForeign(['student_id']);
            } catch (\Exception $e) {}

            try {
                $table->dropForeign(['class_id']);
            } catch (\Exception $e) {}

            // 2. Tambahkan foreign key yang benar
            $table->foreign('student_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->foreign('class_id')
                ->references('id')->on('classes')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('student_class', function (Blueprint $table) {

            // Drop FK yang benar
            $table->dropForeign(['student_id']);
            $table->dropForeign(['class_id']);

            // Tambahkan lagi foreign key lama (untuk rollback)
            $table->foreign('student_id')
                ->references('id')->on('students')
                ->onDelete('cascade');

            $table->foreign('class_id')
                ->references('id')->on('class_schedules')
                ->onDelete('cascade');
        });
    }
};
