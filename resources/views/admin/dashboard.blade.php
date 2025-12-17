<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <nav class="bg-gray-800 p-4 shadow-lg">
        <div class="max-w-7xl mx-auto flex justify-between items-center text-white">
            <h1 class="font-bold text-xl">Admin Panel</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm bg-red-600 hover:bg-red-700 px-3 py-1 rounded">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

        <a href="{{ route('admin.waiters.index') }}"
            class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">👥 Kelola Waiter</h5>
            <p class="font-normal text-gray-700">Tambah, Edit, atau Hapus akun staff waiter.</p>
        </a>

        <a href="{{ route('admin.products.index') }}"
            class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">🍔 Kelola Menu</h5>
            <p class="font-normal text-gray-700">Update harga, stok, dan foto makanan.</p>
        </a>

        <a href="{{ route('admin.orders.index') }}"
            class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">📊 Monitor Order</h5>
            <p class="font-normal text-gray-700">Lihat pesanan masuk secara Realtime.</p>
        </a>

    </div>

</body>

</html>