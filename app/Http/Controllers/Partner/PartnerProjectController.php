<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class PartnerProjectController extends Controller
{
    public function index(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403, 'Partner profile not linked to your account.');
        $this->authorize('viewAny', Project::class);

        $assignedCustomerIds = $partner->activeCustomers()->pluck('customers.id');

        $query = Project::with(['customer:id,customer_code,company_name,contact_name'])
            ->where(function ($q) use ($partner, $assignedCustomerIds) {
                $q->where('partner_id', $partner->id);
                if ($assignedCustomerIds->isNotEmpty()) {
                    $q->orWhereIn('customer_id', $assignedCustomerIds);
                }
            });

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('project_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            });
        }

        $projects = $query->latest('id')->paginate(12)->withQueryString();

        return view('partner.projects.index', compact('partner', 'projects'));
    }

    public function show(Request $request, Project $project)
    {
        $this->authorize('view', $project);

        $partner = $request->user()->channelPartner;
        $project->load([
            'customer:id,customer_code,company_name,contact_name',
            'milestones' => fn ($q) => $q->orderBy('sort_order')->orderBy('due_date'),
        ]);

        return view('partner.projects.show', compact('partner', 'project'));
    }

    public function milestones(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403, 'Partner profile not linked to your account.');
        $this->authorize('viewAny', Project::class);

        $assignedCustomerIds = $partner->activeCustomers()->pluck('customers.id');

        $projects = Project::with([
            'customer:id,company_name,contact_name',
            'milestones' => fn ($q) => $q->where('is_client_visible', true)->orderBy('sort_order')->orderBy('due_date'),
        ])
            ->where(function ($q) use ($partner, $assignedCustomerIds) {
                $q->where('partner_id', $partner->id);
                if ($assignedCustomerIds->isNotEmpty()) {
                    $q->orWhereIn('customer_id', $assignedCustomerIds);
                }
            })
            ->whereHas('milestones', fn ($q) => $q->where('is_client_visible', true))
            ->latest('id')
            ->paginate(10);

        return view('partner.projects.milestones', compact('partner', 'projects'));
    }

    public function progress(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403, 'Partner profile not linked to your account.');
        $this->authorize('viewAny', Project::class);

        $assignedCustomerIds = $partner->activeCustomers()->pluck('customers.id');

        $projects = Project::with(['customer:id,company_name,contact_name'])
            ->withCount('tasks')
            ->where(function ($q) use ($partner, $assignedCustomerIds) {
                $q->where('partner_id', $partner->id);
                if ($assignedCustomerIds->isNotEmpty()) {
                    $q->orWhereIn('customer_id', $assignedCustomerIds);
                }
            })
            ->latest('id')
            ->paginate(12);

        return view('partner.projects.progress', compact('partner', 'projects'));
    }
}
