<?php

namespace App\Http\Controllers\Waiter;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('waiter.products.index', compact('products'));
    }

    public function create()
    {
        return view('waiter.products.create');
    }

    public function edit(Product $product)
    {
        return view('waiter.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // Validasi (Image jadi nullable karena user mungkin tidak ganti foto)
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'category' => 'required|in:food,drink',
            'is_popular' => 'nullable|boolean',
            'is_available' => 'nullable|boolean', 
            'image' => 'nullable|image|max:2048',
        ]);

        // Cek apakah user upload gambar baru?
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            
            // Simpan gambar baru
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['is_popular'] = $request->has('is_popular');
        $data['is_available'] = $request->has('is_available');

        // Update database
        $product->update($data);

        return redirect()->route('waiter.products.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'category' => 'required|in:food,drink',
            'is_popular' => 'nullable|boolean',
            'image' => 'nullable|image|max:2048', // Max 2MB, harus gambar
        ]);

        // 2. Handle Upload Gambar
        if ($request->hasFile('image')) {
            // Simpan ke folder 'storage/app/public/products'
            // Fungsi store() otomatis mengembalikan path unik
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // 3. Konversi checkbox popular (karena checkbox html kirim 'on' atau null)
        $data['is_popular'] = $request->has('is_popular');
        
        // Default available
        $data['is_available'] = true;

        Product::create($data);

        return redirect()->route('waiter.products.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect()->route('waiter.products.index')->with('success', 'Menu dihapus.');
    }
}