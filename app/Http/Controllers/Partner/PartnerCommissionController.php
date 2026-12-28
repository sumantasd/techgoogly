<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\PartnerCommission;
use App\Models\PartnerPayout;
use Illuminate\Http\Request;

class PartnerCommissionController extends Controller
{
    public function index(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403, 'Partner profile not linked to your account.');
        $this->authorize('viewAny', PartnerCommission::class);

        $query = PartnerCommission::with([
            'customer:id,customer_code,company_name,contact_name',
            'project:id,project_code,title',
            'invoice:id,invoice_number',
            'payout:id,payout_code,payout_date,payment_method,payment_reference',
        ])->where('partner_id', $partner->id);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $commissions = $query->latest('id')->paginate(12)->withQueryString();

        $summary = [
            'total' => (float) PartnerCommission::where('partner_id', $partner->id)->sum('commission_amount'),
            'pending' => (float) PartnerCommission::where('partner_id', $partner->id)->where('status', 'pending')->sum('commission_amount'),
            'approved' => (float) PartnerCommission::where('partner_id', $partner->id)->where('status', 'approved')->sum('balance_amount'),
            'paid' => (float) PartnerCommission::where('partner_id', $partner->id)->whereIn('status', ['approved', 'paid'])->sum('paid_amount'),
        ];

        $payouts = PartnerPayout::where('partner_id', $partner->id)
            ->latest('payout_date')
            ->latest('id')
            ->take(10)
            ->get();

        return view('partner.commissions.index', compact('partner', 'commissions', 'summary', 'payouts'));
    }

    public function payouts(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403);
        $this->authorize('viewAny', PartnerCommission::class);

        $payouts = PartnerPayout::with(['allocatedCommissions'])
            ->where('partner_id', $partner->id)
            ->latest('payout_date')
            ->latest('id')
            ->paginate(12);

        $totalPaid = (float) PartnerPayout::where('partner_id', $partner->id)->sum('amount');

        return view('partner.commissions.payouts', compact('partner', 'payouts', 'totalPaid'));
    }

    public function outstanding(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403);
        $this->authorize('viewAny', PartnerCommission::class);

        $approvedUnpaid = PartnerCommission::with(['customer:id,company_name,contact_name', 'project:id,project_code,title'])
            ->where('partner_id', $partner->id)
            ->where('status', 'approved')
            ->where('balance_amount', '>', 0)
            ->latest('id')
            ->paginate(12);

        $outstandingTotal = (float) PartnerCommission::where('partner_id', $partner->id)
            ->where('status', 'approved')
            ->sum('balance_amount');

        return view('partner.commissions.outstanding', compact('partner', 'approvedUnpaid', 'outstandingTotal'));
    }
}
