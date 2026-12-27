<?php

namespace Database\Seeders;

use App\Models\EmailEventRule;
use App\Models\EmailTemplate;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class KycAndSupportSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['slug' => 'kyc.view', 'name' => 'View Customer KYC', 'module' => 'kyc'],
            ['slug' => 'kyc.review', 'name' => 'Review Customer KYC', 'module' => 'kyc'],
            ['slug' => 'kyc.verify', 'name' => 'Verify or Reject Customer KYC', 'module' => 'kyc'],
            ['slug' => 'kyc.submit', 'name' => 'Submit Own KYC', 'module' => 'kyc'],
            ['slug' => 'tickets.view', 'name' => 'View Support Tickets', 'module' => 'tickets'],
            ['slug' => 'tickets.create', 'name' => 'Create Support Tickets', 'module' => 'tickets'],
            ['slug' => 'tickets.reply', 'name' => 'Reply to Support Tickets', 'module' => 'tickets'],
            ['slug' => 'tickets.assign', 'name' => 'Assign Support Tickets', 'module' => 'tickets'],
            ['slug' => 'tickets.close', 'name' => 'Close Support Tickets', 'module' => 'tickets'],
        ];

        $permIds = [];
        foreach ($permissions as $p) {
            $perm = Permission::firstOrCreate(['slug' => $p['slug']], $p);
            $permIds[$p['slug']] = $perm->id;
        }

        if ($admin = Role::where('slug', 'admin')->first()) {
            $admin->permissions()->syncWithoutDetaching(array_values($permIds));
        }
        if ($manager = Role::where('slug', 'manager')->first()) {
            $manager->permissions()->syncWithoutDetaching([$permIds['kyc.view'], $permIds['kyc.review'], $permIds['tickets.view'], $permIds['tickets.assign'], $permIds['tickets.reply']]);
        }
        if ($support = Role::where('slug', 'support_executive')->first()) {
            $support->permissions()->syncWithoutDetaching([$permIds['tickets.view'], $permIds['tickets.create'], $permIds['tickets.reply'], $permIds['tickets.close']]);
        }
        if ($customer = Role::where('slug', 'customer')->first()) {
            $customer->permissions()->syncWithoutDetaching([$permIds['kyc.submit'], $permIds['tickets.view'], $permIds['tickets.create'], $permIds['tickets.reply']]);
        }

        $events = [
            ['kyc_submitted', 'KYC Submitted', 'kyc', true, false, true, 'KYC Application Submitted — Tech Googly', '<p>Your KYC application (<strong>{{kyc_type}}</strong>) has been received and queued for verification.</p>'],
            ['kyc_under_review', 'KYC Under Review', 'kyc', true, false, false, 'KYC Application Under Review', '<p>Your KYC application is currently being reviewed by our compliance team.</p>'],
            ['kyc_verified', 'KYC Verified', 'kyc', true, false, false, 'KYC Verification Approved — Tech Googly', '<p>Congratulations! Your KYC verification has been approved.</p>'],
            ['kyc_rejected', 'KYC Rejected', 'kyc', true, false, false, 'KYC Verification Update — Action Required', '<p>Your KYC application could not be approved. Reason: <strong>{{reason}}</strong></p>'],
            ['kyc_more_info_required', 'KYC More Information Required', 'kyc', true, false, false, 'Additional Information Requested for Your KYC', '<p>Our review team requested additional information for your KYC: <strong>{{message}}</strong></p>'],

            ['ticket_created', 'Support Ticket Created', 'support', true, false, true, 'Support Ticket Created: {{ticket_number}}', '<p>Ticket <strong>{{ticket_number}}</strong> (<em>{{subject}}</em>) has been created.</p>'],
            ['ticket_assigned', 'Support Ticket Assigned', 'support', true, false, true, 'Ticket Assigned: {{ticket_number}}', '<p>Ticket <strong>{{ticket_number}}</strong> has been assigned to <strong>{{assignee_name}}</strong>.</p>'],
            ['ticket_staff_replied', 'Support Ticket: Staff Replied', 'support', true, false, false, 'New Reply on Ticket {{ticket_number}}', '<p>Our support team replied to ticket <strong>{{ticket_number}}</strong>.</p>'],
            ['ticket_customer_replied', 'Support Ticket: Customer Replied', 'support', false, false, true, 'Customer Replied on Ticket {{ticket_number}}', '<p>Customer replied on ticket <strong>{{ticket_number}}</strong>.</p>'],
            ['ticket_status_changed', 'Support Ticket Status Changed', 'support', true, false, false, 'Ticket {{ticket_number}} Status Updated: {{status}}', '<p>Ticket <strong>{{ticket_number}}</strong> status is now <strong>{{status}}</strong>.</p>'],
            ['ticket_resolved', 'Support Ticket Resolved', 'support', true, false, false, 'Ticket Resolved: {{ticket_number}}', '<p>Ticket <strong>{{ticket_number}}</strong> has been marked as resolved.</p>'],
            ['ticket_closed', 'Support Ticket Closed', 'support', true, false, false, 'Ticket Closed: {{ticket_number}}', '<p>Ticket <strong>{{ticket_number}}</strong> has been closed.</p>'],
        ];

        foreach ($events as [$key, $label, $category, $cust, $partner, $adminNotify, $subject, $html]) {
            EmailEventRule::updateOrCreate(
                ['event_key' => $key],
                [
                    'label' => $label,
                    'category' => $category,
                    'is_enabled' => true,
                    'is_implemented' => true,
                    'notify_customer' => $cust,
                    'notify_partner' => $partner,
                    'notify_admin' => $adminNotify,
                ]
            );

            EmailTemplate::updateOrCreate(
                ['event_key' => $key],
                [
                    'name' => $label,
                    'category' => $category,
                    'subject' => $subject,
                    'html_body' => $html,
                    'text_body' => strip_tags($html),
                    'recipient_role' => $adminNotify && !$cust && !$partner ? 'admin' : 'customer',
                    'is_active' => true,
                ]
            );
        }
    }
}
