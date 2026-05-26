<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'shipping_address' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', 'string', 'max:50'],
        ]);

        $items = collect($data['items'])->map(function (array $item) {
            return [
                'product_id' => (int) $item['product_id'],
                'quantity' => (int) $item['quantity'],
            ];
        });

        $products = Product::whereIn('id', $items->pluck('product_id')->unique()->all())
            ->get()
            ->keyBy('id');

        foreach ($items as $item) {
            $product = $products->get($item['product_id']);
            if (! $product) {
                abort(422, 'Uno de los productos no existe.');
            }

            if ($product->stock < $item['quantity']) {
                abort(422, "Sin stock suficiente para {$product->name}.");
            }
        }

        $order = DB::transaction(function () use ($items, $products, $data, $request) {
            $order = Order::create([
                'customer_id' => $request->user()->id,
                'status' => 'pending',
                'total' => 0,
                'payment_method' => $data['payment_method'] ?? 'web',
                'shipping_address' => $data['shipping_address'] ?? null,
            ]);

            $total = 0;

            foreach ($items as $item) {
                /** @var Product $product */
                $product = Product::whereKey($item['product_id'])->lockForUpdate()->firstOrFail();
                $product->decrement('stock', $item['quantity']);

                $lineTotal = (float) $product->price * $item['quantity'];
                $total += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                ]);
            }

            $order->update(['total' => $total]);

            return $order->fresh(['customer', 'items.product']);
        });

        return response()->json([
            'message' => 'Pedido registrado correctamente.',
            'order_id' => $order->id,
            'buyer' => $order->customer?->name,
            'total' => (float) $order->total,
        ]);
    }
}
