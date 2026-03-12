<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add lifecycle and scope fields
            if (!Schema::hasColumn('users', 'status')) {
                $table->enum('status', ['active','inactive','retired','deceased','terminated','graduated','transferred','archived'])
                      ->default('active')->after('email_verified_at');
            }
            if (!Schema::hasColumn('users', 'status_changed_at')) {
                $table->timestamp('status_changed_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('users', 'status_change_reason')) {
                $table->string('status_change_reason')->nullable()->after('status_changed_at');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->nullable()->after('status_change_reason');
            }
            if (!Schema::hasColumn('users', 'tsc_number')) {
                $table->string('tsc_number')->nullable()->unique()->after('role');
            }
            if (!Schema::hasColumn('users', 'nida_number')) {
                $table->string('nida_number')->nullable()->after('tsc_number');
            }
            if (!Schema::hasColumn('users', 'gender')) {
                $table->string('gender')->nullable()->after('nida_number');
            }
            if (!Schema::hasColumn('users', 'appointment_date')) {
                $table->date('appointment_date')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('users', 'expected_retirement_date')) {
                $table->date('expected_retirement_date')->nullable()->after('appointment_date');
            }
            if (!Schema::hasColumn('users', 'region_id')) {
                $table->unsignedBigInteger('region_id')->nullable()->after('expected_retirement_date');
            }
            if (!Schema::hasColumn('users', 'district_id')) {
                $table->unsignedBigInteger('district_id')->nullable()->after('region_id');
            }
            if (!Schema::hasColumn('users', 'ward_id')) {
                $table->unsignedBigInteger('ward_id')->nullable()->after('district_id');
            }
            if (!Schema::hasColumn('users', 'school_id')) {
                $table->unsignedBigInteger('school_id')->nullable()->after('ward_id');
            }
            if (!Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
            if (Schema::hasColumn('users', 'school_id')) {
                $table->dropColumn('school_id');
            }
            if (Schema::hasColumn('users', 'ward_id')) {
                $table->dropColumn('ward_id');
            }
            if (Schema::hasColumn('users', 'district_id')) {
                $table->dropColumn('district_id');
            }
            if (Schema::hasColumn('users', 'region_id')) {
                $table->dropColumn('region_id');
            }
            if (Schema::hasColumn('users', 'expected_retirement_date')) {
                $table->dropColumn('expected_retirement_date');
            }
            if (Schema::hasColumn('users', 'appointment_date')) {
                $table->dropColumn('appointment_date');
            }
            if (Schema::hasColumn('users', 'gender')) {
                $table->dropColumn('gender');
            }
            if (Schema::hasColumn('users', 'nida_number')) {
                $table->dropColumn('nida_number');
            }
            if (Schema::hasColumn('users', 'tsc_number')) {
                $table->dropColumn('tsc_number');
            }
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'status_change_reason')) {
                $table->dropColumn('status_change_reason');
            }
            if (Schema::hasColumn('users', 'status_changed_at')) {
                $table->dropColumn('status_changed_at');
            }
            if (Schema::hasColumn('users', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
