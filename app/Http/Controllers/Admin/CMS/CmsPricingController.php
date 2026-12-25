<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PricingPlan;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsPricingController extends Controller
{
    public function index(Request $request)
    {
        $query = PricingPlan::orderBy('sort_order', 'asc')->orderBy('id', 'asc');
        if ($request->filled('service_group')) {
            $query->where('service_group', $request->string('service_group'));
        }
        if ($request->filled('service_slug')) {
            $query->where('service_slug', $request->string('service_slug'));
        }
        if ($request->filled('tier_level')) {
            $query->where('tier_level', $request->string('tier_level'));
        }

        $plans = $query->paginate(25)->withQueryString();
        $groups = PricingPlan::SERVICE_GROUPS;
        $tiers = PricingPlan::TIERS;
        $serviceMap = PricingPlan::allServiceMap();
        $allPlans = PricingPlan::all();

        $matrix = [];
        foreach ($groups as $gKey => $g) {
            $servicesStatus = [];
            foreach ($g['services'] as $sSlug => $sName) {
                $tierStatuses = [];
                foreach (['low', 'medium', 'high'] as $tKey) {
                    $p = $allPlans->first(fn ($item) => $item->service_slug === $sSlug && $item->tier_level === $tKey);
                    $tierStatuses[$tKey] = $p;
                }
                $servicesStatus[$sSlug] = ['name' => $sName, 'tiers' => $tierStatuses];
            }
            $matrix[$gKey] = ['label' => $g['label'], 'services' => $servicesStatus];
        }

        return view('admin.cms.pricing.index', compact('plans', 'groups', 'tiers', 'serviceMap', 'matrix'));
    }

    public function create(Request $request)
    {
        $groups = PricingPlan::SERVICE_GROUPS;
        $tiers = PricingPlan::TIERS;
        $serviceMap = PricingPlan::allServiceMap();
        $prefillSlug = $request->query('service_slug');
        $prefillTier = $request->query('tier_level');
        $prefillGroup = $prefillSlug && isset($serviceMap[$prefillSlug]) ? $serviceMap[$prefillSlug]['group'] : $request->query('service_group', 'development');

        return view('admin.cms.pricing.create', compact('groups', 'tiers', 'serviceMap', 'prefillGroup', 'prefillSlug', 'prefillTier'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePlan($request);

        if (empty($validated['slug'])) {
            $base = $validated['service_slug']
                ? ($validated['service_slug'] . '-' . ($validated['tier_level'] ?: Str::slug($validated['name'])))
                : Str::slug($validated['name']);
            $validated['slug'] = PricingPlan::where('slug', $base)->exists() ? ($base . '-' . substr(uniqid(), -4)) : $base;
        }

        $plan = PricingPlan::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Pricing Plan: {$plan->name}",
        ]);

        return redirect()->route('admin.cms.pricing.index')->with('success', 'Pricing Plan created successfully.');
    }

    public function show(PricingPlan $pricing)
    {
        return view('admin.cms.pricing.show', compact('pricing'));
    }

    public function edit(PricingPlan $pricing)
    {
        $groups = PricingPlan::SERVICE_GROUPS;
        $tiers = PricingPlan::TIERS;
        $serviceMap = PricingPlan::allServiceMap();

        return view('admin.cms.pricing.edit', compact('pricing', 'groups', 'tiers', 'serviceMap'));
    }

    public function update(Request $request, PricingPlan $pricing)
    {
        $validated = $this->validatePlan($request, $pricing->id);
        $pricing->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Pricing Plan: {$pricing->name}",
        ]);

        return redirect()->route('admin.cms.pricing.index')->with('success', 'Pricing Plan updated successfully.');
    }

    public function duplicate(PricingPlan $pricing)
    {
        $copy = $pricing->replicate();
        $copy->name = $pricing->name . ' (Copy)';
        $copy->slug = Str::slug($copy->name) . '-' . substr(uniqid(), -4);
        $copy->status = 'draft';
        $copy->is_featured = false;
        $copy->sort_order = (PricingPlan::max('sort_order') ?? 0) + 1;
        $copy->save();

        return redirect()->route('admin.cms.pricing.edit', $copy)->with('success', 'Pricing Plan duplicated as draft.');
    }

    public function toggle(PricingPlan $pricing)
    {
        if ($pricing->status !== 'published' && $pricing->service_group !== 'general' && !$pricing->has_complete_currency) {
            return redirect()->route('admin.cms.pricing.index')
                ->with('error', "Cannot publish '{$pricing->name}' until both USD and INR prices are configured.");
        }

        $pricing->update(['status' => $pricing->status === 'published' ? 'draft' : 'published']);

        return redirect()->route('admin.cms.pricing.index')->with('success', 'Pricing Plan status updated.');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate(['orders' => 'required|array']);
        foreach ($data['orders'] as $id => $order) {
            PricingPlan::where('id', (int) $id)->update(['sort_order' => (int) $order]);
        }
        return redirect()->route('admin.cms.pricing.index')->with('success', 'Display order updated.');
    }

    public function destroy(PricingPlan $pricing)
    {
        $name = $pricing->name;
        $pricing->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Pricing Plan: {$name}",
        ]);

        return redirect()->route('admin.cms.pricing.index')->with('success', 'Pricing Plan deleted successfully.');
    }

    private function validatePlan(Request $request, ?int $ignoreId = null): array
    {
        $slugRule = $ignoreId
            ? 'required|string|max:255|unique:pricing_plans,slug,' . $ignoreId
            : 'nullable|string|max:255|unique:pricing_plans,slug';

        $serviceMap = PricingPlan::allServiceMap();
        $validGroups = array_merge(['universal', 'general'], array_keys(PricingPlan::SERVICE_GROUPS));

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => $slugRule,
            'service_group' => 'required|string|in:' . implode(',', $validGroups),
            'service_slug' => 'nullable|string|in:' . implode(',', array_keys($serviceMap)),
            'tier_level' => 'nullable|string|in:low,medium,high,custom',
            'description' => 'nullable|string',
            'price_usd' => 'nullable|string|max:100',
            'price_inr' => 'nullable|string|max:100',
            'billing_period' => 'required|string|max:50',
            'features_input' => 'nullable|string',
            'limitations_input' => 'nullable|string',
            'included_scope_input' => 'nullable|string',
            'excluded_scope_input' => 'nullable|string',
            'cta_text' => 'nullable|string|max:120',
            'cta_url' => 'nullable|string|max:500',
            'status' => 'required|in:published,draft',
            'sort_order' => 'nullable|integer|min:0',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
        ]);

        if (!empty($validated['service_slug']) && isset($serviceMap[$validated['service_slug']])) {
            $validated['service_group'] = $serviceMap[$validated['service_slug']]['group'];
            $validated['service_id'] = Service::where('slug', $validated['service_slug'])->value('id');
        } else {
            $validated['service_id'] = null;
        }
        $validated['category'] = $validated['service_group'];

        $usdRaw = trim((string) ($validated['price_usd'] ?? ''));
        $inrRaw = trim((string) ($validated['price_inr'] ?? ''));
        $isCustom = stripos($usdRaw, 'custom') !== false || stripos($usdRaw, 'request') !== false;
        if ($validated['status'] === 'published' && !in_array($validated['service_group'], ['general', 'universal'], true) && !$isCustom) {
            if ($usdRaw === '' || $inrRaw === '') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'price_inr' => 'Both USD and INR prices are required to publish a numerical service package. Save as Draft or enter "Custom Quote".',
                ]);
            }
        }

        $parseLines = static fn (?string $text) => collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $validated['features'] = $parseLines($validated['features_input'] ?? '');
        $validated['limitations'] = $parseLines($validated['limitations_input'] ?? '');
        $validated['included_scope'] = $parseLines($validated['included_scope_input'] ?? '');
        $validated['excluded_scope'] = $parseLines($validated['excluded_scope_input'] ?? '');
        unset(
            $validated['features_input'],
            $validated['limitations_input'],
            $validated['included_scope_input'],
            $validated['excluded_scope_input']
        );

        $validated['price_usd'] = $usdRaw !== '' ? $usdRaw : 'Price on Request';
        $validated['price_inr'] = $inrRaw !== '' ? $inrRaw : null;
        $validated['price'] = $validated['price_usd'];
        $validated['currency'] = 'USD';
        $validated['cta_text'] = ($validated['cta_text'] ?? null) ?: 'Request Custom Quote';
        $validated['cta_url'] = ($validated['cta_url'] ?? null) ?: '/pricing/request-custom-quote';
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }
}
