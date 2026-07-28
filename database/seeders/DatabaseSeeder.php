<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shoe;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Staff & Customer User
        User::firstOrCreate(
            ['email' => 'admin@inventorysepatu.local'],
            [
                'name' => 'Admin Staff (Section Internal)',
                'oauth_provider' => 'google',
                'oauth_id' => 'admin-google-001',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Pelanggan Demo (Section Customer)',
                'oauth_provider' => 'google',
                'oauth_id' => 'customer-google-002',
                'email_verified_at' => now(),
            ]
        );

        // Shoes Inventory
        $shoe1 = Shoe::firstOrCreate(
            ['sku' => 'NK-AIR-01'],
            [
                'name' => 'Nike Air Jordan 1 Retro High',
                'brand' => 'Nike',
                'size' => 42,
                'color' => 'Red/Black',
                'category' => 'Sneakers',
                'stock' => 25,
                'minimum_stock' => 5,
                'purchase_price' => 1800000,
                'selling_price' => 2500000,
                'location' => 'Rak A-1',
                'status' => 'active',
            ]
        );

        $shoe2 = Shoe::firstOrCreate(
            ['sku' => 'AD-UB-02'],
            [
                'name' => 'Adidas Ultraboost Light',
                'brand' => 'Adidas',
                'size' => 41,
                'color' => 'Cloud White',
                'category' => 'Running',
                'stock' => 18,
                'minimum_stock' => 4,
                'purchase_price' => 1900000,
                'selling_price' => 2800000,
                'location' => 'Rak B-3',
                'status' => 'active',
            ]
        );

        $shoe3 = Shoe::firstOrCreate(
            ['sku' => 'NB-550-03'],
            [
                'name' => 'New Balance 550 White Green',
                'brand' => 'New Balance',
                'size' => 43,
                'color' => 'White/Green',
                'category' => 'Casual',
                'stock' => 3, // Low stock for testing
                'minimum_stock' => 5,
                'purchase_price' => 1200000,
                'selling_price' => 1750000,
                'location' => 'Rak C-2',
                'status' => 'active',
            ]
        );

        // Customers
        $customer1 = Customer::firstOrCreate(
            ['email' => 'yazid@example.com'],
            [
                'name' => 'Ahmad Yazid',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 45, Jakarta Selatan',
                'external_id' => 'CUST-001',
                'minio_object_url' => 'http://localhost:9000/customer-store/customers/receipt_sample.pdf',
                'document_name' => 'KTP_Yazid.pdf',
            ]
        );

        $customer2 = Customer::firstOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi Santoso',
                'phone' => '089876543210',
                'address' => 'Jl. Pemuda No. 12, Bandung',
                'external_id' => 'CUST-002',
            ]
        );

        // Orders & Payments
        $order1 = Order::firstOrCreate(
            ['id' => 101],
            [
                'customer_id' => $customer1->id,
                'shoe_id' => $shoe1->id,
                'quantity' => 1,
                'unit_price' => $shoe1->selling_price,
                'total_price' => $shoe1->selling_price,
                'status' => 'shipped',
                'tracking_code' => 'KRA0000000101',
                'payment_method' => 'virtual_account',
                'shipping_address' => $customer1->address,
            ]
        );

        Payment::firstOrCreate(
            ['order_id' => $order1->id],
            [
                'bank' => 'BCA',
                'virtual_account' => '800000000101',
                'amount' => $order1->total_price,
                'status' => 'paid',
                'expires_at' => now()->addDay(),
            ]
        );

        $order2 = Order::firstOrCreate(
            ['id' => 102],
            [
                'customer_id' => $customer2->id,
                'shoe_id' => $shoe2->id,
                'quantity' => 2,
                'unit_price' => $shoe2->selling_price,
                'total_price' => $shoe2->selling_price * 2,
                'status' => 'pending',
                'payment_method' => 'virtual_account',
                'shipping_address' => $customer2->address,
            ]
        );

        Payment::firstOrCreate(
            ['order_id' => $order2->id],
            [
                'bank' => 'MANDIRI',
                'virtual_account' => '8801200000102',
                'amount' => $order2->total_price,
                'status' => 'pending',
                'expires_at' => now()->addDay(),
            ]
        );
    }
}
