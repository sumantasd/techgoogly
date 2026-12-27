<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendZohoCpaasEmailJob;
use App\Models\ActivityLog;
use App\Models\EmailEventRule;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use App\Services\Email\ZohoCpaasEmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminCommunicationController extends Controller
{
    public function index(Request $request, ZohoCpaasEmailService $zoho)
    {
        $statusSummary = [
            'enabled' => (bool) config('zoho_cpaas.enabled'),
            'configured' => $zoho->isConfigured(),
            'api_url' => config('zoho_cpaas.api_url') ?: 'Not set',
            'token_present' => !empty(config('zoho_cpaas.api_token')),
            'from_email' => config('zoho_cpaas.from_email'),
            'from_name' => config('zoho_cpaas.from_name'),
            'reply_to' => config('zoho_cpaas.reply_to'),
            'queue_driver' => config('queue.default'),
        ];

        $stats = [
            'accepted' => EmailLog::where('status', 'accepted')->count(),
            'delivered' => EmailLog::where('status', 'delivered')->count(),
            'bounced' => EmailLog::where('status', 'bounced')->count(),
            'queued' => EmailLog::where('status', 'queued')->count(),
            'processing' => EmailLog::where('status', 'sending')->count(),
            'failed' => EmailLog::where('status', 'failed')->count(),
            'total' => EmailLog::count(),
        ];

        $queueConnection = (string) config('queue.default');
        $queueSummary = [
            'connection' => $queueConnection,
            'pending_jobs' => ($queueConnection === 'database' && Schema::hasTable('jobs')) ? DB::table('jobs')->count() : 0,
            'failed_jobs' => Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0,
        ];

        $logQuery = EmailLog::with('sender')->latest('id');
        if ($st = $request->input('status')) {
            $logQuery->where('status', $st);
        }
        if ($ev = $request->input('event_key')) {
            $logQuery->where('event_key', $ev);
        }

        $logs = $logQuery->paginate(15)->withQueryString();
        $rules = EmailEventRule::orderBy('category')->orderBy('id')->get();
        $templates = EmailTemplate::orderBy('category')->orderBy('id')->get();

        return view('admin.communications.index', compact('statusSummary', 'stats', 'queueSummary', 'logs', 'rules', 'templates'));
    }

    public function processQueue()
    {
        if (config('queue.default') === 'sync') {
            return back()->with('success', 'Queue driver is set to sync; emails are processed immediately on dispatch.');
        }

        $before = Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0;
        Artisan::call('queue:work', [
            '--stop-when-empty' => true,
            '--tries' => 4,
            '--timeout' => 60,
        ]);
        $after = Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0;
        $processed = max(0, $before - $after);

        ActivityLog::record('email_queue_processed', 'email', "Processed {$processed} queued job(s) manually from Communication Center");

        return back()->with('success', "Processed {$processed} queued job(s). Remaining pending jobs: {$after}.");
    }

    public function sendTest(Request $request, ZohoCpaasEmailService $zoho)
    {
        $data = $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:200'],
        ]);

        $subject = $data['subject'] ?: 'Tech Googly — Transactional Email Verification';
        $html = view('emails.layouts.techgoogly', [
            'subject' => $subject,
            'greeting' => 'Hello,',
            'bodyHtml' => '<p>This is a confirmation email from Tech Googly verifying that our transactional email layout and delivery pipeline are operating properly.</p><p>If you received this message, your notifications from Tech Googly are active.</p>',
            'supportEmail' => config('zoho_cpaas.reply_to', 'info@techgoogly.com'),
        ])->render();

        $log = EmailLog::create([
            'event_key' => 'admin_test_email',
            'recipient_email' => $data['test_email'],
            'recipient_name' => $data['test_email'],
            'subject' => $subject,
            'html_body' => $html,
            'text_body' => strip_tags($html),
            'status' => 'sending',
            'attempts' => 1,
            'provider' => 'zoho_cpaas',
            'sent_by_user_id' => $request->user()->id,
            'queued_at' => now(),
        ]);

        $res = $zoho->send([
            'to' => [['email' => $data['test_email'], 'name' => $data['test_email']]],
            'subject' => $subject,
            'html_body' => $html,
            'text_body' => strip_tags($html),
        ]);

        if ($res['accepted']) {
            $log->update([
                'status' => 'accepted',
                'provider_request_id' => $res['request_id'],
                'provider_http_status' => $res['http_status'],
                'provider_response' => $res['response'],
                'accepted_at' => now(),
            ]);
            ActivityLog::record('test_email_accepted', 'email', "Zoho CPaaS accepted test email to {$data['test_email']}", $log);

            return back()->with('success', "Test email accepted by Zoho CPaaS API (Request ID: " . ($res['request_id'] ?: 'N/A') . ").");
        }

        $log->update([
            'status' => 'failed',
            'provider_http_status' => $res['http_status'],
            'provider_response' => $res['response'],
            'error_message' => $res['error'],
            'failed_at' => now(),
        ]);
        ActivityLog::record('test_email_failed', 'email', "Zoho CPaaS test email failed for {$data['test_email']}: {$res['error']}", $log);

        return back()->with('error', "Test email was not accepted: {$res['error']}");
    }

    public function retryLog(EmailLog $log)
    {
        if ($log->status === 'accepted') {
            return back()->with('error', 'This email was already accepted by Zoho CPaaS.');
        }

        $log->update([
            'status' => 'queued',
            'error_message' => null,
            'queued_at' => now(),
        ]);

        SendZohoCpaasEmailJob::dispatch($log->id);

        ActivityLog::record('email_retried', 'email', "Queued retry for email log #{$log->id}", $log);

        return back()->with('success', "Email #{$log->id} has been re-queued for delivery.");
    }

    public function updateRule(Request $request, EmailEventRule $rule)
    {
        $rule->update([
            'is_enabled' => $request->boolean('is_enabled'),
            'notify_customer' => $request->boolean('notify_customer'),
            'notify_partner' => $request->boolean('notify_partner'),
            'notify_admin' => $request->boolean('notify_admin'),
            'custom_admin_email' => $request->input('custom_admin_email') ?: null,
        ]);

        ActivityLog::record('email_rule_updated', 'email', "Updated notification rule {$rule->event_key}", $rule);

        return back()->with('success', "Updated notification rule for {$rule->label}.");
    }

    public function editTemplate(EmailTemplate $template)
    {
        return view('admin.communications.template-edit', compact('template'));
    }

    public function updateTemplate(Request $request, EmailTemplate $template)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'html_body' => ['required', 'string'],
            'text_body' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $template->update($data);

        ActivityLog::record('email_template_updated', 'email', "Updated email template {$template->event_key}", $template);

        return redirect()->route('admin.communications.index')->with('success', "Template '{$template->name}' updated.");
    }
}
