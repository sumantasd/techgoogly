<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 space-y-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Package Name *</label>
                <input type="text" name="name" value="{{ old('name', $pricing->name ?? '') }}" required
                       placeholder="e.g. Starter, Professional, Enterprise"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $pricing->slug ?? '') }}" placeholder="auto-generated"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Service Group *</label>
                <select name="service_group" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-900">
                    <option value="universal" @selected(old('service_group', $pricing->service_group ?? $prefillGroup ?? '') === 'universal')>Main Universal Pricing</option>
                    <option value="general" @selected(old('service_group', $pricing->service_group ?? $prefillGroup ?? 'development') === 'general')>General (Enterprise Pods)</option>
                    @foreach($groups as $gKey => $g)
                        <option value="{{ $gKey }}" @selected(old('service_group', $pricing->service_group ?? $prefillGroup ?? '') === $gKey)>{{ $g['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Individual Service</label>
                <select name="service_slug" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-900">
                    <option value="">-- General / None --</option>
                    @foreach($groups as $gKey => $g)
                        <optgroup label="{{ $g['label'] }}">
                            @foreach($g['services'] as $sSlug => $sName)
                                <option value="{{ $sSlug }}" @selected(old('service_slug', $pricing->service_slug ?? $prefillSlug ?? '') === $sSlug)>{{ $sName }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tier Level</label>
                <select name="tier_level" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-900">
                    <option value="">-- General Pod --</option>
                    @foreach($tiers as $tKey => $tLabel)
                        <option value="{{ $tKey }}" @selected(old('tier_level', $pricing->tier_level ?? $prefillTier ?? '') === $tKey)>{{ $tLabel }}</option>
                    @endforeach
                    <option value="custom" @selected(old('tier_level', $pricing->tier_level ?? $prefillTier ?? '') === 'custom')>Custom Quote</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Price (USD)</label>
                <input type="text" name="price_usd" value="{{ old('price_usd', $pricing->price_usd ?? $pricing->price ?? '') }}" placeholder="e.g. $499, Custom Quote, or Price on Request"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-900">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Price (INR)</label>
                <input type="text" name="price_inr" value="{{ old('price_inr', $pricing->price_inr ?? '') }}" placeholder="e.g. ₹44,900, Custom Quote, or Price on Request"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-900">
            </div>
        </div>

        <p class="text-[11px] text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3.5 py-2">
            Enter <strong>USD Price</strong> and <strong>INR Price</strong> independently. Numerical packages require both USD &amp; INR before publishing. Never auto-convert currencies.
        </p>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Short Description</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">{{ old('description', $pricing->description ?? '') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Features (one per line)</label>
                <textarea name="features_input" rows="5" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">{{ old('features_input', isset($pricing->features) && is_array($pricing->features) ? implode("\n", $pricing->features) : '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Limitations (one per line)</label>
                <textarea name="limitations_input" rows="5" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">{{ old('limitations_input', isset($pricing->limitations) && is_array($pricing->limitations) ? implode("\n", $pricing->limitations) : '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Included Scope (one per line)</label>
                <textarea name="included_scope_input" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">{{ old('included_scope_input', isset($pricing->included_scope) && is_array($pricing->included_scope) ? implode("\n", $pricing->included_scope) : '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Excluded Scope (one per line)</label>
                <textarea name="excluded_scope_input" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">{{ old('excluded_scope_input', isset($pricing->excluded_scope) && is_array($pricing->excluded_scope) ? implode("\n", $pricing->excluded_scope) : '') }}</textarea>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 space-y-3">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">SEO Metadata</h3>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">SEO Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $pricing->seo_title ?? '') }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">SEO Description</label>
                <textarea name="seo_description" rows="2" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">{{ old('seo_description', $pricing->seo_description ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs h-fit">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Billing Period *</label>
            <select name="billing_period" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
                @foreach(['monthly' => 'Monthly', 'yearly' => 'Yearly', 'project' => 'One-Time / Project', 'custom' => 'Custom'] as $bp => $lbl)
                    <option value="{{ $bp }}" @selected(old('billing_period', $pricing->billing_period ?? 'project') === $bp)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status *</label>
            <select name="status" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
                <option value="draft" @selected(old('status', $pricing->status ?? 'draft') === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $pricing->status ?? 'draft') === 'published')>Published</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Display Order</label>
            <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $pricing->sort_order ?? 0) }}"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">CTA Button Text</label>
            <input type="text" name="cta_text" value="{{ old('cta_text', $pricing->cta_text ?? 'Request Custom Quote') }}"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">CTA URL</label>
            <input type="text" name="cta_url" value="{{ old('cta_url', $pricing->cta_url ?? '/pricing/request-custom-quote') }}"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 font-mono">
        </div>

        <label class="flex items-center gap-2.5 pt-2 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $pricing->is_featured ?? (($prefillTier ?? '') === 'medium'))) class="rounded border-slate-300 text-violet-600">
            <span class="text-xs font-bold text-slate-800">Mark as Recommended Tier</span>
        </label>

        <div class="pt-3 border-t border-slate-100">
            <button type="submit" class="w-full py-2.5 px-5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold shadow-sm transition">
                Save Pricing Package
            </button>
        </div>
    </div>
</div>
