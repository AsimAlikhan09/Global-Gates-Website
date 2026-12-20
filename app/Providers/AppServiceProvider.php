<?php

namespace App\Providers;

use App\Models\ChatConversation;
use App\Models\Setting;
use App\Services\CountryService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(CountryService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('site', Setting::values());
        });

        View::composer(['layouts.app', 'public.home', 'public.country'], function ($view) {
            $view->with('destinations', app(CountryService::class)->destinations());
        });

        View::composer('layouts.admin', function ($view) {
            $view->with('unreadChats', (int) ChatConversation::query()->sum('unread_count'));
        });
    }
}
