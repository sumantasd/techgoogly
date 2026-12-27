<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Services\Payments\ProjectMilestoneBillingService;
use Illuminate\Http\Request;

class ClientProjectController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        $projects = $customer
            ? Project::with(['service:id,title', 'projectManager:id,name'])
                ->withCount(['milestones' => fn ($q) => $q->where('is_client_visible', true)])
                ->where('customer_id', $customer->id)
                ->latest('id')
                ->paginate(9)
            : collect();

        return view('client.projects.index', compact('projects'));
    }

    public function show(Project $project, ProjectMilestoneBillingService $billingService)
    {
        $this->authorize('view', $project);

        $project->load([
            'service:id,title',
            'projectManager:id,name',
            'quotation:id,quotation_number',
            'milestones' => fn ($q) => $q->where('is_client_visible', true)->with('invoice:id,invoice_number,status,balance_due'),
        ]);

        $projectInvoices = Invoice::where('project_id', $project->id)
            ->where('customer_id', $project->customer_id)
            ->where('status', '!=', 'draft')
            ->latest('id')
            ->get();

        $projectPayments = Payment::with(['invoice:id,invoice_number', 'receipt:id,payment_id,receipt_number'])
            ->whereIn('invoice_id', $projectInvoices->pluck('id'))
            ->where('customer_id', $project->customer_id)
            ->latest('id')
            ->get();

        $activities = ActivityLog::where('subject_type', $project->getMorphClass())
            ->where('subject_id', $project->id)
            ->whereIn('action', [
                'project_created',
                'project_updated',
                'milestone_created',
                'milestone_updated',
                'project_milestones_synced',
                'quotation_converted_to_project',
            ])
            ->latest()
            ->take(15)
            ->get();

        return view('client.projects.show', compact('project', 'projectInvoices', 'projectPayments', 'activities', 'billingService'));
    }
}
