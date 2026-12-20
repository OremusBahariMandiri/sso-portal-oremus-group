<?php

namespace App\Providers;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Event::listen(fn (Login $event) => ActivityLog::record(ActivityLog::LOGIN, $event->user));
        Event::listen(function (Logout $event) {
            if ($event->user) {
                ActivityLog::record(ActivityLog::LOGOUT, $event->user);
            }
        });
    }
}
