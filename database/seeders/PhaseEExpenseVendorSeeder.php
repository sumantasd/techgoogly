<?php

namespace Database\Seeders;

use App\Models\EmailEventRule;
use App\Models\EmailTemplate;
use App\Models\ExpenseCategory;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PhaseEExpenseVendorSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Office Rent',
            'Electricity',
            'Internet',
            'Telephone & Mobile',
            'Hosting & Server',
            'Domain Renewal',
            'Software Subscription',
            'API & AI Services',
            'Marketing & Advertising',
            'Travel & Transportation',
            'Office Supplies',
            'Equipment & Hardware',
            'Staff-related Expenses',
            'Professional Services',
            'Other Expenses',
        ];

        foreach ($categories as $idx => $name) {
            ExpenseCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'is_system' => true,
                    'is_active' => true,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        $permissions = [
            ['expenses.view', 'expenses', 'Expenses — View'],
            ['expenses.create', 'expenses', 'Expenses — Create'],
            ['expenses.edit', 'expenses', 'Expenses — Edit'],
            ['expenses.delete', 'expenses', 'Expenses — Delete / Archive'],
            ['expenses.submit', 'expenses', 'Expenses — Submit for Approval'],
            ['expenses.approve', 'expenses', 'Expenses — Approve'],
            ['expenses.reject', 'expenses', 'Expenses — Reject'],
            ['expenses.mark_paid', 'expenses', 'Expenses — Mark Paid / Record Payment'],
            ['expenses.reports', 'expenses', 'Expenses — View Reports & Dashboard'],
            ['vendors.view', 'vendors', 'Vendors — View'],
            ['vendors.create', 'vendors', 'Vendors — Create'],
            ['vendors.edit', 'vendors', 'Vendors — Edit'],
            ['vendors.archive', 'vendors', 'Vendors — Archive'],
            ['vendors.view_financial', 'vendors', 'Vendors — View Bank & Tax Details'],
            ['recurring_expenses.manage', 'expenses', 'Recurring Expenses — Manage'],
            ['vendor_bills.manage', 'vendors', 'Vendor Bills — Manage'],
        ];

        $permIds = [];
        foreach ($permissions as [$slug, $module, $name]) {
            $perm = Permission::updateOrCreate(
                ['slug' => $slug],
                [
                    'module' => $module,
                    'name' => $name,
                    'description' => "Allows {$name}.",
                ]
            );
            $permIds[$slug] = $perm->id;
        }

        foreach (['super_admin', 'admin'] as $adminSlug) {
            if ($role = Role::where('slug', $adminSlug)->first()) {
                $role->permissions()->syncWithoutDetaching(array_values($permIds));
            }
        }

        if ($accountant = Role::where('slug', 'accountant')->first()) {
            $accountantSlugs = [
                'expenses.view',
                'expenses.create',
                'expenses.edit',
                'expenses.submit',
                'expenses.mark_paid',
                'expenses.reports',
                'vendors.view',
                'vendors.create',
                'vendors.edit',
                'vendors.view_financial',
                'recurring_expenses.manage',
                'vendor_bills.manage',
            ];
            $accountant->permissions()->syncWithoutDetaching(
                array_values(array_intersect_key($permIds, array_flip($accountantSlugs)))
            );
        }

        if ($manager = Role::where('slug', 'manager')->first()) {
            $managerSlugs = [
                'expenses.view',
                'expenses.create',
                'expenses.edit',
                'expenses.submit',
                'expenses.reports',
                'vendors.view',
                'vendors.create',
                'vendors.edit',
            ];
            $manager->permissions()->syncWithoutDetaching(
                array_values(array_intersect_key($permIds, array_flip($managerSlugs)))
            );
        }

        $emailEvents = [
            [
                'event_key' => 'expense_submitted',
                'name' => 'Expense Submitted for Approval',
                'description' => 'Sent to approvers when a staff member submits an expense for approval.',
                'recipient_role' => 'admin',
                'subject' => 'Expense {{expense_code}} Submitted for Approval — Tech Googly',
                'body' => '<p>Expense <strong>{{expense_code}}</strong> ({{expense_title}}) for <strong>{{expense_amount}}</strong> has been submitted by {{submitted_by}} for approval.</p>',
            ],
            [
                'event_key' => 'expense_approved_or_rejected',
                'name' => 'Expense Approved or Rejected',
                'description' => 'Sent to expense creator when an expense is approved or rejected.',
                'recipient_role' => 'staff',
                'subject' => 'Expense {{expense_code}} {{decision}} — Tech Googly',
                'body' => '<p>Your expense <strong>{{expense_code}}</strong> ({{expense_title}}) for <strong>{{expense_amount}}</strong> was <strong>{{decision}}</strong>.</p><p>{{decision_note}}</p>',
            ],
            [
                'event_key' => 'vendor_bill_due_soon',
                'name' => 'Vendor Bill Approaching Due Date',
                'description' => 'Reminder for upcoming vendor bill payment due date.',
                'recipient_role' => 'admin',
                'subject' => 'Vendor Bill {{bill_number}} Due Soon — Tech Googly',
                'body' => '<p>Vendor bill <strong>{{bill_number}}</strong> from <strong>{{vendor_name}}</strong> (Balance: {{balance_amount}}) is due on {{due_date}}.</p>',
            ],
            [
                'event_key' => 'vendor_bill_overdue',
                'name' => 'Vendor Bill Overdue',
                'description' => 'Alert when a vendor bill passes its due date with an unpaid balance.',
                'recipient_role' => 'admin',
                'subject' => 'OVERDUE Vendor Bill {{bill_number}} — Tech Googly',
                'body' => '<p>Vendor bill <strong>{{bill_number}}</strong> from <strong>{{vendor_name}}</strong> (Balance: {{balance_amount}}) is overdue since {{due_date}}.</p>',
            ],
            [
                'event_key' => 'recurring_expense_generated',
                'name' => 'Recurring Expense Generated',
                'description' => 'Notification when a scheduled recurring expense generates a new expense entry.',
                'recipient_role' => 'admin',
                'subject' => 'Recurring Expense {{expense_code}} Generated — Tech Googly',
                'body' => '<p>A new expense <strong>{{expense_code}}</strong> ({{expense_title}}) for <strong>{{expense_amount}}</strong> has been generated from recurring schedule {{recurring_code}}.</p>',
            ],
        ];

        foreach ($emailEvents as $ev) {
            EmailEventRule::updateOrCreate(
                ['event_key' => $ev['event_key']],
                [
                    'label' => $ev['name'],
                    'category' => 'finance',
                    'is_enabled' => true,
                    'is_implemented' => true,
                    'notify_customer' => false,
                    'notify_partner' => false,
                    'notify_admin' => $ev['recipient_role'] === 'admin',
                ]
            );

            EmailTemplate::updateOrCreate(
                ['event_key' => $ev['event_key']],
                [
                    'name' => $ev['name'],
                    'category' => 'finance',
                    'subject' => $ev['subject'],
                    'html_body' => $ev['body'],
                    'text_body' => strip_tags($ev['body']),
                    'recipient_role' => $ev['recipient_role'],
                    'is_active' => true,
                ]
            );
        }
    }
}
