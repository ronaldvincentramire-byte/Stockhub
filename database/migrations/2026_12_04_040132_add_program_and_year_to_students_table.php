<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // PROGRAM LANG YUNG IDADAGDAG - KASI YUNG YEAR, MERON NA PALA
            if (!Schema::hasColumn('students', 'program')) {
                $table->string('program')->nullable()->after('course');
            }
            // YUNG YEAR, CHECK MUNA - PAG MERON NA, HINDI NA ULIT I-ADD
            if (!Schema::hasColumn('students', 'year')) {
                $table->string('year')->nullable()->after('year_level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'program')) {
                $table->dropColumn('program');
            }
            if (Schema::hasColumn('students', 'year')) {
                $table->dropColumn('year');
            }
        });
    }
};