<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shoe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SystemArchitectureTest extends TestCase
{
    use RefreshDatabase;

    protected function createUser(string $role = 'admin'): User
    {
        return User::create([
            'name' => 'Test User',
            'email' => 'testuser' . uniqid() . '@example.com',
            'oauth_provider' => 'google',
            'oauth_id' => 'test-' . uniqid(),
            'role' => $role,
        ]);
    }

    public function test_auth_login_page_renders_with_section_entrances(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Google OAuth');
        $response->assertSee('Section Internal');
        $response->assertSee('Section Customer');
    }

    public function test_demo_login_redirects_to_section_internal(): void
    {
        $response = $this->post('/auth/demo-login', ['section' => 'internal']);
        $response->assertRedirect('/pencatatan');
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isAdmin());
    }

    public function test_demo_login_redirects_to_section_customer(): void
    {
        $response = $this->post('/auth/demo-login', ['section' => 'customer']);
        $response->assertRedirect('/ecommerce');
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isCustomer());
    }

    public function test_customer_cannot_access_staff_inventory_page(): void
    {
        $customerUser = $this->createUser('customer');
        $this->actingAs($customerUser);

        $response = $this->get('/pencatatan');
        $response->assertRedirect('/ecommerce');
        $response->assertSessionHasErrors(['access']);
    }

    public function test_staff_cannot_access_customer_ecommerce_page(): void
    {
        $staffUser = $this->createUser('admin');
        $this->actingAs($staffUser);

        $response = $this->get('/ecommerce');
        $response->assertRedirect('/pencatatan');
        $response->assertSessionHasErrors(['access']);
    }

    public function test_ecommerce_order_creates_payment_va_and_deducts_inventory_stock(): void
    {
        $user = $this->createUser('customer');
        $this->actingAs($user);

        $shoe = Shoe::create([
            'sku' => 'TEST-001',
            'name' => 'Sepatu Running Test',
            'size' => '42',
            'stock' => 10,
            'selling_price' => 500000,
        ]);

        $response = $this->post('/ecommerce', [
            'customer_name' => 'Yazid Test',
            'customer_email' => 'yazidtest@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Test No. 123',
            'shoe_id' => $shoe->id,
            'quantity' => 2,
            'shipping_courier' => 'JNE_REG',
            'bank' => 'BCA',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', [
            'shoe_id' => $shoe->id,
            'quantity' => 2,
            'total_price' => 1030000,
        ]);

        // Check stock deducted in Halaman Inventori
        $this->assertDatabaseHas('shoes', [
            'id' => $shoe->id,
            'stock' => 8,
        ]);

        // Check Virtual Account created by Payment Gateway
        $this->assertDatabaseHas('payments', [
            'bank' => 'BCA',
            'amount' => 1030000,
            'status' => 'pending',
        ]);
    }

    public function test_cek_va_bank_verifies_payment_and_auto_dispatches_to_kiriminaja_and_crm(): void
    {
        $user = $this->createUser('customer');
        $this->actingAs($user);

        $customer = Customer::create(['name' => 'Budi Test', 'email' => 'budi@test.com']);
        $shoe = Shoe::create(['sku' => 'TEST-002', 'name' => 'Sepatu Sneaker', 'size' => '40', 'stock' => 5, 'selling_price' => 250000]);
        $order = Order::create([
            'customer_id' => $customer->id,
            'shoe_id' => $shoe->id,
            'quantity' => 1,
            'unit_price' => 250000,
            'total_price' => 250000,
            'status' => 'pending',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'bank' => 'MANDIRI',
            'virtual_account' => '8801200000999',
            'amount' => 250000,
            'status' => 'pending',
        ]);

        // Execute Cek VA Bank as customer
        $response = $this->post('/payments/check', [
            'virtual_account' => '8801200000999',
        ]);

        $response->assertSessionHasNoErrors();

        // Payment & Order status should be paid & shipped
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'paid',
        ]);

        $order->refresh();
        $this->assertNotNull($order->tracking_code);
        $this->assertEquals('shipped', $order->status);

        // Switch to Admin user to check Lanjut CRM view
        $admin = $this->createUser('admin');
        $this->actingAs($admin);

        $crmResponse = $this->get('/crm');
        $crmResponse->assertStatus(200);
        $crmResponse->assertSee($order->tracking_code);
    }

    public function test_minio_cloud_object_store_customer_upload(): void
    {
        Storage::fake('public');

        $user = $this->createUser('admin');
        $this->actingAs($user);

        $customer = Customer::create(['name' => 'MinIO Test', 'email' => 'minio@test.com']);

        $file = UploadedFile::fake()->create('ktp_customer.pdf', 500, 'application/pdf');

        $response = $this->post("/customers/{$customer->id}/minio", [
            'document' => $file,
        ]);

        $response->assertSessionHasNoErrors();
        $customer->refresh();

        $this->assertNotNull($customer->minio_object_url);
        $this->assertEquals('ktp_customer.pdf', $customer->document_name);
    }

    public function test_doku_webhook_callback_processes_payment(): void
    {
        $customer = Customer::create(['name' => 'Webhook User', 'email' => 'webhook@test.com']);
        $shoe = Shoe::create(['sku' => 'HOOK-01', 'name' => 'Webhook Shoe', 'size' => '42', 'stock' => 5, 'selling_price' => 100000]);
        $order = Order::create([
            'customer_id' => $customer->id,
            'shoe_id' => $shoe->id,
            'quantity' => 1,
            'unit_price' => 100000,
            'total_price' => 100000,
            'status' => 'pending',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'bank' => 'BCA',
            'virtual_account' => '8000000987654',
            'amount' => 100000,
            'status' => 'pending',
        ]);

        $response = $this->postJson('/api/doku/callback', [
            'virtual_account_info' => [
                'virtual_account_number' => '8000000987654',
            ],
            'transaction' => [
                'status' => 'SUCCESS',
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'SUCCESS']);
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'paid']);
    }

    public function test_admin_can_export_laporan_csv(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin);

        $response = $this->get('/laporan/export');
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=utf-8');
    }
}
