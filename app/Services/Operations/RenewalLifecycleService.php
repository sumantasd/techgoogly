<?php

namespace App\Services\Operations;

use App\Models\ApiIntegration;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\MaintenanceContract;
use App\Models\RenewalReminderSetting;
use App\Models\ServiceRenewal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RenewalLifecycleService
{
    public const RENEWAL_WINDOW_DAYS = 60;

    public function __construct(private readonly RenewalBillingService $billing)
    {
    }

    /**
     * Compute strict 60-calendar-day renewal eligibility for any time-based renewable service.
     *
     * @return array{
     *   expiry_date: ?Carbon,
     *   renewal_available_from: ?Carbon,
     *   days_until_expiry: ?int,
     *   days_until_window: ?int,
     *   is_eligible: bool,
     *   is_expired: bool,
     * }
     */
    public function renewalEligibility(Model $service, ?Carbon $asOf = null): array
    {
        $tz = config('app.timezone', 'Asia/Kolkata');
        $today = ($asOf ?? now($tz))->copy()->timezone($tz)->startOfDay();

        $rawExpiry = $service instanceof MaintenanceContract
            ? ($service->next_billing_date ?? $service->end_date)
            : ($service->expiry_date ?? $service->next_billing_date ?? null);

        if (!$rawExpiry) {
            return [
                'expiry_date' => null,
                'renewal_available_from' => null,
                'days_until_expiry' => null,
                'days_until_window' => null,
                'is_eligible' => false,
                'is_expired' => false,
            ];
        }

        $expiry = Carbon::parse($rawExpiry, $tz)->startOfDay();
        $availableFrom = $expiry->copy()->subDays(self::RENEWAL_WINDOW_DAYS);
        $daysUntilExpiry = (int) $today->diffInDays($expiry, false);
        $daysUntilWindow = (int) $today->diffInDays($availableFrom, false);

        return [
            'expiry_date' => $expiry,
            'renewal_available_from' => $availableFrom,
            'days_until_expiry' => $daysUntilExpiry,
            'days_until_window' => $daysUntilWindow,
            'is_eligible' => $today->greaterThanOrEqualTo($availableFrom),
            'is_expired' => $today->greaterThan($expiry),
        ];
    }

    /**
     * Enforce server-side that renewal/payment is only permitted within the 60-day window.
     */
    public function assertRenewalEligible(?Model $service, ?ServiceRenewal $renewal = null, ?Carbon $asOf = null): array
    {
        if ($renewal && ($renewal->payment_status === 'paid' || $renewal->status === 'renewed')) {
            throw ValidationException::withMessages([
                'renewal' => 'This renewal period has already been paid and renewed.',
            ]);
        }

        if (!$service) {
            return [
                'expiry_date' => null,
                'renewal_available_from' => null,
                'days_until_expiry' => null,
                'days_until_window' => null,
                'is_eligible' => true,
                'is_expired' => false,
            ];
        }

        $eligibility = $this->renewalEligibility($service, $asOf);
        if (!$eligibility['is_eligible']) {
            $openDate = $eligibility['renewal_available_from']?->format('d M Y') ?? 'later';
            $days = max(0, (int) ($eligibility['days_until_window'] ?? 0));
            throw ValidationException::withMessages([
                'renewal' => "Renewal is not yet open for this service. Renewal window opens on {$openDate} ({$days} day(s) remaining).",
            ]);
        }

        return $eligibility;
    }

    public function computeNextPeriodEnd(Carbon $start, string $cycle): Carbon
    {
        return match ($cycle) {
            'monthly' => $start->copy()->addMonthsNoOverflow(1),
            'quarterly' => $start->copy()->addMonthsNoOverflow(3),
            'half_yearly' => $start->copy()->addMonthsNoOverflow(6),
            'biennial' => $start->copy()->addMonthsNoOverflow(24),
            default => $start->copy()->addMonthsNoOverflow(12),
        };
    }

    /**
     * Scan active domains, hosting, integrations, and AMC contracts to create upcoming ServiceRenewal periods.
     */
    public function syncUpcomingRenewals(?Carbon $asOf = null): int
    {
        $today = ($asOf ?? now())->copy()->startOfDay();
        $settings = RenewalReminderSetting::current();
        $beforeDays = max(array_merge([30], $settings->before_intervals ?? [30]));
        $horizon = $today->copy()->addDays($beforeDays);
        $created = 0;

        foreach (Domain::whereIn('status', ['active', 'expiring_soon'])->where('expiry_date', '<=', $horizon)->get() as $domain) {
            if ($this->ensureRenewalForExpiringService($domain, 'domain', $domain->expiry_date, $domain->billing_cycle, (float) $domain->renewal_price, $domain->currency)) {
                $created++;
            }
        }

        foreach (HostingService::whereIn('status', ['active', 'expiring_soon'])->where('expiry_date', '<=', $horizon)->get() as $hosting) {
            if ($this->ensureRenewalForExpiringService($hosting, $hosting->service_category ?: 'hosting', $hosting->expiry_date, $hosting->billing_cycle, (float) $hosting->renewal_price, $hosting->currency)) {
                $created++;
            }
        }

        foreach (ApiIntegration::whereIn('status', ['active', 'expiring_soon'])->whereNotNull('expiry_date')->where('expiry_date', '<=', $horizon)->get() as $integration) {
            if ($this->ensureRenewalForExpiringService($integration, $integration->service_category ?: 'other', $integration->expiry_date, $integration->billing_cycle, (float) $integration->renewal_price, $integration->currency)) {
                $created++;
            }
        }

        $maintenanceHorizon = $today->copy()->addDays(15);
        foreach (MaintenanceContract::where('status', 'active')->whereNotNull('next_billing_date')->where('next_billing_date', '<=', $maintenanceHorizon)->get() as $amc) {
            if ($this->ensureMaintenanceBillingPeriod($amc, $settings)) {
                $created++;
            }
        }

        return $created;
    }

    private function ensureRenewalForExpiringService(
        Model $service,
        string $category,
        Carbon $expiryDate,
        string $cycle,
        float $amount,
        string $currency
    ): bool {
        $periodEnd = $expiryDate->copy()->startOfDay();
        $periodStart = match ($cycle) {
            'monthly' => $periodEnd->copy()->subMonthsNoOverflow(1),
            'quarterly' => $periodEnd->copy()->subMonthsNoOverflow(3),
            'half_yearly' => $periodEnd->copy()->subMonthsNoOverflow(6),
            'biennial' => $periodEnd->copy()->subMonthsNoOverflow(24),
            default => $periodEnd->copy()->subMonthsNoOverflow(12),
        };

        $exists = ServiceRenewal::where('renewable_type', $service->getMorphClass())
            ->where('renewable_id', $service->id)
            ->whereDate('period_start_date', $periodStart->toDateString())
            ->whereDate('period_end_date', $periodEnd->toDateString())
            ->exists();

        if ($exists) {
            return false;
        }

        ServiceRenewal::create([
            'customer_id' => $service->customer_id,
            'project_id' => $service->project_id,
            'renewable_type' => $service->getMorphClass(),
            'renewable_id' => $service->id,
            'renewal_number' => ServiceRenewal::generateNumber(),
            'service_category' => $category,
            'billing_cycle' => $cycle,
            'period_start_date' => $periodStart->toDateString(),
            'period_end_date' => $periodEnd->toDateString(),
            'due_date' => $periodEnd->toDateString(),
            'next_expiry_date' => $this->computeNextPeriodEnd($periodEnd, $cycle)->toDateString(),
            'amount' => $amount,
            'currency' => $currency,
            'payment_status' => 'unbilled',
            'status' => 'pending',
        ]);

        return true;
    }

    public function ensureMaintenanceBillingPeriod(MaintenanceContract $amc, ?RenewalReminderSetting $settings = null): ?ServiceRenewal
    {
        $settings = $settings ?? RenewalReminderSetting::current();

        return DB::transaction(function () use ($amc, $settings) {
            $locked = MaintenanceContract::lockForUpdate()->findOrFail($amc->id);
            if ($locked->status !== 'active' || !$locked->next_billing_date) {
                return null;
            }
            if ($locked->end_date && $locked->next_billing_date->gt($locked->end_date)) {
                return null;
            }

            $periodStart = $locked->next_billing_date->copy()->startOfDay();
            $periodEnd = $this->computeNextPeriodEnd($periodStart, $locked->billing_cycle)->subDay();
            if ($periodEnd->lt($periodStart)) {
                $periodEnd = $periodStart->copy();
            }

            $existing = ServiceRenewal::where('renewable_type', $locked->getMorphClass())
                ->where('renewable_id', $locked->id)
                ->whereDate('period_start_date', $periodStart->toDateString())
                ->whereDate('period_end_date', $periodEnd->toDateString())
                ->first();

            if ($existing) {
                return null;
            }

            $category = match ($locked->billing_cycle) {
                'monthly' => 'maintenance_monthly',
                'quarterly' => 'maintenance_quarterly',
                'half_yearly' => 'maintenance_half_yearly',
                default => 'amc_yearly',
            };

            $renewal = ServiceRenewal::create([
                'customer_id' => $locked->customer_id,
                'project_id' => $locked->project_id,
                'renewable_type' => $locked->getMorphClass(),
                'renewable_id' => $locked->id,
                'renewal_number' => ServiceRenewal::generateNumber(),
                'service_category' => $category,
                'billing_cycle' => $locked->billing_cycle,
                'period_start_date' => $periodStart->toDateString(),
                'period_end_date' => $periodEnd->toDateString(),
                'due_date' => $periodStart->toDateString(),
                'next_expiry_date' => $this->computeNextPeriodEnd($periodStart, $locked->billing_cycle)->toDateString(),
                'amount' => $locked->contract_amount,
                'currency' => $locked->currency,
                'payment_status' => 'unbilled',
                'status' => 'pending',
            ]);

            $locked->update([
                'next_billing_date' => $this->computeNextPeriodEnd($periodStart, $locked->billing_cycle)->toDateString(),
            ]);

            if ($locked->auto_generate_invoice && $settings->auto_create_maintenance_invoice) {
                $this->billing->generateInvoiceForRenewal($renewal);
            }

            return $renewal->fresh();
        });
    }

    public function markRenewed(ServiceRenewal $renewal, ?Carbon $newExpiry = null): ServiceRenewal
    {
        return DB::transaction(function () use ($renewal, $newExpiry) {
            $locked = ServiceRenewal::with('renewable')->lockForUpdate()->findOrFail($renewal->id);
            $nextExpiry = $newExpiry ?? $locked->next_expiry_date ?? $this->computeNextPeriodEnd($locked->due_date, $locked->billing_cycle);

            $locked->update([
                'status' => 'renewed',
                'renewed_at' => now(),
                'reminders_stopped_at' => $locked->reminders_stopped_at ?? now(),
                'stop_reason' => $locked->stop_reason ?? 'renewed',
            ]);

            if ($locked->renewable && isset($locked->renewable->expiry_date)) {
                $locked->renewable->update([
                    'expiry_date' => $nextExpiry->toDateString(),
                    'status' => 'active',
                ]);
            }

            return $locked->fresh();
        });
    }

    public function waive(ServiceRenewal $renewal): ServiceRenewal
    {
        $renewal->update([
            'payment_status' => 'waived',
            'status' => 'waived',
            'reminders_stopped_at' => now(),
            'stop_reason' => 'waived',
        ]);

        return $renewal->fresh();
    }

    public function cancel(ServiceRenewal $renewal): ServiceRenewal
    {
        $renewal->update([
            'payment_status' => 'cancelled',
            'status' => 'cancelled',
            'reminders_stopped_at' => now(),
            'stop_reason' => 'cancelled',
        ]);

        return $renewal->fresh();
    }
}
