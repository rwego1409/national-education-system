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
        Schema::table('users', function (Blueprint $table) {
            // Contact information
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }

            // Teacher-specific fields
            if (!Schema::hasColumn('users', 'check_number')) {
                $table->string('check_number')->nullable()->after('tsc_number');
            }

            if (!Schema::hasColumn('users', 'is_pensionable')) {
                $table->boolean('is_pensionable')->default(true)->nullable()->after('expected_retirement_date');
            }

            if (!Schema::hasColumn('users', 'employment_type')) {
                $table->enum('employment_type', ['permanent', 'contract', 'volunteer', 'intern'])->nullable()->after('is_pensionable');
            }

            if (!Schema::hasColumn('users', 'specialization')) {
                $table->json('specialization')->nullable()->after('employment_type');
            }

            if (!Schema::hasColumn('users', 'posting_history')) {
                $table->json('posting_history')->nullable()->after('specialization');
            }

            // Student-specific fields
            if (!Schema::hasColumn('users', 'graduation_date')) {
                $table->date('graduation_date')->nullable()->after('posting_history');
            }

            if (!Schema::hasColumn('users', 'expected_graduation_date')) {
                $table->date('expected_graduation_date')->nullable()->after('graduation_date');
            }

            // Special needs
            if (!Schema::hasColumn('users', 'disability_type')) {
                $table->string('disability_type')->nullable()->after('expected_graduation_date');
            }

            // Current assignment (in addition to UserScope)
            if (!Schema::hasColumn('users', 'current_school_id')) {
                $table->unsignedBigInteger('current_school_id')->nullable()->after('disability_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'current_school_id',
                'disability_type',
                'expected_graduation_date',
                'graduation_date',
                'posting_history',
                'specialization',
                'employment_type',
                'is_pensionable',
                'check_number',
                'phone',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

