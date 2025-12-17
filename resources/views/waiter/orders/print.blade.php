<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Order #{{ $order->id }}</title>
    <style>
        body { font-family: monospace; font-size: 14px; max-width: 300px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; border-bottom: 1px dashed black; padding-bottom: 10px; margin-bottom: 10px; }
        .item { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .total { border-top: 1px dashed black; margin-top: 10px; padding-top: 10px; font-weight: bold; text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>Restoran Enak</h2>
        <p>Meja: {{ $order->table_number }} | {{ $order->customer_name }}</p>
        <p>{{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <div class="items">
        @foreach($order->items as $item)
        <div class="item">
            <span>{{ $item->quantity }}x {{ $item->product->name }}</span>
            <span>{{ number_format($item->price * $item->quantity) }}</span>
        </div>
        @if($item->note)
            <div style="font-size: 10px; margin-top: -3px; margin-bottom: 5px;">* {{ $item->note }}</div>
        @endif
        @endforeach
    </div>

    <div class="total">
        Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}
    </div>

    <br>
    <center class="no-print">
        <button onclick="window.print()">Print Lagi</button>
        <button onclick="window.close()">Tutup</button>
    </center>

</body>
</html>