<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_user()
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Aya Reyad',
            'email' => 'ayareyad44@gmail.com',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);

        $response->assertJson(fn($json) =>
            $json
                ->has('message')
                ->whereType('data.access_token', 'string'));
        $this->assertDatabaseHas('users', ['email' => 'ayareyad44@gmail.com']);
    }

    public function test_login_user()
    {
        $user = User::factory()->create(['password' => bcrypt('12345678')]);

        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => '12345678',
        ]);

        $response->assertJson(fn($json) =>
            $json
                ->has('message')
                ->whereType('data.access_token', 'string'));
    }

    public function test_create_order()
    {
        $user = User::factory()->create();
        $items = [
            ['product_name' => 'Laptop', 'quantity' => 2, 'price' => 1000],
            ['product_name' => 'Mouse', 'quantity' => 1, 'price' => 50],
        ];

        $response = $this->actingAs($user, 'api')->postJson('/api/v1/orders', [
            'items' => $items
        ]);

        $response
            ->assertStatus(201)
            ->assertJsonStructure(['message', 'data' => ['id', 'status', 'total_amount', 'items']]);

        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'total_amount' => 2050]);
    }

    public function test_process_payment()
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => 'confirmed',
            'total_amount' => 1500
        ]);

        $response = $this->actingAs($user, 'api')->postJson("/api/v1/orders/{$order->id}/payments", [
            'payment_method' => 'credit_card'
        ]);

        $response
            ->assertStatus(200)
            ->assertJsonStructure(['message', 'data' => ['id', 'order_id', 'status', 'payment_method', 'amount']]);

        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'successful']);
    }

    public function test_payment_only_for_confirmed_order()
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total_amount' => 1500
        ]);

        $response = $this->actingAs($user, 'api')->postJson("/api/v1/orders/{$order->id}/payments", [
            'payment_method' => 'credit_card'
        ]);

        $response
            ->assertStatus(400)
            ->assertJson(['message' => 'Payment failed']);
    }
}
