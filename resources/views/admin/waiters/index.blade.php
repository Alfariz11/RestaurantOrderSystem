<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Waiter</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Daftar Waiter</h1>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-gray-600 mr-4 hover:underline">Kembali</a>
                <a href="{{ route('admin.waiters.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">+ Tambah Waiter</a>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($waiters as $waiter)
                    <tr class="border-b">
                        <td class="px-5 py-5 text-sm">{{ $waiter->name }}</td>
                        <td class="px-5 py-5 text-sm text-gray-500">{{ $waiter->email }}</td>
                        <td class="px-5 py-5 text-sm">
                            <form action="{{ route('admin.waiters.destroy', $waiter->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Hapus</button>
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