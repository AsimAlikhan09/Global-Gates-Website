<?php

namespace App\Providers;

use App\Models\ChatConversation;
use App\Models\Lead;
use App\Models\User;
use App\Services\CountryService;
use App\Services\SettingService;
use Illuminate\Support\Facades\Gate;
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
        $this->app->scoped(SettingService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-office', fn (User $user) => $user->managesOffice());

        // Runs for every component on a page; SettingService answers from memory after the first.
        View::composer('*', function ($view) {
            $view->with('site', app(SettingService::class)->values());
        });

        View::composer(['layouts.app', 'public.home', 'public.country'], function ($view) {
            $view->with('destinations', app(CountryService::class)->destinations());
        });

        View::composer('layouts.admin', function ($view) {
            $view->with('unreadChats', (int) ChatConversation::query()->sum('unread_count'))
                ->with('newLeads', Lead::query()->where('leads.status', 'new')->count());
        });
    }
}
