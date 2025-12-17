<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Restoran Clean Code</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen pb-20 text-gray-800">

    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-md mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('menu.index') }}" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-orange-100 hover:text-orange-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
                <h1 class="text-xl font-bold text-gray-800">Riwayat Pesanan</h1>
            </div>
        </div>
    </header>

    <main class="max-w-md mx-auto px-4 py-6 space-y-6">
        
        @if($histories->isEmpty())
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-4xl">
                    🧾
                </div>
                <h3 class="text-lg font-bold text-gray-700">Belum Ada Pesanan</h3>
                <p class="text-gray-500 text-sm mt-1 mb-6">Kamu belum memesan apapun hari ini.</p>
                <a href="{{ route('menu.index') }}" class="bg-orange-600 text-white px-6 py-2 rounded-full font-bold shadow-lg hover:bg-orange-700 transition transform hover:-translate-y-1">
                    Pesan Sekarang
                </a>
            </div>
        @else
            @foreach($histories as $order)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transform transition hover:shadow-md">
                <div class="bg-gray-50 px-4 py-3 border-b flex justify-between items-center">
                    <div>
                        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Order #{{ $order->id }}</span>
                        <div class="text-sm font-bold text-gray-700 mt-0.5">{{ $order->created_at->format('d M Y') }} <span class="text-gray-400 font-normal">• {{ $order->created_at->format('H:i') }}</span></div>
                    </div>
                    @php
                        $statusClass = match($order->status) {
                            'pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                            'served' => 'bg-blue-100 text-blue-700 border-blue-200',
                            'paid' => 'bg-green-100 text-green-700 border-green-200',
                            default => 'bg-gray-100 text-gray-700 border-gray-200'
                        };
                    @endphp
                    <span class="{{ $statusClass }} border px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="p-4 space-y-3">
                    @foreach($order->items as $item)
                    <div class="flex justify-between items-start text-sm">
                        <div class="flex gap-3">
                            <span class="font-bold text-orange-600 bg-orange-50 w-6 h-6 flex items-center justify-center rounded text-xs shrink-0 mt-0.5">{{ $item->quantity }}x</span>
                            <span class="text-gray-700 leading-tight">{{ $item->product->name }}</span>
                        </div>
                        <div class="font-medium text-gray-900">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
                    </div>
                    @endforeach
                </div>

                <div class="px-4 py-3 bg-orange-50 border-t border-orange-100 flex justify-between items-center">
                    <span class="text-xs font-bold text-orange-800 uppercase tracking-wide">Total Tagihan</span>
                    <span class="text-lg font-bold text-orange-700">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach
        @endif

    </main>

</body>
</html>