<?php

use App\Models\Product;

it('can list all products', function () {
    $products = Product::factory()->count(3)->create();

    $response = $this->getJson('/api/products');

    $response->assertStatus(200)
        ->assertJsonCount(3)
        ->assertJsonStructure([
            '*' => ['id', 'name', 'description', 'price', 'stock', 'created_at', 'updated_at'],
        ]);
});

it('can show single product', function () {
    $product = Product::factory()->create();

    $response = $this->getJson("/api/products/{$product->id}");

    $response->assertStatus(200)
        ->assertJson([
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => $product->stock,
        ]);
});

it('returns 404 when product not found', function () {
    $response = $this->getJson('/api/products/999');

    $response->assertStatus(404);
});

it('can create a new product', function () {
    $data = [
        'name' => 'Test Product',
        'description' => 'This is a test product description',
        'price' => 25000,
        'stock' => 10,
    ];

    $response = $this->postJson('/api/products', $data);

    $response->assertStatus(201)
        ->assertJsonFragment($data);

    $this->assertDatabaseHas('products', $data);
});

it('can update an existing product', function () {
    $product = Product::factory()->create();

    $data = [
        'name' => 'Updated Product',
        'description' => 'Updated description',
        'price' => 50000,
        'stock' => 20,
    ];

    $response = $this->putJson("/api/products/{$product->id}", $data);

    $response->assertStatus(200)
        ->assertJsonFragment($data);

    $this->assertDatabaseHas('products', $data);
});

it('can delete a product', function () {
    $product = Product::factory()->create();

    $response = $this->deleteJson("/api/products/{$product->id}");

    $response->assertStatus(204);

    $this->assertDatabaseMissing('products', ['id' => $product->id]);
});

it('requires validation when creating a product', function () {
    $response = $this->postJson('/api/products', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'description', 'price', 'stock']);
});

it('requires validation when updating a product', function () {
    $product = Product::factory()->create();

    $response = $this->putJson("/api/products/{$product->id}", []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'description', 'price', 'stock']);
});

it('returns empty list when no products exist', function () {
    $response = $this->getJson('/api/products');

    $response->assertStatus(200)
        ->assertJson([]);
});
