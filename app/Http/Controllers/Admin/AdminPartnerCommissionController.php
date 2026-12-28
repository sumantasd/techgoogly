<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\PartnerCommission;
use App\Models\PartnerPayout;
use App\Models\Project;
use App\Services\Partner\PartnerCommissionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPartnerCommissionController extends Controller
{
    public function dashboard()
    {
        $this->authorize('viewAny', PartnerCommission::class);

        $stats = [
            'total_amount' => (float) PartnerCommission::sum('commission_amount'),
            'total_count' => PartnerCommission::count(),
            'pending_amount' => (float) PartnerCommission::where('status', 'pending')->sum('commission_amount'),
            'pending_count' => PartnerCommission::where('status', 'pending')->count(),
            'approved_amount' => (float) PartnerCommission::where('status', 'approved')->sum('commission_amount'),
            'approved_count' => PartnerCommission::where('status', 'approved')->count(),
            'payable_amount' => (float) PartnerCommission::where('status', 'payable')->sum('balance_amount'),
            'payable_count' => PartnerCommission::where('status', 'payable')->count(),
            'paid_amount' => (float) PartnerCommission::whereIn('status', ['approved', 'payable', 'paid'])->sum('paid_amount'),
            'paid_count' => PartnerCommission::where('status', 'paid')->count(),
            'rejected_amount' => (float) PartnerCommission::whereIn('status', ['rejected', 'cancelled'])->sum('commission_amount'),
            'rejected_count' => PartnerCommission::whereIn('status', ['rejected', 'cancelled'])->count(),
            'outstanding_payout' => (float) PartnerCommission::whereIn('status', ['approved', 'payable'])->sum('balance_amount'),
        ];

        $recentCommissions = PartnerCommission::with(['partner:id,partner_code,company_name', 'customer:id,company_name,contact_name', 'project:id,project_code,title'])
            ->latest('id')
            ->take(8)
            ->get();

        $recentPayouts = PartnerPayout::with(['partner:id,partner_code,company_name', 'recorder:id,name'])
            ->latest('payout_date')
            ->latest('id')
            ->take(6)
            ->get();

        return view('admin.commissions.dashboard', compact('stats', 'recentCommissions', 'recentPayouts'));
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', PartnerCommission::class);

        $query = PartnerCommission::with([
            'partner:id,partner_code,company_name',
            'customer:id,customer_code,company_name,contact_name',
            'project:id,project_code,title',
            'invoice:id,invoice_number',
        ]);

        if ($partnerId = $request->input('partner_id')) {
            $query->where('partner_id', $partnerId);
        }
        if ($projectId = $request->input('project_id')) {
            $query->where('project_id', $projectId);
        }
        if ($invoiceId = $request->input('invoice_id')) {
            $query->where('invoice_id', $invoiceId);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('from_date')) {
            $query->whereDate('earned_at', '>=', $from);
        }
        if ($to = $request->input('to_date')) {
            $query->whereDate('earned_at', '<=', $to);
        }

        $commissions = $query->latest('id')->paginate(15)->withQueryString();
        $partners = ChannelPartner::orderBy('company_name')->get(['id', 'partner_code', 'company_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title']);
        $invoices = Invoice::latest('id')->limit(100)->get(['id', 'invoice_number']);

        return view('admin.commissions.index', compact('commissions', 'partners', 'projects', 'invoices'));
    }

    public function create()
    {
        abort_unless(auth()->user()->hasPermission('commissions.configure') || auth()->user()->isAdmin(), 403);

        $partners = ChannelPartner::where('status', 'active')->orderBy('company_name')->get(['id', 'partner_code', 'company_name', 'commission_type', 'commission_rate']);
        $customers = Customer::orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title']);
        $invoices = Invoice::latest('id')->limit(100)->get(['id', 'invoice_number', 'grand_total']);

        return view('admin.commissions.create', compact('partners', 'customers', 'projects', 'invoices'));
    }

    public function store(Request $request, PartnerCommissionService $service)
    {
        abort_unless($request->user()->hasPermission('commissions.configure') || $request->user()->isAdmin(), 403);

        $data = $request->validate([
            'partner_id' => ['required', 'exists:channel_partners,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'invoice_id' => ['nullable', 'exists:invoices,id'],
            'commission_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'commission_rate' => ['required', 'numeric', 'min:0.01'],
            'base_amount' => ['required', 'numeric', 'min:0'],
            'earned_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $partner = ChannelPartner::findOrFail($data['partner_id']);
        $commission = $service->createCommission($partner, $request->user(), $data);

        return redirect()->route('admin.commissions.show', $commission)
            ->with('success', "Commission {$commission->commission_code} generated.");
    }

    public function show(PartnerCommission $commission)
    {
        $this->authorize('view', $commission);
        $commission->load(['partner', 'customer', 'project', 'invoice', 'payout.recorder', 'approver', 'rejector']);

        return view('admin.commissions.show', compact('commission'));
    }

    public function approve(PartnerCommission $commission, PartnerCommissionService $service)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $service->approveCommission($commission, auth()->user());

        return back()->with('success', "Commission {$commission->commission_code} approved.");
    }

    public function markPayable(PartnerCommission $commission, PartnerCommissionService $service)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $service->markPayable($commission, auth()->user());

        return back()->with('success', "Commission {$commission->commission_code} marked as payable.");
    }

    public function reports(Request $request)
    {
        $this->authorize('viewAny', PartnerCommission::class);

        $from = $request->input('from_date');
        $to = $request->input('to_date');

        $baseQuery = PartnerCommission::query();
        if ($from) {
            $baseQuery->whereDate('earned_at', '>=', $from);
        }
        if ($to) {
            $baseQuery->whereDate('earned_at', '<=', $to);
        }

        if ($request->input('export') === 'csv') {
            $rows = (clone $baseQuery)->with(['partner:id,partner_code,company_name', 'project:id,project_code,title', 'invoice:id,invoice_number'])->latest('id')->get();
            $csv = "Commission Code,Partner Code,Partner Name,Project Code,Invoice Number,Basis,Rate,Base Amount,Commission Amount,Paid Amount,Balance Amount,Adjusted Amount,Status,Earned At\n";
            foreach ($rows as $r) {
                $csv .= implode(',', [
                    $r->commission_code,
                    $r->partner?->partner_code ?? '',
                    '"' . str_replace('"', '""', (string) ($r->partner?->company_name ?? '')) . '"',
                    $r->project?->project_code ?? '',
                    $r->invoice?->invoice_number ?? '',
                    $r->calculation_basis,
                    $r->commission_rate,
                    $r->base_amount,
                    $r->commission_amount,
                    $r->paid_amount,
                    $r->balance_amount,
                    $r->adjusted_amount,
                    $r->status,
                    $r->earned_at?->toDateString() ?? '',
                ]) . "\n";
            }
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="partner-commissions-report.csv"',
            ]);
        }

        $partnerSummary = (clone $baseQuery)
            ->selectRaw('partner_id, count(*) as total_count, sum(commission_amount) as total_commission, sum(paid_amount) as total_paid, sum(balance_amount) as total_balance')
            ->with('partner:id,partner_code,company_name')
            ->groupBy('partner_id')
            ->get();

        $projectSummary = (clone $baseQuery)
            ->whereNotNull('project_id')
            ->selectRaw('project_id, count(*) as total_count, sum(commission_amount) as total_commission, sum(paid_amount) as total_paid, sum(balance_amount) as total_balance')
            ->with('project:id,project_code,title')
            ->groupBy('project_id')
            ->get();

        return view('admin.commissions.reports', compact('partnerSummary', 'projectSummary', 'from', 'to'));
    }

    public function reject(Request $request, PartnerCommission $commission, PartnerCommissionService $service)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:1500']]);
        $service->rejectCommission($commission, $request->user(), $data['rejection_reason']);

        return back()->with('success', "Commission {$commission->commission_code} rejected.");
    }

    public function payouts(Request $request)
    {
        $this->authorize('viewAny', PartnerCommission::class);

        $selectedPartnerId = $request->input('partner_id');
        $partners = ChannelPartner::orderBy('company_name')->get(['id', 'partner_code', 'company_name']);

        $unpaidQuery = PartnerCommission::with(['partner:id,partner_code,company_name', 'project:id,project_code,title', 'invoice:id,invoice_number'])
            ->where('status', 'approved')
            ->where('balance_amount', '>', 0);

        if ($selectedPartnerId) {
            $unpaidQuery->where('partner_id', $selectedPartnerId);
        }

        $unpaidCommissions = $unpaidQuery->latest('id')->get();

        $payoutHistory = PartnerPayout::with(['partner:id,partner_code,company_name', 'recorder:id,name'])
            ->when($selectedPartnerId, fn ($q) => $q->where('partner_id', $selectedPartnerId))
            ->latest('payout_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.commissions.payouts', compact('partners', 'selectedPartnerId', 'unpaidCommissions', 'payoutHistory'));
    }

    public function storePayout(Request $request, PartnerCommissionService $service)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'partner_id' => ['required', 'exists:channel_partners,id'],
            'commission_ids' => ['required', 'array', 'min:1'],
            'commission_ids.*' => ['integer', 'exists:partner_commissions,id'],
            'amount' => ['nullable', 'numeric', 'min:0.01'],
            'payment_method' => ['required', Rule::in(array_keys(Expense::PAYMENT_METHODS))],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'idempotency_key' => ['nullable', 'string', 'max:120'],
            'payout_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $partner = ChannelPartner::findOrFail($data['partner_id']);
        $payout = $service->recordPayout($partner, $request->user(), $data['commission_ids'], $data);

        return redirect()->route('admin.commissions.payouts.show', $payout)
            ->with('success', "Payout {$payout->payout_code} recorded.");
    }

    public function showPayout(PartnerPayout $payout)
    {
        $this->authorize('viewAny', PartnerCommission::class);
        $payout->load(['partner', 'recorder', 'allocatedCommissions.project', 'allocatedCommissions.invoice']);

        return view('admin.commissions.payout-show', compact('payout'));
    }
}
