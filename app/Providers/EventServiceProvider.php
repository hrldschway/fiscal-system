<?php

namespace App\Providers;

use App\Models\AppropriationAdjustment;
use App\Models\Augmentation;
use App\Observers\AppropriationAdjustmentObserver;
use App\Observers\AugmentationObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        AppropriationAdjustment::observe(AppropriationAdjustmentObserver::class);
        Augmentation::observe(AugmentationObserver::class);
    }
}
