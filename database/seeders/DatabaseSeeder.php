<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Sample staff account (matches the user "coco" from the original dump).
        // Password: password
        $coco = User::create([
            'username' => 'coco',
            'full_name' => 'Coco Nga',
            'password' => 'password',
            'avatar' => null,
            'created_at' => '2026-09-29 17:23:50',
        ]);

        // Sample product (matches the original dump).
        $pabango = Product::create([
            'name' => 'Pabango',
            'price' => 100.00,
            'stock_quantity' => 7,
            'image' => null,
            'created_at' => '2026-09-29 17:25:04',
        ]);

        // Sample customer.
        $customer = Customer::create([
            'full_name' => 'Juan Dela Cruz',
            'email' => 'juan@example.com',
            'phone' => '09171234567',
            'created_at' => '2026-09-29 17:24:00',
        ]);

        // Sample sale (matches the original dump, originally a walk-in sale).
        Sale::create([
            'product_id' => $pabango->id,
            'customer_id' => null,
            'sold_by' => $coco->id,
            'quantity' => 3,
            'total_price' => 300.00,
            'created_at' => '2026-09-29 17:26:10',
        ]);

        // One more sale with a customer, to show both cases in the history.
        Sale::create([
            'product_id' => $pabango->id,
            'customer_id' => $customer->id,
            'sold_by' => $coco->id,
            'quantity' => 1,
            'total_price' => 100.00,
            'created_at' => '2026-09-29 18:00:00',
        ]);
    }
}
