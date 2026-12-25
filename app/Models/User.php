<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'status',
        'is_active',
        'last_login_at',
        'invited_at',
        'invite_accepted_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'invited_at' => 'datetime',
            'invite_accepted_at' => 'datetime',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
    }

    public function directPermissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'permission_user')
            ->withPivot('is_granted')
            ->withTimestamps();
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

    public function channelPartner(): HasOne
    {
        return $this->hasOne(ChannelPartner::class);
    }

    public function staffProfile(): HasOne
    {
        return $this->hasOne(StaffProfile::class);
    }

    public function assignedCustomers(): HasMany
    {
        return $this->hasMany(Customer::class, 'assigned_staff_id');
    }

    public function isActiveAccount(): bool
    {
        return (bool) ($this->is_active ?? true) && ($this->status ?? 'active') !== 'suspended';
    }

    public function normalizedLegacyRole(): ?string
    {
        $raw = strtolower(trim((string) $this->role));
        return match ($raw) {
            'admin', 'super admin', 'super_admin' => 'admin',
            'staff', 'manager', 'project manager', 'project_manager', 'developer', 'designer', 'marketing executive', 'marketing_executive', 'accountant', 'support executive', 'support_executive' => 'staff',
            'partner', 'agent' => 'partner',
            'customer', 'client' => 'customer',
            default => null,
        };
    }

    public function hasRole(string|array $roles): bool
    {
        $targets = array_map(fn ($r) => strtolower(trim($r)), (array) $roles);

        $assignedSlugs = $this->roles()->pluck('slug')->map(fn ($s) => strtolower($s))->all();
        if (!empty(array_intersect($targets, $assignedSlugs))) {
            return true;
        }

        $legacy = $this->normalizedLegacyRole();
        return $legacy !== null && in_array($legacy, $targets, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(['admin', 'super_admin']);
    }

    public function isStaff(): bool
    {
        return $this->hasRole([
            'staff',
            'manager',
            'project_manager',
            'developer',
            'designer',
            'marketing_executive',
            'accountant',
            'support_executive',
        ]);
    }

    public function isPartner(): bool
    {
        return $this->hasRole('partner');
    }

    public function isCustomer(): bool
    {
        return $this->hasRole('customer');
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if (!$this->isActiveAccount()) {
            return false;
        }

        if ($this->isAdmin()) {
            return true;
        }

        $override = $this->directPermissions()
            ->where('permissions.slug', $permissionSlug)
            ->first();

        if ($override !== null) {
            return (bool) $override->pivot->is_granted;
        }

        return $this->roles()
            ->whereHas('permissions', fn ($q) => $q->where('permissions.slug', $permissionSlug))
            ->exists();
    }

    public function dashboardRouteName(): string
    {
        if ($this->isAdmin() || $this->isStaff()) {
            return 'admin.dashboard';
        }
        if ($this->isPartner()) {
            return 'partner.dashboard';
        }
        if ($this->isCustomer()) {
            return 'client.dashboard';
        }

        return 'login';
    }
}
