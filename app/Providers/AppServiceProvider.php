<?php

namespace App\Providers;

use App\Models\Setting;
use App\Services\CacheSessionService;
use App\Services\SettingService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Session\CacheBasedSessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SettingService::class, fn () => new SettingService());
        $this->app->singleton(CacheSessionService::class, fn () => new CacheSessionService());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useTailwind();

        // Support 'cache' as a valid session driver option
        Session::extend('cache', function ($app) {
            return new CacheBasedSessionHandler(
                $app['cache']->store($app['config']['session.store'] ?? null),
                $app['config']['session.lifetime']
            );
        });

        $brandname = Setting::where('key', 'site_name')->value('value');
        view()->share('brandname', $brandname);

        // Keep session in cache on login for web users; keep for 6 months and renew daily on activity
        // Admin panel uses standard session login only, not cache-based login
        Event::listen(Login::class, function (Login $event): void {
            if ($event->user && ($event->guard ?? 'web') === 'web') {
                $this->app->make(CacheSessionService::class)->createSession(
                    $event->user,
                    'web'
                );
            }
        });

        // Forget cache session on logout for web users
        Event::listen(Logout::class, function (Logout $event): void {
            if (($event->guard ?? 'web') === 'web') {
                $this->app->make(CacheSessionService::class)->destroyCurrentSession(
                    'web'
                );
            }
        });

        // Register custom HTMLPurifier data URI scheme for safe image embedding (JPEG, PNG, GIF, WebP, AVIF)
        if (class_exists(\HTMLPurifier_URISchemeRegistry::class)) {
            \HTMLPurifier_URISchemeRegistry::instance()->register('data', new \App\Support\ExtendedHTMLPurifierURISchemeData());
        }

        try {
            if (Schema::hasTable('settings')) {
                $settingService = $this->app->make(SettingService::class);
                $settingService->configureTimezone();
                $settingService->configureSocialite();
                $settingService->configureStripe();
            }
        } catch (\Throwable) {
            // Silence during setup/migration commands before DB is ready
        }
    }
}
