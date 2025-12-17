<!DOCTYPE html>
<html lang="id">
<head>
    <title>Riwayat Penjualan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    
    <div class="max-w-7xl mx-auto">
        
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">📜 Riwayat Transaksi (Lunas)</h1>
            <div class="space-x-2">
                <a href="{{ route('waiter.orders.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    📡 Ke Monitor Live
                </a>
                <a href="{{ route('waiter.dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    Dashboard
                </a>
            </div>
        </div>

        <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-200">
            <table class="min-w-full leading-normal">
                <thead class="bg-gray-700 text-white">
                    <tr>
                        <th class="px-5 py-3 text-left">Waktu Bayar</th>
                        <th class="px-5 py-3 text-left">Pelanggan</th>
                        <th class="px-5 py-3 text-left">Rincian Menu</th>
                        <th class="px-5 py-3 text-left">Total Omset</th>
                        <th class="px-5 py-3 text-left">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($histories as $order)
                    <tr class="hover:bg-gray-50">
                        
                        <td class="px-5 py-4 text-sm">
                            <div class="font-bold text-gray-700">{{ $order->updated_at->format('d M Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $order->updated_at->format('H:i') }} WIB</div>
                        </td>

                        <td class="px-5 py-4 text-sm">
                            <div class="font-bold">{{ $order->customer_name }}</div>
                            <div class="text-xs text-gray-500">Meja {{ $order->table_number }}</div>
                        </td>

                        <td class="px-5 py-4 text-sm text-gray-600">
                            <ul class="list-disc pl-4">
                                @foreach($order->items as $item)
                                    <li>{{ $item->product->name }} ({{ $item->quantity }}x)</li>
                                @endforeach
                            </ul>
                        </td>

                        <td class="px-5 py-4 text-sm font-bold text-green-700">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>

                        <td class="px-5 py-4 text-sm">
                            <a href="{{ route('waiter.orders.print', $order->id) }}" target="_blank" 
                               class="text-blue-600 hover:text-blue-900 font-bold underline">
                                Cetak Ulang
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                            Belum ada data penjualan lunas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-5 py-3 bg-gray-50 border-t flex flex-col xs:flex-row items-center xs:justify-between">
                {{ $histories->links() }} 
            </div>
        </div>
    </div>

</body>
</html>