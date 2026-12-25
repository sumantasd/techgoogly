<?php

namespace Database\Seeders;

use App\Models\EmailEventRule;
use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailSystemSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            // ACCOUNT (Active in Phase 1-2)
            ['customer_created', 'Customer Account Created by Admin', 'account', true, true, false, false, 'Welcome to Tech Googly — Customer Account Created', '<p>Your organization profile <strong>{{company_name}}</strong> has been registered with Tech Googly.</p><p>Customer Code: <strong>{{customer_code}}</strong></p>'],
            ['partner_created', 'Partner Account Created', 'account', true, false, true, false, 'Welcome to the Tech Googly Partner Network', '<p>Your Channel Partner profile <strong>{{company_name}}</strong> has been created.</p><p>Partner Code: <strong>{{partner_code}}</strong></p>'],
            ['account_invitation', 'Portal Account Invitation', 'account', true, true, true, false, 'Activate Your Tech Googly Portal Account', '<p>You have been invited to access the Tech Googly {{role_label}} Portal. Please set up your password using the secure link below. This link expires in {{expires_hours}} hours and can only be used once.</p>'],
            ['password_setup_completed', 'Password Setup Completed', 'account', true, true, true, false, 'Your Tech Googly Portal Account is Now Active', '<p>Your password setup is complete and your portal account is now active. You may sign in anytime using your registered email address.</p>'],
            ['password_reset_requested', 'Password Reset Requested', 'account', true, true, true, true, 'Reset Your Tech Googly Account Password', '<p>We received a request to reset your Tech Googly account password. Click the button below to choose a new password. This link expires in {{expires_minutes}} minutes.</p>'],

            // ADMIN (Active in Phase 1-2)
            ['admin_new_customer', 'Admin Alert: New Customer Created', 'admin', true, false, false, true, 'New Customer Registered: {{company_name}}', '<p>A new customer record (<strong>{{customer_code}}</strong> — {{contact_name}}) has been created in the master database.</p>'],
            ['admin_new_enquiry', 'Admin Alert: New Website Enquiry', 'admin', true, false, false, true, 'New Website Lead: {{name}} ({{service_interest}})', '<p>A new enquiry has been submitted from the website contact form.</p><p><strong>Name:</strong> {{name}}<br><strong>Email:</strong> {{email}}<br><strong>Service:</strong> {{service_interest}}</p>'],

            // PREPARED FUTURE MODULES (is_implemented = false until respective phases)
            ['project_assigned', 'Project Assigned', 'project', false, true, true, false, 'Project Assigned: {{project_title}}', '<p>Project <strong>{{project_title}}</strong> has been assigned.</p>'],
            ['project_started', 'Project Started', 'project', false, true, true, false, 'Project Started: {{project_title}}', '<p>Work has started on <strong>{{project_title}}</strong>.</p>'],
            ['project_progress_update', 'Project Progress Update', 'project', false, true, true, false, 'Progress Update: {{project_title}}', '<p>Project progress is now <strong>{{progress_percent}}%</strong>.</p>'],
            ['milestone_completed', 'Milestone Completed', 'project', false, true, true, false, 'Milestone Completed: {{milestone_title}}', '<p>Milestone <strong>{{milestone_title}}</strong> has been completed.</p>'],
            ['project_completed', 'Project Completed', 'project', false, true, true, false, 'Project Completed: {{project_title}}', '<p>Your project <strong>{{project_title}}</strong> has been completed.</p>'],

            ['quotation_created', 'Quotation Created', 'quotation', false, true, true, false, 'Quotation Prepared: {{quote_number}}', '<p>Quotation <strong>{{quote_number}}</strong> has been prepared.</p>'],
            ['quotation_sent', 'Quotation Sent', 'quotation', false, true, true, false, 'Quotation Ready for Review: {{quote_number}}', '<p>Your quotation <strong>{{quote_number}}</strong> is ready for review.</p>'],
            ['quotation_status_changed', 'Quotation Accepted or Rejected', 'quotation', false, false, true, true, 'Quotation {{status}}: {{quote_number}}', '<p>Quotation <strong>{{quote_number}}</strong> has been marked <strong>{{status}}</strong>.</p>'],

            ['invoice_generated', 'Invoice Generated', 'billing', false, true, true, false, 'Invoice Issued: {{invoice_number}}', '<p>Invoice <strong>{{invoice_number}}</strong> has been generated.</p>'],
            ['payment_due', 'Payment Due Reminder', 'billing', false, true, true, false, 'Payment Due: {{invoice_number}}', '<p>Payment is due for invoice <strong>{{invoice_number}}</strong>.</p>'],
            ['payment_received', 'Payment Received (Verified)', 'billing', false, true, true, true, 'Payment Received: {{receipt_number}}', '<p>We have verified your payment for invoice <strong>{{invoice_number}}</strong>.</p>'],
            ['payment_failed', 'Payment Failed', 'billing', false, true, false, true, 'Payment Attempt Failed: {{invoice_number}}', '<p>A payment attempt for invoice <strong>{{invoice_number}}</strong> did not complete.</p>'],
            ['receipt_generated', 'Payment Receipt Generated', 'billing', false, true, false, false, 'Payment Receipt: {{receipt_number}}', '<p>Your official receipt <strong>{{receipt_number}}</strong> is ready.</p>'],

            ['renewal_reminder', 'Renewal Reminder', 'renewal', false, true, true, false, 'Upcoming Renewal: {{asset_name}}', '<p>Your service <strong>{{asset_name}}</strong> is due for renewal on {{renewal_date}}.</p>'],
            ['renewal_invoice', 'Renewal Invoice Generated', 'renewal', false, true, true, false, 'Renewal Invoice: {{invoice_number}}', '<p>A renewal invoice has been generated for <strong>{{asset_name}}</strong>.</p>'],
            ['renewal_payment_confirmed', 'Renewal Payment Confirmation', 'renewal', false, true, true, false, 'Renewal Confirmed: {{asset_name}}', '<p>Your renewal payment for <strong>{{asset_name}}</strong> has been verified.</p>'],
            ['renewal_overdue', 'Renewal Overdue Alert', 'renewal', false, true, true, true, 'Overdue Renewal Alert: {{asset_name}}', '<p>Renewal for <strong>{{asset_name}}</strong> is overdue.</p>'],

            ['partner_customer_assigned', 'Partner: Customer Assigned', 'partner', false, false, true, false, 'Customer Assigned: {{company_name}}', '<p>Customer <strong>{{company_name}}</strong> has been assigned to your partner account.</p>'],
            ['partner_project_assigned', 'Partner: Project Assigned', 'partner', false, false, true, false, 'Project Assigned: {{project_title}}', '<p>Project <strong>{{project_title}}</strong> has been assigned to your partner account.</p>'],
            ['commission_approved', 'Partner: Commission Approved', 'partner', false, false, true, false, 'Commission Approved', '<p>A commission record has been approved.</p>'],
            ['commission_payable', 'Partner: Commission Payable', 'partner', false, false, true, false, 'Commission Payable', '<p>Your approved commission is queued for payout.</p>'],
            ['commission_paid', 'Partner: Commission Paid', 'partner', false, false, true, false, 'Commission Payout Completed', '<p>Your commission payout <strong>{{payout_reference}}</strong> has been processed.</p>'],
        ];

        foreach ($events as [$key, $label, $category, $implemented, $cust, $partner, $admin, $subject, $html]) {
            EmailEventRule::updateOrCreate(
                ['event_key' => $key],
                [
                    'label' => $label,
                    'category' => $category,
                    'is_enabled' => $implemented,
                    'is_implemented' => $implemented,
                    'notify_customer' => $cust,
                    'notify_partner' => $partner,
                    'notify_admin' => $admin,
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
                    'recipient_role' => $admin && !$cust && !$partner ? 'admin' : ($partner && !$cust ? 'partner' : 'customer'),
                    'is_active' => true,
                ]
            );
        }
    }
}
