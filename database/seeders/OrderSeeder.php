<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();

        if ($customers->isEmpty()) {
            $customers = User::factory()->count(2)->create([
                'role' => 'customer',
            ]);
        }

        foreach ($customers as $customer) {
            for ($i = 0; $i < 2; $i++) {
                Order::create([
                    'user_id' => $customer->id,
                    'status' => 'pending',
                    'total_amount' => 0,
                ]);
            }
        }
    }
}
