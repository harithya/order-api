<?php

namespace App\Http\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function all()
    {
        return Order::with('items.product')->get();
    }

    public function find(string $id)
    {
        return Order::with('items.product')->findOrFail($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $totalAmount = 0;
            $orderItems = [];

            foreach ($data['items'] as $item) {
                $product = Product::where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->stock < $item['quantity']) {
                    throw new InsufficientStockException(
                        $product->name,
                        $product->stock,
                        $item['quantity'],
                    );
                }

                $price = $product->price;
                $total = $price * $item['quantity'];
                $totalAmount += $total;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'total' => $total,
                ];
            }

            $order = Order::create([
                'reference' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'status' => 'pending',
                'total_amount' => $totalAmount,
            ]);

            $order->items()->createMany($orderItems);

            foreach ($data['items'] as $item) {
                Product::where('id', $item['product_id'])
                    ->decrement('stock', $item['quantity']);
            }

            return $order->load('items.product');
        });
    }
}
