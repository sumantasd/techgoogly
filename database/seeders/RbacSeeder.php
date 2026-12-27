<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $rolesData = [
            ['slug' => 'super_admin', 'name' => 'Super Admin', 'description' => 'Unrestricted system owner with full platform, security, and financial control.', 'is_system' => true],
            ['slug' => 'admin', 'name' => 'Admin', 'description' => 'Full platform administration, financial visibility, and access control.', 'is_system' => true],
            ['slug' => 'manager', 'name' => 'Manager', 'description' => 'Business operations manager overseeing customers, partners, staff, and leads.', 'is_system' => false],
            ['slug' => 'project_manager', 'name' => 'Project Manager', 'description' => 'Manages customer delivery, assigned accounts, and project coordination.', 'is_system' => false],
            ['slug' => 'developer', 'name' => 'Developer', 'description' => 'Engineering team member with access to assigned technical deliverables.', 'is_system' => false],
            ['slug' => 'designer', 'name' => 'Designer', 'description' => 'UI/UX and creative team member.', 'is_system' => false],
            ['slug' => 'marketing_executive', 'name' => 'Marketing Executive', 'description' => 'Manages leads, enquiries, and website CMS content.', 'is_system' => false],
            ['slug' => 'accountant', 'name' => 'Accountant', 'description' => 'Financial oversight for billing, invoices, payments, and partner commissions.', 'is_system' => false],
            ['slug' => 'support_executive', 'name' => 'Support Executive', 'description' => 'Handles customer support, tickets, and account assistance.', 'is_system' => false],
            ['slug' => 'staff', 'name' => 'Staff', 'description' => 'Internal Tech Googly team member with individually configurable module permissions.', 'is_system' => true],
            ['slug' => 'partner', 'name' => 'Partner', 'description' => 'Authorized channel partner/agent with isolated access to assigned customers, projects, and commissions.', 'is_system' => true],
            ['slug' => 'customer', 'name' => 'Customer', 'description' => 'Client account with isolated access to own projects, quotations, invoices, renewals, and tickets.', 'is_system' => true],
        ];

        $roles = [];
        foreach ($rolesData as $r) {
            $roles[$r['slug']] = Role::updateOrCreate(
                ['slug' => $r['slug']],
                ['name' => $r['name'], 'description' => $r['description'], 'is_system' => $r['is_system']]
            );
        }

        $modules = [
            'users' => ['view', 'create', 'update', 'delete', 'manage'],
            'roles' => ['view', 'manage'],
            'staff' => ['view', 'create', 'update', 'delete'],
            'customers' => ['view', 'create', 'create_request', 'update', 'delete', 'manage_login', 'assign_partner'],
            'partners' => ['view', 'create', 'update', 'delete'],
            'projects' => ['view', 'create', 'update', 'delete', 'assign'],
            'quotations' => ['view', 'create', 'update', 'approve'],
            'invoices' => ['view', 'create', 'update', 'approve'],
            'payments' => ['view', 'verify', 'refund'],
            'renewals' => ['view', 'create', 'update', 'manage'],
            'domains' => ['view', 'create', 'update', 'delete'],
            'hosting' => ['view', 'create', 'update', 'delete'],
            'integrations' => ['view', 'create', 'update', 'delete'],
            'amc' => ['view', 'create', 'update', 'delete'],
            'contracts' => ['view', 'create', 'update', 'delete'],
            'expenses' => ['view', 'create', 'update', 'delete'],
            'commissions' => ['view', 'configure', 'approve', 'payout'],
            'documents' => ['view', 'upload', 'delete'],
            'tickets' => ['view', 'create', 'reply', 'close'],
            'reports' => ['view', 'export'],
            'settings' => ['view', 'manage'],
            'leads' => ['view', 'create', 'update'],
            'cms' => ['view', 'manage'],
        ];

        $allPermissionIds = [];
        $permBySlug = [];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $slug = "{$module}.{$action}";
                $perm = Permission::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'module' => $module,
                        'name' => ucfirst($module) . ' — ' . ucwords(str_replace('_', ' ', $action)),
                        'description' => "Allows {$action} operations in {$module}.",
                    ]
                );
                $allPermissionIds[] = $perm->id;
                $permBySlug[$slug] = $perm->id;
            }
        }

        $roles['super_admin']->permissions()->syncWithoutDetaching($allPermissionIds);
        $roles['admin']->permissions()->syncWithoutDetaching($allPermissionIds);

        $defaultRoleMatrix = [
            'manager' => ['customers.view', 'customers.create', 'customers.update', 'customers.assign_partner', 'partners.view', 'partners.create', 'partners.update', 'staff.view', 'leads.view', 'leads.create', 'leads.update', 'documents.view', 'documents.upload', 'reports.view'],
            'project_manager' => ['customers.view', 'projects.view', 'projects.create', 'projects.update', 'projects.assign', 'documents.view', 'documents.upload', 'tickets.view', 'tickets.reply'],
            'developer' => ['projects.view', 'documents.view', 'tickets.view', 'tickets.reply'],
            'designer' => ['projects.view', 'documents.view', 'cms.view'],
            'marketing_executive' => ['leads.view', 'leads.create', 'leads.update', 'cms.view', 'cms.manage'],
            'accountant' => ['customers.view', 'partners.view', 'invoices.view', 'invoices.create', 'invoices.update', 'payments.view', 'payments.verify', 'commissions.view', 'reports.view', 'reports.export'],
            'support_executive' => ['customers.view', 'tickets.view', 'tickets.create', 'tickets.reply', 'tickets.close', 'documents.view'],
        ];

        foreach ($defaultRoleMatrix as $roleSlug => $slugs) {
            if (isset($roles[$roleSlug]) && $roles[$roleSlug]->permissions()->count() === 0) {
                $roles[$roleSlug]->permissions()->syncWithoutDetaching(
                    array_values(array_intersect_key($permBySlug, array_flip($slugs)))
                );
            }
        }

        $partnerSlugs = [
            'customers.view',
            'customers.create_request',
            'projects.view',
            'quotations.view',
            'invoices.view',
            'payments.view',
            'renewals.view',
            'commissions.view',
            'documents.view',
            'tickets.view',
            'tickets.create',
            'tickets.reply',
        ];
        $roles['partner']->permissions()->sync(array_values(array_intersect_key($permBySlug, array_flip($partnerSlugs))));

        $customerSlugs = [
            'projects.view',
            'quotations.view',
            'invoices.view',
            'payments.view',
            'renewals.view',
            'documents.view',
            'tickets.view',
            'tickets.create',
            'tickets.reply',
        ];
        $roles['customer']->permissions()->sync(array_values(array_intersect_key($permBySlug, array_flip($customerSlugs))));

        // Preserve and bind existing Admin users (e.g., User #1 "Super Admin") without altering passwords
        foreach (User::all() as $user) {
            $normalized = $user->normalizedLegacyRole();
            if ($normalized !== null && isset($roles[$normalized])) {
                $user->roles()->syncWithoutDetaching([$roles[$normalized]->id]);
            }
        }
    }
}
