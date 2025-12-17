<?php

namespace App\Actions\Order;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SubmitOrderAction
{
    public function execute(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            
            // 1. Buat Order (Header)
            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'table_number'  => $data['table_number'],
                'status'        => 'pending',
                'total_price'   => 0,
            ]);

            $totalPrice = 0;

            // 2. Loop Items (Detail)
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['id']);
                
                $qty = $item['qty'];
                $price = $product->price;
                $subtotal = $price * $qty;

                // Simpan ke tabel order_items
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity'   => $qty,
                    'price'      => $price,
                    'note'       => $item['note'] ?? null,
                ]);

                $totalPrice += $subtotal;
            }

            // 3. Update Total Harga Akhir
            $order->update(['total_price' => $totalPrice]);

            return $order;
        });
    }
}