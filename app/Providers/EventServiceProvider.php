<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\InfrastructureStatusChanged;
use App\Events\MaintenanceRequestCreated;
use App\Events\TeacherStatusChanged;
use App\Events\StudentStatusChanged;
use App\Listeners\UpdateInfrastructureCache;
use App\Listeners\UpdateMaintenanceQueue;
use App\Listeners\UpdateUserStatusCache;
use App\Listeners\QueueUserArchival;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        InfrastructureStatusChanged::class => [
            UpdateInfrastructureCache::class,
        ],
        MaintenanceRequestCreated::class => [
            UpdateMaintenanceQueue::class,
        ],
        TeacherStatusChanged::class => [
            UpdateUserStatusCache::class,
            QueueUserArchival::class,
        ],
        StudentStatusChanged::class => [
            UpdateUserStatusCache::class,
            QueueUserArchival::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
