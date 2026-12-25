<?php

namespace App\Providers;

use App\Models\AuditLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        $this->app['events']->listen(Login::class, function (Login $event): void {
            try {
                AuditLog::create([
                    'user_id' => $event->user->getAuthIdentifier(),
                    'action' => 'LOGIN',
                    'module' => 'authentication',
                    'reason' => 'Successful sign-in',
                    'ip_address' => request()->ip(),
                    'user_agent' => substr((string) request()->userAgent(), 0, 2000),
                    'created_at' => now(),
                ]);
            } catch (Throwable) {
                // Authentication must continue if audit storage is unavailable.
            }
        });

        $this->app['events']->listen(Logout::class, function (Logout $event): void {
            try {
                AuditLog::create([
                    'user_id' => $event->user?->getAuthIdentifier(),
                    'action' => 'LOGOUT',
                    'module' => 'authentication',
                    'reason' => 'Sign-out',
                    'ip_address' => request()->ip(),
                    'user_agent' => substr((string) request()->userAgent(), 0, 2000),
                    'created_at' => now(),
                ]);
            } catch (Throwable) {
                // Authentication must continue if audit storage is unavailable.
            }
        });
    }
}
