<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            // Add code field (alternative to school_prem for easier reference)
            if (!Schema::hasColumn('schools', 'code')) {
                $table->string('code')->nullable()->unique()->after('id');
            }

            // Add classroom count
            if (!Schema::hasColumn('schools', 'classroom_count')) {
                $table->integer('classroom_count')->default(0)->after('type');
            }

            // Add student capacity
            if (!Schema::hasColumn('schools', 'student_capacity')) {
                $table->integer('student_capacity')->nullable()->after('classroom_count');
            }

            // Add current enrollment
            if (!Schema::hasColumn('schools', 'current_enrollment')) {
                $table->integer('current_enrollment')->default(0)->after('student_capacity');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $columns = ['code', 'classroom_count', 'student_capacity', 'current_enrollment'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('schools', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

