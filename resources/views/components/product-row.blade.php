@props(['product'])

<div
    class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex gap-3 items-center transition-all hover:shadow-md">
    <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden shrink-0 relative group">
        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/200x200?text=' . substr($product->name, 0, 3) }}"
            class="w-full h-full object-cover transition-transform group-hover:scale-105">
    </div>

    <div class="flex-1 min-w-0">
        <h3 class="font-bold text-gray-800 text-sm leading-tight truncate mb-1">{{ $product->name }}</h3>
        <p class="text-orange-600 font-bold text-xs">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    </div>

    <div class="flex items-center gap-2 shrink-0">
        <button
            class="w-7 h-7 rounded-lg bg-gray-100 text-gray-600 font-bold hover:bg-gray-200 flex items-center justify-center transition active:scale-95 text-sm"
            onclick="updateCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, -1)">
            -
        </button>

        <span id="qty-display-{{ $product->id }}" class="font-bold text-gray-800 w-5 text-center text-sm">0</span>

        <button
            class="w-7 h-7 rounded-lg bg-orange-100 text-orange-600 font-bold hover:bg-orange-200 flex items-center justify-center transition active:scale-95 text-sm"
            onclick="updateCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 1)">
            +
        </button>
    </div>
</div>