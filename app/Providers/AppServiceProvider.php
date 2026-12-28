<?php

namespace App\Providers;

use App\Models\ApiIntegration;
use App\Models\ChannelPartner;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\CustomerKycProfile;
use App\Models\Domain;
use App\Models\Expense;
use App\Models\HostingService;
use App\Models\MaintenanceContract;
use App\Models\PartnerCommission;
use App\Models\Project;
use App\Models\RecurringExpense;
use App\Models\ServiceRenewal;
use App\Models\SupportTicket;
use App\Models\Vendor;
use App\Models\VendorBill;
use App\Policies\ApiIntegrationPolicy;
use App\Policies\ChannelPartnerPolicy;
use App\Policies\ContractPolicy;
use App\Policies\CustomerKycPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\DomainPolicy;
use App\Policies\ExpensePolicy;
use App\Policies\HostingServicePolicy;
use App\Policies\MaintenanceContractPolicy;
use App\Policies\PartnerCommissionPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\RecurringExpensePolicy;
use App\Policies\ServiceRenewalPolicy;
use App\Policies\SupportTicketPolicy;
use App\Policies\VendorBillPolicy;
use App\Policies\VendorPolicy;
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
        Gate::policy(Domain::class, DomainPolicy::class);
        Gate::policy(HostingService::class, HostingServicePolicy::class);
        Gate::policy(ApiIntegration::class, ApiIntegrationPolicy::class);
        Gate::policy(MaintenanceContract::class, MaintenanceContractPolicy::class);
        Gate::policy(Contract::class, ContractPolicy::class);
        Gate::policy(ServiceRenewal::class, ServiceRenewalPolicy::class);
        Gate::policy(CustomerKycProfile::class, CustomerKycPolicy::class);
        Gate::policy(SupportTicket::class, SupportTicketPolicy::class);
        Gate::policy(Vendor::class, VendorPolicy::class);
        Gate::policy(Expense::class, ExpensePolicy::class);
        Gate::policy(VendorBill::class, VendorBillPolicy::class);
        Gate::policy(RecurringExpense::class, RecurringExpensePolicy::class);
        Gate::policy(PartnerCommission::class, PartnerCommissionPolicy::class);

        Gate::before(function ($user, string $ability) {
            if (method_exists($user, 'isAdmin') && $user->isAdmin() && $user->isActiveAccount()) {
                return true;
            }
            return null;
        });
    }
}
