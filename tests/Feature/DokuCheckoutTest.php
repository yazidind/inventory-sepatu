<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Shoe;
use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DokuCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_doku_signature_generation(): void
    {
        $service = new PaymentGatewayService();

        $clientId = 'MCH-0001-10791114622547';
        $requestId = 'fdb69f47-96da-499d-acec-7cdc318ab2fe';
        $requestTimestamp = '2020-08-11T08:45:42Z';
        $targetPath = '/checkout/v1/payment';
        $jsonBody = json_encode([
            'order' => ['amount' => 20000, 'invoice_number' => 'INV-20210231-0001'],
            'payment' => ['payment_due_date' => 60]
        ]);
        $secretKey = 'SK-12345';

        $signature = $service->generateDokuSignature(
            $clientId,
            $requestId,
            $requestTimestamp,
            $targetPath,
            $jsonBody,
            $secretKey
        );

        $this->assertStringStartsWith('HMACSHA256=', $signature);
        $this->assertGreaterThan(20, strlen($signature));
    }

    public function test_create_checkout_session_with_doku_api(): void
    {
        config([
            'services.doku.client_id' => 'MCH-TEST-123',
            'services.doku.secret_key' => 'SK-SECRET-TEST',
            'services.doku.endpoint' => 'https://api-sandbox.doku.com',
        ]);

        Http::fake([
            'https://api-sandbox.doku.com/checkout/v1/payment' => Http::response([
                'message' => ['SUCCESS'],
                'response' => [
                    'order' => [
                        'invoice_number' => 'INV-1',
                        'session_id' => 'sess-123',
                    ],
                    'payment' => [
                        'token_id' => 'TOKEN-DOKU-80000001',
                        'url' => 'https://sandbox.doku.com/checkout-link-v2/sess-123',
                    ],
                ],
            ], 200),
        ]);

        $customer = Customer::create(['name' => 'Yazid', 'email' => 'yazid@example.com']);
        $shoe = Shoe::create(['sku' => 'S-01', 'name' => 'Sneakers', 'size' => '42', 'stock' => 5, 'selling_price' => 150000]);
        $order = Order::create([
            'customer_id' => $customer->id,
            'shoe_id' => $shoe->id,
            'quantity' => 1,
            'unit_price' => 150000,
            'total_price' => 150000,
            'status' => 'pending',
        ]);

        $service = new PaymentGatewayService();
        $payment = $service->createVirtualAccountForOrder($order, 'BCA');

        $this->assertEquals('https://sandbox.doku.com/checkout-link-v2/sess-123', $payment->payment_url);
        $this->assertEquals('TOKEN-DOKU-80000001', $payment->virtual_account);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api-sandbox.doku.com/checkout/v1/payment' &&
                $request->hasHeader('Client-Id', 'MCH-TEST-123') &&
                $request->hasHeader('Signature') &&
                str_contains($request->header('Signature')[0], 'HMACSHA256=');
        });
    }
}
