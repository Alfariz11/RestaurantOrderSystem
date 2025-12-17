@forelse($orders as $order)
<tr class="hover:bg-gray-50 transition border-b">
    
    <td class="px-5 py-4 text-sm whitespace-nowrap">
        <div class="font-bold text-gray-700">{{ $order->created_at->format('H:i') }}</div>
        <div class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</div>
    </td>

    <td class="px-5 py-4 text-sm">
        <div class="flex items-center">
            <div class="flex-shrink-0 w-10 h-10 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-lg">
                {{ $order->table_number }}
            </div>
            <div class="ml-3">
                <p class="text-gray-900 whitespace-no-wrap font-bold">{{ $order->customer_name }}</p>
                <p class="text-gray-500 text-xs">ID: #{{ $order->id }}</p>
            </div>
        </div>
    </td>

    <td class="px-5 py-4 text-sm">
        <ul class="space-y-1">
            @foreach($order->items as $item)
            <li class="text-gray-700">
                <span class="font-bold text-xs bg-gray-200 px-1 rounded">{{ $item->quantity }}x</span> 
                {{ $item->product->name }}
                @if($item->note)
                    <span class="text-xs text-red-500 italic">({{ $item->note }})</span>
                @endif
            </li>
            @endforeach
        </ul>
    </td>

    <td class="px-5 py-4 text-sm">
        <div class="font-bold text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
        <div class="mt-1">
            @if($order->status == 'pending')
                <span class="bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full text-xs font-bold">⏳ Pending</span>
            @else
                <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full text-xs font-bold">🍳 Served</span>
            @endif
        </div>
    </td>

    <td class="px-5 py-4 text-sm space-y-2">
        
        <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank" 
           class="block w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded text-xs font-bold">
            🖨️ Print
        </a>

        <form action="{{ route('admin.orders.markPaid', $order->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pembayaran meja {{ $order->table_number }}?');">
            @csrf
            @method('PATCH') <button type="submit" class="w-full bg-green-100 text-green-700 hover:bg-green-600 hover:text-white px-3 py-1 rounded text-xs font-bold transition">
                💰 Lunas
            </button>
        </form>

        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1 rounded text-xs font-bold transition">
                🚫 Batal
            </button>
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="px-5 py-10 text-center text-gray-400">
        Tidak ada pesanan aktif saat ini.
    </td>
</tr>
@endforelse