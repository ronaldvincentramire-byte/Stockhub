<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
      
        if (!Schema::hasTable('students')) {
            return;
        }

        Schema::table('students', function (Blueprint $table) {
            
            if (!Schema::hasColumn('students', 'course')) {
                $table->string('course')->nullable();
            }

            
            if (!Schema::hasColumn('students', 'year')) {
                $table->string('year')->nullable();
            }

            
            if (!Schema::hasColumn('students', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }

          
            if (!Schema::hasColumn('students', 'email')) {
                $table->string('email')->nullable()->unique();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('students')) {
            return;
        }

        Schema::table('students', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('students', 'course')) {
                $columns[] = 'course';
            }
            if (Schema::hasColumn('students', 'year')) {
                $columns[] = 'year';
            }
            if (Schema::hasColumn('students', 'user_id')) {
                $columns[] = 'user_id';
            }
            
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};