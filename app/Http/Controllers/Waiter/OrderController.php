<?php

namespace App\Http\Controllers\Waiter;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('items.product')
                    ->where('status', '!=', 'paid')
                    ->latest()
                    ->get();

        if ($request->ajax()) {
            return view('waiter.orders.table', compact('orders'))->render();
        }

        return view('waiter.orders.index', compact('orders'));
    }

    // Fitur 1: Tandai Lunas
    public function markPaid(Order $order)
    {
        // Update status jadi 'paid'
        $order->update(['status' => 'paid']);

        return redirect()->route('waiter.orders.index')
            ->with('success', "Pesanan Meja {$order->table_number} telah dibayar!");
    }
    
    public function history()
    {
        // Ambil hanya yang statusnya 'paid' (Lunas)
        // Urutkan dari yang terbaru
        $histories = Order::with('items.product')
                        ->where('status', 'paid')
                        ->latest()
                        ->paginate(10); // Paginasi: 10 data per halaman

        return view('waiter.orders.history', compact('histories'));
    }

    // Fitur 2: Halaman Print
    public function print(Order $order)
    {
        // Load view khusus struk
        return view('waiter.orders.print', compact('order'));
    }
}