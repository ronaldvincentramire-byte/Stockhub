<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('students')) {
            return;
        }

        
        if (!Schema::hasColumn('students', 'year_level')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('year_level')->nullable();
            });
        } else {
           
            try {
                DB::statement("ALTER TABLE `students` MODIFY `year_level` VARCHAR(255) NULL");
            } catch (\Throwable $e) {
                
            }
        }

      
        if (Schema::hasColumn('students', 'course')) {
            try {
                DB::statement("ALTER TABLE `students` MODIFY `course` VARCHAR(255) NULL");
            } catch (\Throwable $e) {
            }
        }
    }

    public function down(): void
    {
       
    }
};