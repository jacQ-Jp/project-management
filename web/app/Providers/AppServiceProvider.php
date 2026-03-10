<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Project;
use App\Models\Card;
use App\Observers\ProjectObserver;
use App\Observers\CardObserver;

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
        // Register Observers
        Project::observe(ProjectObserver::class);
        Card::observe(CardObserver::class); // Auto-update project status when card changes
    }
}
