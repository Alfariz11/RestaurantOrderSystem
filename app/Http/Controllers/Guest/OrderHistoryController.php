<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function index()
    {
        // Ambil daftar ID dari session
        $orderIds = session()->get('guest_order_ids', []);
        


        // Ambil daftar order berdasarkan ID
        $histories = Order::with('items.product')
                        ->whereIn('id', $orderIds)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('guest.history.index', compact('histories'));
    }
}
