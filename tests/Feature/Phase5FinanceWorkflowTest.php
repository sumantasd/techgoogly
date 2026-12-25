<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\EmailLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Receipt;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\EmailSystemSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class Phase5FinanceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);
    }

    private function makeUser(string $roleSlug, string $email): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' User',
            'email' => $email,
            'role' => $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_connected_quotation_approval_invoice_payment_receipt_workflow(): void
    {
        config([
            'zoho_cpaas.enabled' => true,
            'zoho_cpaas.api_url' => 'https://cpaas.zoho.in/v1.1/email',
            'zoho_cpaas.api_token' => 'test-token',
            'zoho_cpaas.from_email' => 'notifications@techgoogly.com',
            'queue.default' => 'sync',
        ]);

        Http::fake([
            'https://cpaas.zoho.in/v1.1/email' => Http::response([
                'data' => [['code' => 'EM_104', 'message' => 'Email request received']],
                'request_id' => 'req-fin-001',
            ], 201),
        ]);

        $admin = $this->makeUser('admin', 'admin-p5@techgoogly.com');
        $custUser = $this->makeUser('customer', 'client-p5@techgoogly.com');

        $customer = Customer::create([
            'customer_code' => 'CUST-5001',
            'user_id' => $custUser->id,
            'company_name' => 'Apex Retail Pvt Ltd',
            'contact_name' => 'Vikram Shah',
            'email' => 'client-p5@techgoogly.com',
            'gstin' => '19AABCA1234D1Z5',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        // 1. Create Quotation with 10% discount + 9% CGST + 9% SGST
        // Subtotal = 10000, Discount = 1000, Taxable = 9000, CGST = 810, SGST = 810, Grand Total = 10620
        $this->actingAs($admin)->post('/admin/quotations', [
            'customer_id' => $customer->id,
            'title' => 'E-Commerce Platform Build',
            'currency' => 'INR',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'tax_type' => 'cgst_sgst',
            'cgst_rate' => 9,
            'sgst_rate' => 9,
            'items' => [
                ['item_name' => 'Web App Development', 'quantity' => 1, 'unit_price' => 10000],
            ],
        ])->assertRedirect();

        $quotation = Quotation::firstOrFail();
        $this->assertEquals(10000.00, (float) $quotation->subtotal);
        $this->assertEquals(1000.00, (float) $quotation->discount_amount);
        $this->assertEquals(1620.00, (float) $quotation->tax_amount);
        $this->assertEquals(10620.00, (float) $quotation->grand_total);

        // 2. Send quotation via Zoho CPaaS + download PDF
        $this->actingAs($admin)->post("/admin/quotations/{$quotation->id}/send")->assertSessionHas('success');
        $quotation->refresh();
        $this->assertSame('sent', $quotation->status);
        $this->assertNotNull($quotation->sent_at);

        $this->actingAs($admin)->get("/admin/quotations/{$quotation->id}/pdf")->assertOk();

        // 3. Customer views and accepts quotation
        $this->actingAs($custUser)->get("/client/quotations/{$quotation->id}")->assertOk();
        $this->actingAs($custUser)->post("/client/quotations/{$quotation->id}/respond", [
            'decision' => 'accepted',
        ])->assertSessionHas('success');

        $quotation->refresh();
        $this->assertSame('accepted', $quotation->status);

        // Accepted quotation cannot be edited
        $this->actingAs($admin)->get("/admin/quotations/{$quotation->id}/edit")->assertForbidden();

        // 4. Convert accepted quotation to Invoice + prevent duplicate conversion
        $this->actingAs($admin)->post("/admin/quotations/{$quotation->id}/convert")->assertRedirect();
        $invoice = Invoice::firstOrFail();
        $this->assertEquals(10620.00, (float) $invoice->grand_total);
        $this->assertEquals(10620.00, (float) $invoice->balance_due);
        $this->assertSame('issued', $invoice->status);

        $quotation->refresh();
        $this->assertSame('converted', $quotation->status);

        // Duplicate conversion blocked
        $this->actingAs($admin)->post("/admin/quotations/{$quotation->id}/convert")->assertForbidden();
        $this->assertSame(1, Invoice::count());

        // 5. Partial payment (pending -> verified) updates invoice balance & issues receipt
        $this->actingAs($admin)->post("/admin/finance/invoices/{$invoice->id}/payments", [
            'amount' => 5000,
            'payment_method' => 'upi',
            'transaction_reference' => 'UTR-111',
            'idempotency_key' => 'pay-key-1',
            'payment_date' => now()->toDateString(),
            'verify_now' => false,
        ])->assertSessionHas('success');

        $payment1 = Payment::firstOrFail();
        $this->assertSame('pending', $payment1->status);
        $invoice->refresh();
        $this->assertEquals(0.00, (float) $invoice->paid_amount);

        // Verify payment 1 -> invoice partially_paid, balance 5620, receipt 1 created
        $this->actingAs($admin)->post("/admin/finance/payments/{$payment1->id}/verify")->assertSessionHas('success');
        $invoice->refresh();
        $this->assertSame('partially_paid', $invoice->status);
        $this->assertEquals(5000.00, (float) $invoice->paid_amount);
        $this->assertEquals(5620.00, (float) $invoice->balance_due);
        $this->assertSame(1, Receipt::count());

        // 6. Full remaining payment verified immediately
        $this->actingAs($admin)->post("/admin/finance/invoices/{$invoice->id}/payments", [
            'amount' => 5620,
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'NEFT-222',
            'idempotency_key' => 'pay-key-2',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ])->assertSessionHas('success');

        $invoice->refresh();
        $this->assertSame('paid', $invoice->status);
        $this->assertEquals(10620.00, (float) $invoice->paid_amount);
        $this->assertEquals(0.00, (float) $invoice->balance_due);
        $this->assertSame(2, Receipt::count());

        // 7. Email receipt & Finance Dashboard
        $receipt = Receipt::firstOrFail();
        $this->actingAs($admin)->post("/admin/finance/receipts/{$receipt->id}/send")->assertSessionHas('success');
        $this->actingAs($admin)->get("/admin/finance/receipts/{$receipt->id}/pdf")->assertOk();
        $this->actingAs($admin)->get('/admin/finance/dashboard')
            ->assertOk()
            ->assertSee('Total Invoiced')
            ->assertSee('10,620.00');
    }

    public function test_customer_ownership_isolation_and_unauthorized_staff_idor_blocked(): void
    {
        $admin = $this->makeUser('admin', 'admin2-p5@techgoogly.com');
        $dev = $this->makeUser('developer', 'dev-p5@techgoogly.com');
        $custUserA = $this->makeUser('customer', 'custA-p5@techgoogly.com');
        $custUserB = $this->makeUser('customer', 'custB-p5@techgoogly.com');

        $custA = Customer::create([
            'customer_code' => 'CUST-5010',
            'user_id' => $custUserA->id,
            'company_name' => 'Alpha Co',
            'contact_name' => 'Alpha',
            'email' => 'custA-p5@techgoogly.com',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);
        Customer::create([
            'customer_code' => 'CUST-5011',
            'user_id' => $custUserB->id,
            'company_name' => 'Beta Co',
            'contact_name' => 'Beta',
            'email' => 'custB-p5@techgoogly.com',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        $quotationA = Quotation::create([
            'quotation_number' => 'QTN-2026-9901',
            'customer_id' => $custA->id,
            'created_by' => $admin->id,
            'title' => 'Alpha Proposal',
            'subtotal' => 5000,
            'grand_total' => 5000,
            'status' => 'sent',
        ]);

        // Customer B CANNOT view, download PDF, or accept Customer A's quotation
        $this->actingAs($custUserB)->get("/client/quotations/{$quotationA->id}")->assertForbidden();
        $this->actingAs($custUserB)->get("/client/quotations/{$quotationA->id}/pdf")->assertForbidden();
        $this->actingAs($custUserB)->post("/client/quotations/{$quotationA->id}/respond", ['decision' => 'accepted'])->assertForbidden();

        // Developer (no finance permissions) CANNOT access finance module
        $this->actingAs($dev)->get('/admin/quotations')->assertForbidden();
        $this->actingAs($dev)->get('/admin/finance/dashboard')->assertForbidden();
        $this->actingAs($dev)->get('/admin/finance/invoices')->assertForbidden();
    }
}
