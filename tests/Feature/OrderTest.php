<?php

use App\Models\Product;

it('can create an order with items', function () {
    $product = Product::factory()->create(['stock' => 10, 'price' => 50000]);

    $response = $this->postJson('/api/orders', [
        'customer_name' => 'John Doe',
        'customer_email' => 'john@example.com',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 2],
        ],
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'id',
            'reference',
            'customer_name',
            'customer_email',
            'status',
            'total_amount',
            'items',
        ])
        ->assertJson([
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'status' => 'pending',
        ]);

    $this->assertDatabaseHas('orders', [
        'customer_name' => 'John Doe',
        'total_amount' => 100000,
    ]);

    $this->assertDatabaseHas('order_items', [
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => 50000,
        'total' => 100000,
    ]);
});

it('requires at least one order item', function () {
    $response = $this->postJson('/api/orders', [
        'customer_name' => 'John Doe',
        'customer_email' => 'john@example.com',
        'items' => [],
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['items']);
});

it('requires items field', function () {
    $response = $this->postJson('/api/orders', [
        'customer_name' => 'John Doe',
        'customer_email' => 'john@example.com',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['items']);
});

it('requires valid product id in items', function () {
    $response = $this->postJson('/api/orders', [
        'customer_name' => 'John Doe',
        'customer_email' => 'john@example.com',
        'items' => [
            ['product_id' => 999, 'quantity' => 1],
        ],
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['items.0.product_id']);
});

it('requires customer name and email', function () {
    $response = $this->postJson('/api/orders', [
        'items' => [['product_id' => 1, 'quantity' => 1]],
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['customer_name', 'customer_email']);
});

it('prevents ordering more than available stock', function () {
    $product = Product::factory()->create(['stock' => 3, 'price' => 100]);

    $response = $this->postJson('/api/orders', [
        'customer_name' => 'John Doe',
        'customer_email' => 'john@example.com',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 5],
        ],
    ]);

    $response->assertStatus(422)
        ->assertJson(['message' => "Insufficient stock for product '{$product->name}'. Available: 3, requested: 5"]);

    $this->assertDatabaseCount('orders', 0);
});

it('prevents ordering when stock is zero', function () {
    $product = Product::factory()->create(['stock' => 0, 'price' => 100]);

    $response = $this->postJson('/api/orders', [
        'customer_name' => 'John Doe',
        'customer_email' => 'john@example.com',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 1],
        ],
    ]);

    $response->assertStatus(422);
    $this->assertDatabaseCount('orders', 0);
});

it('decreases stock after successful order', function () {
    $product = Product::factory()->create(['stock' => 10, 'price' => 100]);

    $this->postJson('/api/orders', [
        'customer_name' => 'John Doe',
        'customer_email' => 'john@example.com',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 3],
        ],
    ]);

    $product->refresh();
    expect($product->stock)->toBe(7);
});

it('can list all orders', function () {
    $product = Product::factory()->create(['stock' => 20, 'price' => 100]);

    $this->postJson('/api/orders', [
        'customer_name' => 'John',
        'customer_email' => 'john@test.com',
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
    ]);

    $this->postJson('/api/orders', [
        'customer_name' => 'Jane',
        'customer_email' => 'jane@test.com',
        'items' => [['product_id' => $product->id, 'quantity' => 2]],
    ]);

    $response = $this->getJson('/api/orders');

    $response->assertStatus(200)
        ->assertJsonCount(2);
});

it('can find a single order', function () {
    $product = Product::factory()->create(['stock' => 10, 'price' => 100]);

    $createResponse = $this->postJson('/api/orders', [
        'customer_name' => 'John',
        'customer_email' => 'john@test.com',
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
    ]);

    $orderId = $createResponse->json('id');

    $response = $this->getJson("/api/orders/{$orderId}");

    $response->assertStatus(200)
        ->assertJson(['id' => $orderId]);
});

it('returns 404 for non-existent order', function () {
    $response = $this->getJson('/api/orders/999');

    $response->assertStatus(404);
});

it('return order with items in response', function () {
    $product = Product::factory()->create(['stock' => 10, 'price' => 25000]);

    $response = $this->postJson('/api/orders', [
        'customer_name' => 'John',
        'customer_email' => 'john@test.com',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 1],
        ],
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'items' => [
                '*' => ['id', 'product_id', 'quantity', 'price', 'total'],
            ],
        ]);
});
