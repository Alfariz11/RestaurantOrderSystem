<x-app-layout>
    <x-slot name="header">
        Riwayat Transaksi
    </x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-700">Order History</h2>
            <p class="text-sm text-gray-500">Daftar semua pesanan yang telah diselesaikan.</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.orders.index') }}"
                class="flex items-center px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-orange-600 border border-transparent rounded-lg active:bg-orange-600 hover:bg-orange-700 focus:outline-none focus:shadow-outline-orange">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>Live Monitor</span>
            </a>
        </div>
    </div>

    <div class="w-full overflow-hidden rounded-lg shadow-xs border border-gray-200 bg-white">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">Tanggal Transaksi</th>
                        <th class="px-4 py-3">Pelanggan / Meja</th>
                        <th class="px-4 py-3">Detail Menu</th>
                        <th class="px-4 py-3">Total Harga</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($histories as $order)
                        <tr class="text-gray-700 hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm">
                                <div class="font-semibold">{{ $order->updated_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $order->updated_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <div
                                        class="relative hidden w-8 h-8 mr-3 rounded-full md:block bg-green-100 flex items-center justify-center text-green-600 font-bold">
                                        {{ $order->table_number }}
                                    </div>
                                    <div>
                                        <p class="font-semibold">{{ $order->customer_name }}</p>
                                        <p class="text-xs text-gray-500">Order #{{ $order->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <ul class="list-disc pl-4 text-xs text-gray-600">
                                    @foreach($order->items as $item)
                                        <li><span class="font-medium">{{ $item->product->name }}</span> ({{ $item->quantity }}x)
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="px-4 py-3 text-sm font-bold text-green-600">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank"
                                    class="flex items-center px-3 py-1 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 bg-gray-100 border border-transparent rounded-md active:bg-gray-200 hover:bg-gray-200 focus:outline-none focus:shadow-outline-gray">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    Cetak Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                Belum ada riwayat transaksi lunas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div
            class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50 sm:grid-cols-9">
            <span class="flex items-center col-span-3">
                {{ $histories->links() }}
            </span>
        </div>
    </div>
</x-app-layout>