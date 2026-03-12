<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\School;
use App\Models\InfrastructureItem;
use App\Observers\UserObserver;
use App\Observers\SchoolObserver;
use App\Observers\InfrastructureObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register the Statistics Service as a singleton for better performance
        $this->app->singleton(\App\Services\StatisticsService::class, function ($app) {
            return new \App\Services\StatisticsService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Performance Optimizations
        $this->optimizeDatabase();
        $this->registerObservers();
        $this->optimizeModels();
    }

    /**
     * Optimize database performance
     */
    private function optimizeDatabase(): void
    {
        // Set default string length for indexes
        Schema::defaultStringLength(191);

        // Enable SQLite optimizations if using SQLite
        if (DB::connection()->getDriverName() === 'sqlite') {
            // Enable WAL mode for better concurrency
            DB::statement('PRAGMA journal_mode = WAL');
            
            // Increase cache size (negative number = KB, e.g., -64000 = 64MB)
            DB::statement('PRAGMA cache_size = -64000');
            
            // Enable memory-mapped I/O for faster reads
            DB::statement('PRAGMA mmap_size = 268435456'); // 256MB
            
            // Optimize for speed over safety (use with caution in production)
            DB::statement('PRAGMA synchronous = NORMAL');
            
            // Use faster locking mode
            DB::statement('PRAGMA locking_mode = NORMAL');
            
            // Optimize temp store
            DB::statement('PRAGMA temp_store = MEMORY');
        }

        // Enable query logging only in local environment
        if (app()->environment('local')) {
            DB::enableQueryLog();
        }
    }

    /**
     * Register model observers for cache invalidation
     */
    private function registerObservers(): void
    {
        User::observe(UserObserver::class);
        School::observe(SchoolObserver::class);
        InfrastructureItem::observe(InfrastructureObserver::class);
    }

    /**
     * Optimize Eloquent models
     */
    private function optimizeModels(): void
    {
        // Prevent lazy loading in production to catch N+1 issues
        if (app()->environment('production')) {
            Model::preventLazyLoading();
        }

        // Prevent silently discarding attributes
        Model::preventSilentlyDiscardingAttributes();

        // Prevent accessing missing attributes
        Model::preventAccessingMissingAttributes();
    }
}
