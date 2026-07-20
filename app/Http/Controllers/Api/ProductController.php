<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $products = $this->productService->all();
        return response()->json($products);
    }

    public function show(string $id)
    {
        $product = $this->productService->find($id);
        return response()->json($product);
    }

    public function store(Request $request)
    {
        $product = $this->productService->create($request->all());
        return response()->json($product, 201);
    }

    public function update(Request $request, string $id)
    {
        $product = $this->productService->update($id, $request->all());
        return response()->json($product);
    }

    public function destroy(string $id)
    {
        $this->productService->destroy($id);
        return response()->json(null, 204);
    }
}
