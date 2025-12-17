<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Actions\Order\SubmitOrderAction; 
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, SubmitOrderAction $submitOrderAction)
    {
        // Submit Order
        $order = $submitOrderAction->execute($request->validated());

        // Save Order ID ke Session
        session()->push('guest_order_ids', $order->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Pesanan berhasil dibuat!',
            'order_id' => $order->id,
        ], 200);
    }
}
