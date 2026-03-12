<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration adds critical indexes to improve query performance
     * across the entire application, especially for dashboard statistics,
     * reports, and hierarchical filtering.
     */
    public function up(): void
    {
        // Optimize Users table - most critical for performance
        Schema::table('users', function (Blueprint $table) {
            // Status index - heavily used in all queries
            if (!$this->indexExists('users', 'users_status_index')) {
                $table->index('status');
            }
            
            // Gender index - used in statistics and reports
            if (!$this->indexExists('users', 'users_gender_index')) {
                $table->index('gender');
            }
            
            // Hierarchical location indexes for filtering
            if (!$this->indexExists('users', 'users_region_id_index')) {
                $table->index('region_id');
            }
            if (!$this->indexExists('users', 'users_district_id_index')) {
                $table->index('district_id');
            }
            if (!$this->indexExists('users', 'users_ward_id_index')) {
                $table->index('ward_id');
            }
            if (!$this->indexExists('users', 'users_current_school_id_index')) {
                $table->index('current_school_id');
            }
            
            // Date indexes for retirement and lifecycle queries
            if (!$this->indexExists('users', 'users_expected_retirement_date_index')) {
                $table->index('expected_retirement_date');
            }
            if (!$this->indexExists('users', 'users_expected_graduation_date_index')) {
                $table->index('expected_graduation_date');
            }
            
            // Composite indexes for common query patterns
            if (!$this->indexExists('users', 'users_status_gender_index')) {
                $table->index(['status', 'gender']);
            }
            if (!$this->indexExists('users', 'users_region_id_status_index')) {
                $table->index(['region_id', 'status']);
            }
            if (!$this->indexExists('users', 'users_district_id_status_index')) {
                $table->index(['district_id', 'status']);
            }
            if (!$this->indexExists('users', 'users_ward_id_status_index')) {
                $table->index(['ward_id', 'status']);
            }
            if (!$this->indexExists('users', 'users_current_school_id_status_index')) {
                $table->index(['current_school_id', 'status']);
            }
        });

        // Optimize Schools table
        Schema::table('schools', function (Blueprint $table) {
            // Status and type indexes
            if (!$this->indexExists('schools', 'schools_status_index')) {
                $table->index('status');
            }
            if (!$this->indexExists('schools', 'schools_type_index')) {
                $table->index('type');
            }
            
            // Composite index for common filters
            if (!$this->indexExists('schools', 'schools_status_type_index')) {
                $table->index(['status', 'type']);
            }
            if (!$this->indexExists('schools', 'schools_region_id_status_index')) {
                $table->index(['region_id', 'status']);
            }
            if (!$this->indexExists('schools', 'schools_district_id_status_index')) {
                $table->index(['district_id', 'status']);
            }
        });

        // Optimize InfrastructureItems table (already has some indexes but add composites)
        Schema::table('infrastructure_items', function (Blueprint $table) {
            // Composite indexes for filtering by location and status
            if (!$this->indexExists('infrastructure_items', 'infrastructure_items_school_id_status_index')) {
                $table->index(['school_id', 'status']);
            }
            if (!$this->indexExists('infrastructure_items', 'infrastructure_items_school_id_condition_index')) {
                $table->index(['school_id', 'condition']);
            }
            if (!$this->indexExists('infrastructure_items', 'infrastructure_items_district_id_status_index')) {
                $table->index(['district_id', 'status']);
            }
            if (!$this->indexExists('infrastructure_items', 'infrastructure_items_region_id_condition_index')) {
                $table->index(['region_id', 'condition']);
            }
            
            // Category index for grouping
            if (!$this->indexExists('infrastructure_items', 'infrastructure_items_category_index')) {
                $table->index('category');
            }
        });

        // Optimize UserScopes table
        Schema::table('user_scopes', function (Blueprint $table) {
            // Indexes for hierarchical lookups
            if (!$this->indexExists('user_scopes', 'user_scopes_region_id_index')) {
                $table->index('region_id');
            }
            if (!$this->indexExists('user_scopes', 'user_scopes_district_id_index')) {
                $table->index('district_id');
            }
            if (!$this->indexExists('user_scopes', 'user_scopes_ward_id_index')) {
                $table->index('ward_id');
            }
            if (!$this->indexExists('user_scopes', 'user_scopes_school_id_index')) {
                $table->index('school_id');
            }
        });

        // Optimize Assets table
        if (Schema::hasTable('assets')) {
            Schema::table('assets', function (Blueprint $table) {
                if (!$this->indexExists('assets', 'assets_school_id_index')) {
                    $table->index('school_id');
                }
                if (Schema::hasColumn('assets', 'status') && !$this->indexExists('assets', 'assets_status_index')) {
                    $table->index('status');
                }
            });
        }

        // Optimize ActivityLogs table
        if (Schema::hasTable('activity_logs')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                if (Schema::hasColumn('activity_logs', 'user_id') && !$this->indexExists('activity_logs', 'activity_logs_user_id_index')) {
                    $table->index('user_id');
                }
                if (Schema::hasColumn('activity_logs', 'created_at') && !$this->indexExists('activity_logs', 'activity_logs_created_at_index')) {
                    $table->index('created_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $this->dropIndexIfExists($table, 'users', 'users_status_index');
            $this->dropIndexIfExists($table, 'users', 'users_gender_index');
            $this->dropIndexIfExists($table, 'users', 'users_region_id_index');
            $this->dropIndexIfExists($table, 'users', 'users_district_id_index');
            $this->dropIndexIfExists($table, 'users', 'users_ward_id_index');
            $this->dropIndexIfExists($table, 'users', 'users_current_school_id_index');
            $this->dropIndexIfExists($table, 'users', 'users_expected_retirement_date_index');
            $this->dropIndexIfExists($table, 'users', 'users_expected_graduation_date_index');
            $this->dropIndexIfExists($table, 'users', 'users_status_gender_index');
            $this->dropIndexIfExists($table, 'users', 'users_region_id_status_index');
            $this->dropIndexIfExists($table, 'users', 'users_district_id_status_index');
            $this->dropIndexIfExists($table, 'users', 'users_ward_id_status_index');
            $this->dropIndexIfExists($table, 'users', 'users_current_school_id_status_index');
        });

        Schema::table('schools', function (Blueprint $table) {
            $this->dropIndexIfExists($table, 'schools', 'schools_status_index');
            $this->dropIndexIfExists($table, 'schools', 'schools_type_index');
            $this->dropIndexIfExists($table, 'schools', 'schools_status_type_index');
            $this->dropIndexIfExists($table, 'schools', 'schools_region_id_status_index');
            $this->dropIndexIfExists($table, 'schools', 'schools_district_id_status_index');
        });

        Schema::table('infrastructure_items', function (Blueprint $table) {
            $this->dropIndexIfExists($table, 'infrastructure_items', 'infrastructure_items_school_id_status_index');
            $this->dropIndexIfExists($table, 'infrastructure_items', 'infrastructure_items_school_id_condition_index');
            $this->dropIndexIfExists($table, 'infrastructure_items', 'infrastructure_items_district_id_status_index');
            $this->dropIndexIfExists($table, 'infrastructure_items', 'infrastructure_items_region_id_condition_index');
            $this->dropIndexIfExists($table, 'infrastructure_items', 'infrastructure_items_category_index');
        });

        Schema::table('user_scopes', function (Blueprint $table) {
            $this->dropIndexIfExists($table, 'user_scopes', 'user_scopes_region_id_index');
            $this->dropIndexIfExists($table, 'user_scopes', 'user_scopes_district_id_index');
            $this->dropIndexIfExists($table, 'user_scopes', 'user_scopes_ward_id_index');
            $this->dropIndexIfExists($table, 'user_scopes', 'user_scopes_school_id_index');
        });

        if (Schema::hasTable('assets')) {
            Schema::table('assets', function (Blueprint $table) {
                $this->dropIndexIfExists($table, 'assets', 'assets_school_id_index');
                $this->dropIndexIfExists($table, 'assets', 'assets_status_index');
            });
        }

        if (Schema::hasTable('activity_logs')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $this->dropIndexIfExists($table, 'activity_logs', 'activity_logs_user_id_index');
                $this->dropIndexIfExists($table, 'activity_logs', 'activity_logs_created_at_index');
            });
        }
    }

    /**
     * Check if an index exists
     */
    private function indexExists(string $table, string $index): bool
    {
        try {
            $connection = Schema::getConnection();
            $indexName = $index;
            
            // For MySQL
            $indexes = $connection->select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            return !empty($indexes);
        } catch (\Exception $e) {
            // Index doesn't exist or error - assume it doesn't exist
            return false;
        }
    }

    /**
     * Drop index if it exists
     */
    private function dropIndexIfExists(Blueprint $table, string $tableName, string $index): void
    {
        try {
            if ($this->indexExists($tableName, $index)) {
                $table->dropIndex($index);
            }
        } catch (\Exception $e) {
            // Ignore errors if index doesn't exist
        }
    }
};

