<x-app-layout>
    <x-slot name="header">
        Tambah Menu Baru
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Detail Menu</h2>
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r" role="alert">
                <p class="font-bold">Be careful!</p>
                <ul class="list-disc pl-5 mt-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Menu</label>
                <input type="text" name="name" class="w-full px-3 py-2 text-sm leading-tight text-gray-700 border rounded shadow appearance-none focus:outline-none focus:shadow-outline focus:border-orange-500 transition-colors" required placeholder="Contoh: Nasi Goreng Spesial">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                <input type="number" name="price" class="w-full px-3 py-2 text-sm leading-tight text-gray-700 border rounded shadow appearance-none focus:outline-none focus:shadow-outline focus:border-orange-500 transition-colors" required placeholder="15000">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                <select name="category" class="w-full px-3 py-2 text-sm leading-tight text-gray-700 border rounded shadow appearance-none focus:outline-none focus:shadow-outline focus:border-orange-500 bg-white transition-colors">
                    <option value="food">Makanan</option>
                    <option value="drink">Minuman</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Foto Menu</label>
                <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 transition-colors">
            </div>

            <div class="mb-6 flex items-center bg-orange-50 p-3 rounded-lg border border-orange-100">
                <input 
                    type="checkbox" 
                    name="is_popular" 
                    id="is_popular" 
                    value="1" 
                    {{ old('is_popular') ? 'checked' : '' }} 
                    class="w-5 h-5 text-orange-600 rounded border-gray-300 focus:ring-orange-500"
                >
                <label for="is_popular" class="ml-3 block text-sm text-gray-900 font-bold">
                    Tandai sebagai Menu Populer 🔥
                </label>
            </div>

            <div class="flex justify-end items-center space-x-4">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-orange-600 text-white rounded-lg font-bold hover:bg-orange-700 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                    Simpan Menu
                </button>
            </div>
            
        </form>
    </div>
</x-app-layout>