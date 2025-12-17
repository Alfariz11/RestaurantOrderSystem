<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class MenuController extends Controller
{
    public function index()
    {
        // Mengambil data produk yang populer dan tersedia
        $popularProducts = Product::popular()->where('is_available', true)->get();

        // Mengambil data produk yang tersedia
        $products = Product::where('is_available', true)->get()->groupBy('category');

        return view('guest.menu.index', [
            'popularProducts' => $popularProducts,
            'foods' => $products->get('food', []),
            'drinks' => $products->get('drink', []),
        ]);
    }
}
