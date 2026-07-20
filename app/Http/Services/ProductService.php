<?php

namespace App\Http\Services;

use App\Models\Product;

class ProductService
{
    public function all()
    {
        return Product::all();
    }

    public function find(string $id)
    {
        return Product::findOrFail($id);
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update(string $id, array $data)
    {
        $product = Product::findOrFail($id);
        $product->update($data);
        return $product;
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return $product;
    }
}
