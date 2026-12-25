<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    use HasFactory;

    public const SERVICE_GROUPS = [
        'development' => [
            'label' => 'Development',
            'description' => 'Websites, mobile apps, custom software, SaaS platforms, and scalable backend APIs.',
            'services' => [
                'website-development' => 'Website Development',
                'mobile-app-development' => 'Mobile App Development',
                'custom-software-engineering' => 'Custom Software Engineering',
                'saas-platform-development' => 'SaaS Platform Development',
                'api-backend-development' => 'API & Backend Development',
            ],
        ],
        'ai-automation' => [
            'label' => 'AI & Automation',
            'description' => 'Custom AI models, autonomous agents, RAG knowledge systems, chatbots, and workflow automation.',
            'services' => [
                'ai-development' => 'AI Development',
                'autonomous-ai-agents' => 'Autonomous AI Agents',
                'rag-knowledge-systems' => 'RAG & Knowledge Systems',
                'ai-chatbots' => 'AI Chatbots',
                'workflow-automation' => 'Workflow Automation',
            ],
        ],
        'business-systems' => [
            'label' => 'Business Systems',
            'description' => 'CRM, ERP, business management, finance/accounting, and inventory & POS systems.',
            'services' => [
                'crm-development' => 'CRM Development',
                'erp-development' => 'ERP Development',
                'business-management-software' => 'Business Management Software',
                'finance-accounting-systems' => 'Finance & Accounting Systems',
                'inventory-pos-systems' => 'Inventory & POS Systems',
            ],
        ],
        'design-growth' => [
            'label' => 'Design & Growth',
            'description' => 'UI/UX design, product design, digital marketing, technical SEO, and brand growth strategy.',
            'services' => [
                'ui-ux-design' => 'UI/UX Design',
                'product-design' => 'Product Design',
                'digital-marketing' => 'Digital Marketing',
                'technical-seo' => 'Technical SEO',
                'brand-growth-strategy' => 'Brand & Growth Strategy',
            ],
        ],
    ];

    public const TIERS = [
        'low' => 'Low (Starter / Essential)',
        'medium' => 'Medium (Professional / Growth)',
        'high' => 'High (Enterprise / Scale)',
    ];

    public const CATEGORIES = [
        'universal' => 'Main Universal Pricing',
        'general' => 'General (Enterprise Pods)',
        'development' => 'Development',
        'ai-automation' => 'AI & Automation',
        'business-systems' => 'Business Systems',
        'design-growth' => 'Design & Growth',
    ];

    protected $fillable = [
        'name', 'slug', 'category', 'service_group', 'service_slug', 'service_id', 'tier_level',
        'description', 'price', 'price_usd', 'price_inr', 'billing_period', 'currency',
        'features', 'limitations', 'included_scope', 'excluded_scope', 'cta_text', 'cta_url',
        'status', 'is_featured', 'sort_order', 'seo_title', 'seo_description',
    ];

    protected $casts = [
        'features' => 'array',
        'limitations' => 'array',
        'included_scope' => 'array',
        'excluded_scope' => 'array',
        'is_featured' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public static function allServiceMap(): array
    {
        $map = [];
        foreach (self::SERVICE_GROUPS as $groupKey => $group) {
            foreach ($group['services'] as $slug => $label) {
                $map[$slug] = ['group' => $groupKey, 'group_label' => $group['label'], 'label' => $label];
            }
        }
        return $map;
    }

    public function getCategoryLabelAttribute(): string
    {
        if ($this->service_slug) {
            $map = self::allServiceMap();
            if (isset($map[$this->service_slug])) {
                return $map[$this->service_slug]['label'];
            }
        }
        return self::CATEGORIES[$this->service_group ?? $this->category ?? 'general'] ?? 'General';
    }

    public function getTierLabelAttribute(): string
    {
        return match ($this->tier_level) {
            'low' => 'LOW • STARTER',
            'medium' => 'MEDIUM • PROFESSIONAL',
            'high' => 'HIGH • ENTERPRISE',
            default => strtoupper($this->category_label),
        };
    }

    public function getIsCustomQuoteAttribute(): bool
    {
        $usd = trim((string) ($this->price_usd ?? $this->price ?? ''));
        return stripos($usd, 'custom') !== false;
    }

    public function getHasCompleteCurrencyAttribute(): bool
    {
        if ($this->is_custom_quote) {
            return true;
        }
        return !empty($this->price_usd) && !empty($this->price_inr);
    }

    public function getFormattedUsdAttribute(): string
    {
        $raw = trim((string) ($this->price_usd ?? $this->price ?? ''));
        if ($raw === '' || stripos($raw, 'price on request') !== false) {
            return 'Price on Request';
        }
        if (strcasecmp($raw, 'custom') === 0) {
            return 'Custom';
        }
        if (stripos($raw, 'custom') !== false) {
            return 'Custom Quote';
        }
        $num = preg_replace('/[^0-9.]/', '', $raw);
        if ($num !== '' && is_numeric($num)) {
            return '$' . number_format((float) $num, 0) . ' USD';
        }
        return str_starts_with($raw, '$') ? ($raw . ' USD') : $raw;
    }

    public function getFormattedInrAttribute(): string
    {
        $raw = trim((string) ($this->price_inr ?? ''));
        if ($this->is_custom_quote) {
            return 'Custom';
        }
        if ($raw === '' || stripos($raw, 'price on request') !== false) {
            return 'Price on Request';
        }
        if (stripos($raw, 'custom') !== false) {
            return 'Custom';
        }
        // Preserve explicit Indian comma formatting (e.g. ₹2,00,000 or 2,00,000)
        if (preg_match('/^₹?\s*[\d,]+$/', $raw)) {
            $clean = ltrim($raw, "₹ \t");
            return '₹' . $clean . ' INR';
        }
        $num = preg_replace('/[^0-9.]/', '', $raw);
        if ($num !== '' && is_numeric($num)) {
            return '₹' . number_format((float) $num, 0) . ' INR';
        }
        return str_starts_with($raw, '₹') ? ($raw . ' INR') : $raw;
    }
}
