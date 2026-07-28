<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\NotificationMessage;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shoe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmWhatsAppTest extends TestCase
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

    public function test_payment_completion_creates_whatsapp_notification_and_shows_in_crm(): void
    {
        $customerUser = $this->createUser('customer');
        $this->actingAs($customerUser);

        $customer = Customer::create([
            'name' => 'Yazid Customer',
            'email' => 'yazid@example.com',
            'phone' => '081234567890',
        ]);

        $shoe = Shoe::create([
            'sku' => 'WA-SHOE-01',
            'name' => 'Sepatu Pro Run WA',
            'size' => '42',
            'stock' => 10,
            'selling_price' => 750000,
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'shoe_id' => $shoe->id,
            'quantity' => 1,
            'unit_price' => 750000,
            'total_price' => 750000,
            'status' => 'pending',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'bank' => 'BCA',
            'virtual_account' => '800012345678',
            'amount' => 750000,
            'status' => 'pending',
        ]);

        // Customer simulates payment completion
        $response = $this->post('/payments/check', [
            'virtual_account' => '800012345678',
        ]);

        $response->assertSessionHasNoErrors();

        // Database assertions: payment paid, order shipped, notification created with channel=whatsapp
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'paid']);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'shipped']);

        $this->assertDatabaseHas('notification_messages', [
            'channel' => 'whatsapp',
            'recipient' => '081234567890',
            'status' => 'sent',
        ]);

        // Switch to Admin user and view CRM
        $admin = $this->createUser('admin');
        $this->actingAs($admin);

        $crmResponse = $this->get('/crm');
        $crmResponse->assertStatus(200);
        $crmResponse->assertSee('Lanjut CRM &amp; Integration WhatsApp Admin', false);
        $crmResponse->assertSee('Direct Chat WA Admin');
        $crmResponse->assertSee('Riwayat Chat &amp; Notifikasi WhatsApp Admin', false);
        $crmResponse->assertSee('081234567890');
    }

    public function test_admin_can_manually_trigger_whatsapp_confirmation_from_crm(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin);

        $customer = Customer::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '089876543210',
        ]);

        $shoe = Shoe::create([
            'sku' => 'WA-SHOE-02',
            'name' => 'Sepatu Casual WA',
            'size' => '38',
            'stock' => 5,
            'selling_price' => 450000,
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'shoe_id' => $shoe->id,
            'quantity' => 1,
            'unit_price' => 450000,
            'total_price' => 450000,
            'status' => 'shipped',
            'tracking_code' => 'KRA00000099',
        ]);

        $response = $this->post("/crm/orders/{$order->id}/send-wa");

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('notification_messages', [
            'channel' => 'whatsapp',
            'recipient' => '089876543210',
            'subject' => "Konfirmasi Pembayaran Order #{$order->id}",
        ]);
    }
}
