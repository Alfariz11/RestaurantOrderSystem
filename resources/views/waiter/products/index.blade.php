<!DOCTYPE html>
<html lang="id">

<head>
    <title>Kelola Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Daftar Menu Makanan & Minuman</h1>
            <div>
                <a href="{{ route('waiter.dashboard') }}" class="text-gray-600 mr-4 hover:underline">Kembali</a>
                <a href="{{ route('waiter.products.create') }}"
                    class="bg-orange-600 text-white px-4 py-2 rounded shadow hover:bg-orange-700">+ Tambah Menu</a>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Gambar</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kategori</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Harga</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-5 py-3">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 object-cover rounded">
                                @else
                                    <span class="text-gray-400 text-xs">No Image</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 font-bold text-gray-700">
                                {{ $product->name }}
                                @if($product->is_popular)
                                    <span
                                        class="bg-yellow-100 text-yellow-800 text-xs px-2 py-0.5 rounded-full ml-2">Populer</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <span
                                    class="{{ $product->category == 'food' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }} px-2 py-1 rounded text-xs font-bold uppercase">
                                    {{ $product->category }}
                                </span>
                            </td>
                            <td class="px-5 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-sm">
                                {{ $product->is_available ? '✅ Tersedia' : '❌ Habis' }}
                            </td>
                            <td class="px-5 py-3 text-sm">
                                <form action="{{ route('waiter.products.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus menu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Hapus</button>
                                </form>
                            </td>
                            <td class="px-5 py-3 text-sm flex gap-2">
                                <a href="{{ route('waiter.products.edit', $product->id) }}"
                                    class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded font-bold text-xs hover:bg-yellow-200">
                                    Edit
                                </a>

                                <form action="{{ route('waiter.products.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus menu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-100 text-red-700 px-3 py-1 rounded font-bold text-xs hover:bg-red-200">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>