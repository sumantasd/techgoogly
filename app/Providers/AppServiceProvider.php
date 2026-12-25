<?php

namespace App\Providers;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Project;
use App\Policies\ChannelPartnerPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\ProjectPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(Project::class, ProjectPolicy::class);
        Gate::policy(ChannelPartner::class, ChannelPartnerPolicy::class);

        Gate::before(function ($user, string $ability) {
            if (method_exists($user, 'isAdmin') && $user->isAdmin() && $user->isActiveAccount()) {
                return true;
            }
            return null;
        });
    }
}
