<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\ServiceRenewal;
use App\Models\SupportTicket;
use App\Services\Operations\ServiceBillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartnerCustomerController extends Controller
{
    public function index(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403, 'Partner profile not linked to your account.');

        $query = $partner->activeCustomers()->withCount('projects');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('customer_code', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('customers.status', $status);
        }
        if ($approval = $request->input('approval_status')) {
            if (in_array($approval, ['pending', 'pending_approval'], true)) {
                $query->whereIn('customers.approval_status', ['pending', 'pending_approval']);
            } else {
                $query->where('customers.approval_status', $approval);
            }
        }

        $customerStats = [
            'total' => $partner->activeCustomers()->count(),
            'active' => $partner->activeCustomers()->where('customers.status', 'active')->count(),
            'pending_approvals' => $partner->activeCustomers()->whereIn('customers.approval_status', ['pending', 'pending_approval'])->count(),
        ];

        $customers = $query->latest('customers.id')->paginate(12)->withQueryString();

        return view('partner.customers.index', compact('partner', 'customers', 'customerStats'));
    }

    public function create(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403, 'Partner profile not linked to your account.');

        return view('partner.customers.create', compact('partner'));
    }

    public function store(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403, 'Partner profile not linked to your account.');
        $this->authorize('create', Customer::class);

        $data = $request->validate([
            'company_name' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:120'],
            'gstin' => ['nullable', 'string', 'max:30'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:customers,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'billing_address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1500'],
            'request_login' => ['nullable', 'boolean'],
        ]);

        $requestLogin = $partner->can_request_customer_login && $request->boolean('request_login');

        $customer = DB::transaction(function () use ($data, $partner, $request, $requestLogin) {
            $customer = Customer::create([
                'customer_code' => Customer::generateCode(),
                'company_name' => $data['company_name'] ?? null,
                'industry' => $data['industry'] ?? null,
                'gstin' => $data['gstin'] ?? null,
                'contact_name' => $data['contact_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'country' => $data['country'] ?? null,
                'billing_address' => $data['billing_address'] ?? null,
                'notes' => $data['notes'] ?? null,
                'login_status' => 'none',
                'login_requested_by_partner' => $requestLogin,
                'status' => 'pending',
                'approval_status' => 'pending_approval',
                'created_by_user_id' => $request->user()->id,
            ]);

            $customer->partners()->attach($partner->id, [
                'relationship_type' => 'primary',
                'notes' => 'Submitted by Partner ' . $partner->partner_code,
                'is_active' => true,
                'assigned_by' => $request->user()->id,
                'assigned_at' => now(),
            ]);

            return $customer;
        });

        ActivityLog::record('partner_customer_submitted', 'customers', "Partner {$partner->partner_code} submitted customer {$customer->customer_code} for Admin approval", $customer);

        return redirect()->route('partner.customers.show', $customer)
            ->with('success', 'Customer submission recorded and queued for Tech Googly Admin approval.');
    }

    public function show(Request $request, Customer $customer, ServiceBillingService $serviceBilling)
    {
        $this->authorize('view', $customer);

        $partner = $request->user()->channelPartner;
        $customer->load(['projects' => fn ($q) => $q->where(function ($sub) use ($partner) {
            $sub->where('partner_id', $partner->id)
                ->orWhereHas('customer.activePartners', fn ($p) => $p->where('channel_partners.id', $partner->id));
        })]);

        $services = $serviceBilling->customerServicesFeed($customer->id);
        $upcomingRenewals = ServiceRenewal::where('customer_id', $customer->id)
            ->whereNotIn('payment_status', ['paid', 'cancelled'])
            ->orderBy('due_date')
            ->get();
        $renewalHistory = ServiceRenewal::where('customer_id', $customer->id)
            ->where(fn ($q) => $q->where('payment_status', 'paid')->orWhere('status', 'renewed'))
            ->latest('due_date')
            ->take(10)
            ->get();
        $tickets = SupportTicket::where('customer_id', $customer->id)
            ->where('partner_id', $partner->id)
            ->latest('id')
            ->take(10)
            ->get();

        $activities = ActivityLog::where('subject_type', $customer->getMorphClass())
            ->where('subject_id', $customer->id)
            ->latest()
            ->take(10)
            ->get();

        $invoices = Invoice::with(['project:id,title', 'payments.receipt'])
            ->where('customer_id', $customer->id)
            ->where('status', '!=', 'draft')
            ->latest('id')
            ->get();

        $payments = Payment::with(['invoice:id,invoice_number', 'receipt:id,payment_id,receipt_number'])
            ->where('customer_id', $customer->id)
            ->latest('id')
            ->get();

        $receipts = Receipt::with(['invoice:id,invoice_number', 'payment:id,payment_reference,payment_method,amount,payment_date'])
            ->where('customer_id', $customer->id)
            ->latest('id')
            ->get();

        $outstandingInvoices = $invoices
            ->filter(fn ($inv) => !in_array($inv->status, ['draft', 'paid', 'cancelled'], true) && (float) $inv->balance_due > 0)
            ->sortBy('due_date')
            ->values();

        $totalOutstanding = (float) $outstandingInvoices->sum('balance_due');

        return view('partner.customers.show', compact(
            'partner',
            'customer',
            'services',
            'upcomingRenewals',
            'renewalHistory',
            'tickets',
            'activities',
            'invoices',
            'payments',
            'receipts',
            'outstandingInvoices',
            'totalOutstanding'
        ));
    }
}
