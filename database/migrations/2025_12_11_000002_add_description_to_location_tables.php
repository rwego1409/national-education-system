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
        // Add description to regions
        Schema::table('regions', function (Blueprint $table) {
            if (!Schema::hasColumn('regions', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
        });

        // Add description to districts
        Schema::table('districts', function (Blueprint $table) {
            if (!Schema::hasColumn('districts', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
        });

        // Add description to wards
        Schema::table('wards', function (Blueprint $table) {
            if (!Schema::hasColumn('wards', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('regions', function (Blueprint $table) {
            if (Schema::hasColumn('regions', 'description')) {
                $table->dropColumn('description');
            }
        });

        Schema::table('districts', function (Blueprint $table) {
            if (Schema::hasColumn('districts', 'description')) {
                $table->dropColumn('description');
            }
        });

        Schema::table('wards', function (Blueprint $table) {
            if (Schema::hasColumn('wards', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};

