<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Menu: {{ $product->name }}</h2>
        
        <form action="{{ route('waiter.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Harga</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                <select name="category" class="w-full border rounded px-3 py-2 bg-white">
                    <option value="food" {{ $product->category == 'food' ? 'selected' : '' }}>Makanan</option>
                    <option value="drink" {{ $product->category == 'drink' ? 'selected' : '' }}>Minuman</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Foto Saat Ini</label>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-32 h-32 object-cover rounded border mb-2">
                @else
                    <p class="text-gray-500 text-sm">Belum ada foto.</p>
                @endif
                
                <label class="block text-xs text-gray-500 mb-1">Upload foto baru (kosongkan jika tidak ingin mengubah)</label>
                <input type="file" name="image" class="w-full text-sm text-gray-500">
            </div>

            <div class="space-y-2 mb-6">
                <div class="flex items-center">
                    <input type="checkbox" name="is_available" id="is_available" value="1" {{ $product->is_available ? 'checked' : '' }} class="w-4 h-4 text-green-600 rounded">
                    <label for="is_available" class="ml-2 block text-sm text-gray-900 font-bold">
                        Stok Tersedia (Tampilkan di Menu)
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_popular" id="is_popular" value="1" {{ $product->is_popular ? 'checked' : '' }} class="w-4 h-4 text-orange-600 rounded">
                    <label for="is_popular" class="ml-2 block text-sm text-gray-900 font-bold">
                        Menu Populer 🔥
                    </label>
                </div>
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('waiter.products.index') }}" class="text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</body>
</html>