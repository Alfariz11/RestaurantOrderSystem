<x-app-layout>
    <x-slot name="header">
        Edit Menu (Waiter)
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit: {{ $product->name }}</h2>

        <form action="{{ route('waiter.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                    class="w-full px-3 py-2 text-sm leading-tight text-gray-700 border rounded shadow appearance-none focus:outline-none focus:shadow-outline focus:border-teal-500 transition-colors"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}"
                    class="w-full px-3 py-2 text-sm leading-tight text-gray-700 border rounded shadow appearance-none focus:outline-none focus:shadow-outline focus:border-teal-500 transition-colors"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                <select name="category"
                    class="w-full px-3 py-2 text-sm leading-tight text-gray-700 border rounded shadow appearance-none focus:outline-none focus:shadow-outline focus:border-teal-500 bg-white transition-colors">
                    <option value="food" {{ $product->category == 'food' ? 'selected' : '' }}>Makanan</option>
                    <option value="drink" {{ $product->category == 'drink' ? 'selected' : '' }}>Minuman</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Foto Saat Ini</label>
                <div class="flex items-start space-x-4 mb-4">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            class="w-32 h-32 object-cover rounded-lg shadow-sm border border-gray-200">
                    @else
                        <div
                            class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 border border-gray-200">
                            <span class="text-xs">No Image</span>
                        </div>
                    @endif
                </div>

                <label class="block text-gray-700 text-sm font-bold mb-2">Upload Foto Baru</label>
                <input type="file" name="image"
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition-colors">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah foto.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="flex items-center p-4 border border-gray-200 rounded-lg bg-gray-50">
                    <input type="checkbox" name="is_available" id="is_available" value="1" {{ $product->is_available ? 'checked' : '' }} class="w-5 h-5 text-green-600 rounded border-gray-300 focus:ring-green-500">
                    <label for="is_available" class="ml-3 block text-sm font-medium text-gray-900">
                        Stok Tersedia
                    </label>
                </div>

                <div class="flex items-center p-4 border border-teal-200 rounded-lg bg-teal-50">
                    <input type="checkbox" name="is_popular" id="is_popular" value="1" {{ $product->is_popular ? 'checked' : '' }} class="w-5 h-5 text-teal-600 rounded border-gray-300 focus:ring-teal-500">
                    <label for="is_popular" class="ml-3 block text-sm font-medium text-gray-900">
                        Menu Populer 🔥
                    </label>
                </div>
            </div>

            <div class="flex justify-end items-center space-x-4">
                <a href="{{ route('waiter.products.index') }}"
                    class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors font-medium">Batal</a>
                <button type="submit"
                    class="px-6 py-2 bg-teal-600 text-white rounded-lg font-bold hover:bg-teal-700 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>