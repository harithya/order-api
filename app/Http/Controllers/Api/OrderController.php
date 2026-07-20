<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Http\Services\OrderService;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index()
    {
        $orders = $this->orderService->all();
        return response()->json($orders);
    }

    public function show(string $id)
    {
        $order = $this->orderService->find($id);
        return response()->json($order);
    }

    public function store(OrderRequest $request)
    {
        $order = $this->orderService->create($request->validated());
        return response()->json($order, 201);
    }
}
