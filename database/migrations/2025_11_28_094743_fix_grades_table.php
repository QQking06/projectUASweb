<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {

            // Jika kolom feedback terlalu pendek, kita ubah ke TEXT
            if (Schema::hasColumn('grades', 'feedback')) {
                $table->text('feedback')->nullable()->change();
            }

            // Pastikan kolom week dan score tidak error
            if (!Schema::hasColumn('grades', 'week')) {
                $table->unsignedInteger('week')->after('instructor_id');
            }

            if (!Schema::hasColumn('grades', 'score')) {
                $table->unsignedInteger('score')->after('week');
            }

            // Jika kolom date belum ada
            if (!Schema::hasColumn('grades', 'date')) {
                $table->date('date')->after('feedback');
            }
        });
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            // Tidak perlu rollback detail, cukup hapus kolom tambahan
            $table->dropColumn(['week', 'score', 'date']);
        });
    }
};
