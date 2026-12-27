<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\Role;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QuotationFormAndPdfTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function adminUser(): User
    {
        $role = Role::where('slug', 'admin')->firstOrFail();
        $user = User::create([
            'name' => 'Quotation Admin',
            'email' => 'qtn-admin@techgoogly.test',
            'role' => $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    private function makeCustomer(string $code = 'CUST-9001'): Customer
    {
        return Customer::create([
            'customer_code' => $code,
            'company_name' => 'Bengal Digital Pvt Ltd',
            'contact_name' => 'Arjun Sen',
            'email' => 'arjun@bengaldigital.test',
            'phone' => '+91 9830011223',
            'billing_address' => '42 Park Street',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'country' => 'India',
            'gstin' => '19AABCB1234D1Z5',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);
    }

    public function test_quotation_create_edit_discounts_gst_and_pdf_download_preview(): void
    {
        $admin = $this->adminUser();
        $customer = $this->makeCustomer();
        $project = Project::create([
            'project_code' => 'PRJ-2026-01',
            'customer_id' => $customer->id,
            'title' => 'Enterprise CRM Rollout',
            'status' => 'active',
        ]);

        // Create page renders with new form sections & live calculator
        $this->actingAs($admin)->get(route('admin.quotations.create'))
            ->assertOk()
            ->assertSee('1. Quotation Information')
            ->assertSee('2. Line Items')
            ->assertSee('Live Calculation Summary')
            ->assertSee('Internal Admin Notes');

        // 1. Single item + zero discount + No GST
        $this->actingAs($admin)->post(route('admin.quotations.store'), [
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'title' => 'Discovery & Architecture Audit',
            'currency' => 'INR',
            'discount_type' => 'none',
            'discount_value' => 0,
            'tax_type' => 'none',
            'terms_conditions' => '50% advance, 50% on delivery.',
            'customer_notes' => 'Includes architecture blueprint.',
            'internal_notes' => 'SECRET_MARGIN_NOTE_DO_NOT_LEAK',
            'items' => [
                ['item_name' => 'Architecture Audit', 'description' => 'Full stack review', 'quantity' => 1, 'unit_price' => 15000],
            ],
        ])->assertRedirect();

        $q1 = Quotation::latest('id')->firstOrFail();
        $this->assertEquals(15000.00, (float) $q1->subtotal);
        $this->assertEquals(0.00, (float) $q1->discount_amount);
        $this->assertEquals(0.00, (float) $q1->tax_amount);
        $this->assertEquals(15000.00, (float) $q1->grand_total);

        // Verify PDF HTML contains customer, project, amount in words, and hides internal_notes
        $renderedHtml = view('finance.pdf.quotation', ['quotation' => $q1->load(['customer', 'project', 'items'])])->render();
        $this->assertStringContainsString('Bengal Digital Pvt Ltd', $renderedHtml);
        $this->assertStringContainsString('PRJ-2026-01', $renderedHtml);
        $this->assertStringContainsString('Indian Rupees Fifteen Thousand Only', $renderedHtml);
        $this->assertStringNotContainsString('SECRET_MARGIN_NOTE_DO_NOT_LEAK', $renderedHtml);

        // Download & Inline Preview PDF endpoints
        $downloadRes = $this->actingAs($admin)->get(route('admin.quotations.pdf', $q1))->assertOk();
        $this->assertStringContainsString('attachment', (string) $downloadRes->headers->get('content-disposition'));

        $previewRes = $this->actingAs($admin)->get(route('admin.quotations.pdf', ['quotation' => $q1, 'preview' => 1]))->assertOk();
        $this->assertStringContainsString('inline', (string) $previewRes->headers->get('content-disposition'));

        // 2. Edit existing quotation: multiple items + fixed discount + IGST
        $this->actingAs($admin)->put(route('admin.quotations.update', $q1), [
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'title' => 'Discovery & Implementation Phase 1',
            'currency' => 'INR',
            'discount_type' => 'fixed',
            'discount_value' => 2000,
            'tax_type' => 'igst',
            'igst_rate' => 18,
            'items' => [
                ['item_name' => 'Backend API', 'description' => 'REST endpoints', 'quantity' => 2, 'unit_price' => 5000],
                ['item_name' => 'Frontend UI', 'description' => 'Admin portal', 'quantity' => 1, 'unit_price' => 12000],
            ],
        ])->assertRedirect();

        $q1->refresh();
        // Subtotal = 22000, Discount = 2000, Taxable = 20000, IGST 18% = 3600, Grand Total = 23600
        $this->assertEquals(22000.00, (float) $q1->subtotal);
        $this->assertEquals(2000.00, (float) $q1->discount_amount);
        $this->assertEquals(3600.00, (float) $q1->igst_amount);
        $this->assertEquals(23600.00, (float) $q1->grand_total);

        // 3. Percentage discount + CGST + SGST + long descriptions + multi-page PDF
        $manyItems = [];
        for ($i = 1; $i <= 28; $i++) {
            $manyItems[] = [
                'item_name' => "Enterprise Module #{$i}",
                'description' => str_repeat("Detailed deliverable specification for module {$i} with integration milestones. ", 3),
                'quantity' => 1,
                'unit_price' => 1000,
            ];
        }

        $this->actingAs($admin)->post(route('admin.quotations.store'), [
            'customer_id' => $customer->id,
            'title' => 'Multi-Page Enterprise Suite',
            'currency' => 'USD',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'tax_type' => 'cgst_sgst',
            'cgst_rate' => 9,
            'sgst_rate' => 9,
            'items' => $manyItems,
        ])->assertRedirect();

        $q2 = Quotation::latest('id')->firstOrFail();
        // Subtotal = 28000, 10% discount = 2800, Taxable = 25200, CGST 9% = 2268, SGST 9% = 2268, Grand = 29736
        $this->assertEquals(28000.00, (float) $q2->subtotal);
        $this->assertEquals(2800.00, (float) $q2->discount_amount);
        $this->assertEquals(2268.00, (float) $q2->cgst_amount);
        $this->assertEquals(2268.00, (float) $q2->sgst_amount);
        $this->assertEquals(29736.00, (float) $q2->grand_total);

        // Ensure multi-page PDF renders cleanly and previous quotation q1 remains intact
        $this->actingAs($admin)->get(route('admin.quotations.pdf', $q2))->assertOk();
        $this->assertEquals(23600.00, (float) $q1->fresh()->grand_total);
    }

    public function test_amount_in_words_supports_inr_and_usd(): void
    {
        $calc = app(FinancialCalculationService::class);
        $this->assertSame('Indian Rupees Fifteen Thousand Only', $calc->amountInWords(15000, 'INR'));
        $this->assertSame('Indian Rupees One Lakh Twenty Five Thousand Five Hundred and Fifty Paise Only', $calc->amountInWords(125500.50, 'INR'));
        $this->assertSame('US Dollars Twenty Nine Thousand Seven Hundred Thirty Six Only', $calc->amountInWords(29736, 'USD'));
    }
}
