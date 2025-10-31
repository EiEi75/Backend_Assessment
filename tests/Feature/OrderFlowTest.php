<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_order(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = Product::factory()->create(['stock' => 5, 'price' => 10.00]);
        Sanctum::actingAs($user, ['*']);

        $payload = ['items' => [['product_id' => $product->id, 'quantity' => 2]]];

        $response = $this->postJson(route('orders.store'), $payload)
            ->assertSuccessful();

        $res = $response->json();
        $this->assertEqualsWithDelta(20.00, (float) data_get($res, 'data.total_amount'), 0.001);
    }
}
