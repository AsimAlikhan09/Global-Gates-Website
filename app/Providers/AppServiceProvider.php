<?php

namespace App\Providers;

use App\Models\ChatConversation;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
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
        View::composer('*', function ($view) {
            $view->with('site', Setting::values());
        });

        View::composer('layouts.admin', function ($view) {
            $view->with('unreadChats', (int) ChatConversation::query()->sum('unread_count'));
        });
    }
}
