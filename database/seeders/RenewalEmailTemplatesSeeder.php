<?php

namespace Database\Seeders;

use App\Models\EmailEventRule;
use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class RenewalEmailTemplatesSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            [
                'event_key' => 'renewal_reminder',
                'name' => 'Service Renewal Reminder',
                'category' => 'renewals',
                'subject' => 'Renewal Reminder: {{service_name}} due on {{due_date}}',
                'html_body' => '<p>This is a friendly reminder from Tech Googly that your service <strong>{{service_name}}</strong> for <strong>{{company_name}}</strong> is due for renewal on <strong>{{due_date}}</strong>.</p><p>Billing Period: <strong>{{billing_period}}</strong><br>Renewal Amount: <strong>{{renewal_amount}}</strong></p><p>If you have any questions, reach us at {{support_email}}.</p>',
                'is_enabled' => true,
            ],
            [
                'event_key' => 'renewal_due_today',
                'name' => 'Renewal Due Today Notice',
                'category' => 'renewals',
                'subject' => 'Action Required: {{service_name}} renewal due today ({{due_date}})',
                'html_body' => '<p>Your service <strong>{{service_name}}</strong> for <strong>{{company_name}}</strong> is due for renewal today (<strong>{{due_date}}</strong>).</p><p>Amount Due: <strong>{{renewal_amount}}</strong><br>Invoice: <strong>{{invoice_number}}</strong></p><p>Please complete payment to avoid any service interruption.</p>',
                'is_enabled' => true,
            ],
            [
                'event_key' => 'renewal_overdue',
                'name' => 'Renewal Overdue Notice',
                'category' => 'renewals',
                'subject' => 'Overdue Notice: {{service_name}} renewal (Due {{due_date}})',
                'html_body' => '<p>Your renewal for <strong>{{service_name}}</strong> ({{company_name}}) was due on <strong>{{due_date}}</strong> and currently shows status <strong>{{payment_status}}</strong>.</p><p>Amount Due: <strong>{{renewal_amount}}</strong><br>Invoice: <strong>{{invoice_number}}</strong></p><p>Please settle the invoice at your earliest convenience or contact {{support_email}}.</p>',
                'is_enabled' => true,
            ],
            [
                'event_key' => 'maintenance_payment_reminder',
                'name' => 'Maintenance Payment Reminder',
                'category' => 'renewals',
                'subject' => 'Maintenance Billing Reminder: {{service_name}} ({{billing_period}})',
                'html_body' => '<p>Your scheduled maintenance billing for <strong>{{service_name}}</strong> ({{company_name}}) covering <strong>{{billing_period}}</strong> is due on <strong>{{due_date}}</strong>.</p><p>Amount: <strong>{{renewal_amount}}</strong><br>Invoice: <strong>{{invoice_number}}</strong></p>',
                'is_enabled' => true,
            ],
            [
                'event_key' => 'renewal_payment_confirmed',
                'name' => 'Renewal Payment Confirmation',
                'category' => 'renewals',
                'subject' => 'Payment Confirmed: {{service_name}} renewed',
                'html_body' => '<p>Thank you! We have confirmed your payment for <strong>{{service_name}}</strong> ({{company_name}}). Your service renewal is now active.</p><p>Amount Paid: <strong>{{renewal_amount}}</strong><br>Billing Period: <strong>{{billing_period}}</strong></p>',
                'is_enabled' => true,
            ],
        ];

        foreach ($definitions as $def) {
            EmailEventRule::updateOrCreate(
                ['event_key' => $def['event_key']],
                [
                    'label' => $def['name'],
                    'category' => $def['category'],
                    'is_enabled' => $def['is_enabled'],
                    'is_implemented' => true,
                    'notify_customer' => true,
                ]
            );

            EmailTemplate::updateOrCreate(
                ['event_key' => $def['event_key']],
                [
                    'name' => $def['name'],
                    'category' => $def['category'],
                    'subject' => $def['subject'],
                    'html_body' => $def['html_body'],
                    'text_body' => strip_tags($def['html_body']),
                    'is_active' => true,
                ]
            );
        }
    }
}
