<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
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

        $customers = $query->latest('customers.id')->paginate(12)->withQueryString();

        return view('partner.customers.index', compact('partner', 'customers'));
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
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:customers,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1500'],
            'request_login' => ['nullable', 'boolean'],
        ]);

        $requestLogin = $partner->can_request_customer_login && $request->boolean('request_login');

        $customer = DB::transaction(function () use ($data, $partner, $request, $requestLogin) {
            $customer = Customer::create([
                'customer_code' => Customer::generateCode(),
                'company_name' => $data['company_name'] ?? null,
                'industry' => $data['industry'] ?? null,
                'contact_name' => $data['contact_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? null,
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

    public function show(Request $request, Customer $customer)
    {
        $this->authorize('view', $customer);

        $partner = $request->user()->channelPartner;
        $customer->load(['projects' => fn ($q) => $q->where(function ($sub) use ($partner) {
            $sub->where('partner_id', $partner->id)->orWhereNotNull('id');
        })]);

        $activities = ActivityLog::where('subject_type', $customer->getMorphClass())
            ->where('subject_id', $customer->id)
            ->latest()
            ->take(10)
            ->get();

        return view('partner.customers.show', compact('partner', 'customer', 'activities'));
    }
}
