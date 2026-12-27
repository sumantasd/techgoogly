<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use SoftDeletes;

    public const VENDOR_TYPES = [
        'hosting_provider' => 'Hosting Provider',
        'domain_registrar' => 'Domain Registrar',
        'software_provider' => 'Software Provider',
        'api_provider' => 'API Provider',
        'office_supplier' => 'Office Supplier',
        'utility_provider' => 'Utility Provider',
        'freelancer' => 'Freelancer',
        'professional_services' => 'Professional Services',
        'other' => 'Other',
    ];

    public const STATUSES = [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'archived' => 'Archived',
    ];

    protected $fillable = [
        'vendor_code',
        'vendor_name',
        'vendor_type',
        'company_name',
        'contact_person',
        'mobile',
        'email',
        'gstin',
        'pan_number',
        'pan_masked',
        'billing_address',
        'bank_account_name',
        'bank_account_number',
        'bank_account_masked',
        'bank_ifsc',
        'bank_name',
        'bank_branch',
        'opening_balance',
        'status',
        'notes',
        'internal_remarks',
        'created_by',
    ];

    protected $hidden = [
        'pan_number',
        'bank_account_number',
        'internal_remarks',
    ];

    protected $casts = [
        'pan_number' => 'encrypted',
        'bank_account_number' => 'encrypted',
        'opening_balance' => 'decimal:2',
    ];

    public static function generateCode(): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return 'VND-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public static function maskValue(?string $value): ?string
    {
        $clean = strtoupper(trim((string) $value));
        if ($clean === '') {
            return null;
        }
        $len = strlen($clean);
        if ($len <= 4) {
            return str_repeat('*', $len);
        }
        return str_repeat('*', $len - 4) . substr($clean, -4);
    }

    public function typeLabel(): string
    {
        return self::VENDOR_TYPES[$this->vendor_type] ?? ucwords(str_replace('_', ' ', (string) $this->vendor_type));
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(VendorBill::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ExpensePayment::class);
    }

    public function outstandingPayable(): float
    {
        $billBalance = (float) $this->bills()
            ->whereNotIn('status', ['cancelled', 'paid'])
            ->sum('balance_amount');

        $expenseBalance = (float) $this->expenses()
            ->whereNull('vendor_bill_id')
            ->whereIn('status', ['approved', 'partially_paid'])
            ->sum('balance_amount');

        return round(((float) $this->opening_balance) + $billBalance + $expenseBalance, 2);
    }
}
