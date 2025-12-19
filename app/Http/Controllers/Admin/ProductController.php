<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // Validasi
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'category' => 'required|in:food,drink',
            'is_popular' => 'nullable|boolean',
            'is_available' => 'nullable|boolean',
            'image' => 'nullable|image|max:10240|mimes:jpeg,png,jpg,webp', // Strict MIME types
        ]);

        $data['is_popular'] = $request->has('is_popular');
        $data['is_available'] = $request->has('is_available');

        DB::transaction(function () use ($request, $product, $data) {
            // Handle Upload Gambar Baru
            if ($request->hasFile('image')) {
                // Simpan gambar baru dulu
                $newPath = $request->file('image')->store('products', 'public');
                $data['image'] = $newPath;

                // Jika berhasil simpan baru, hapus yang lama (jika ada)
                $oldImage = $product->image;
            }

            // Update database
            $product->update($data);

            // Hapus file lama hanya jika DB update sukses dan ada file baru
            if (isset($oldImage) && $oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'category' => 'required|in:food,drink',
            'is_popular' => 'nullable|boolean',
            'image' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,webp',
        ]);

        DB::transaction(function () use ($request, $data) {
            // 2. Handle Upload Gambar
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            // 3. Konversi checkbox
            $data['is_popular'] = $request->has('is_popular');
            $data['is_available'] = true;

            Product::create($data);
        });

        return redirect()->route('admin.products.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            $imagePath = $product->image;
            $name = $product->name; // Capture name for log

            $product->delete();

            // Hapus file hanya jika DB delete sukses
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            Log::info('Product deleted by admin: ' . $name . ' (ID: ' . $product->id . ') by User ID: ' . auth()->id());
        });

        return redirect()->route('admin.products.index')->with('success', 'Menu dihapus.');
    }
}