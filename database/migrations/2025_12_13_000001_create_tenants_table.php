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
        // Create tenants table
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // "Mara Region"
            $table->string('slug')->unique(); // "mara"
            $table->string('subdomain')->unique(); // "mara"
            $table->string('domain')->nullable(); // Custom domain (optional)
            $table->json('settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('subdomain');
            $table->index('is_active');
        });

        // Add tenant_id to existing tables
        $tables = [
            'users',
            'regions',
            'districts',
            'wards',
            'schools',
            'infrastructure_items',
            'assets',
            'activity_logs',
            'archived_users',
            'infrastructure_maintenance_logs',
            'infrastructure_inspections',
            'infrastructure_audit_logs',
            'archived_infrastructure_items',
            'evidence_items',
            'user_scopes',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->onDelete('cascade');
                    $table->index('tenant_id');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove tenant_id from tables
        $tables = [
            'users',
            'regions',
            'districts',
            'wards',
            'schools',
            'infrastructure_items',
            'assets',
            'activity_logs',
            'archived_users',
            'infrastructure_maintenance_logs',
            'infrastructure_inspections',
            'infrastructure_audit_logs',
            'archived_infrastructure_items',
            'evidence_items',
            'user_scopes',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropForeign(['tenant_id']);
                    $table->dropColumn('tenant_id');
                });
            }
        }

        Schema::dropIfExists('tenants');
    }
};

