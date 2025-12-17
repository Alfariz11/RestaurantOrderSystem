<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Tambah Menu Baru</h2>
        @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul>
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
                <input type="text" name="name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500" required placeholder="Contoh: Nasi Goreng">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rupiah)</label>
                <input type="number" name="price" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500" required placeholder="Contoh: 15000">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                <select name="category" class="w-full border rounded px-3 py-2 bg-white">
                    <option value="food">Makanan</option>
                    <option value="drink">Minuman</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Foto Menu</label>
                <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
            </div>

            <div class="mb-6 flex items-center">
                <input 
                    type="checkbox" 
                    name="is_popular" 
                    id="is_popular" 
                    value="1" 
                    {{ old('is_popular') ? 'checked' : '' }} 
                    class="w-4 h-4 text-orange-600 rounded border-gray-300 focus:ring-orange-500"
                >
                <label for="is_popular" class="ml-2 block text-sm text-gray-900 font-bold">
                    Tandai sebagai Menu Populer 🔥
                </label>
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-orange-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-orange-700 transition">
                    Simpan Menu
                </button>
            </div>
            
        </form>
    </div>
</body>
</html>