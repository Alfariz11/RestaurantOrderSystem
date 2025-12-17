<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Restoran Enak - Pesan Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 pb-20">

    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-md mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Menu Restoran</h1>
            </div>
            <a href="{{ route('order.history') }}"
                class="text-xs font-bold text-orange-600 bg-orange-50 px-3 py-2 rounded-full border border-orange-200 hover:bg-orange-100">
                📜 Riwayat
            </a>
        </div>
    </header>

    <main class="max-w-md mx-auto px-4 py-6 space-y-8">

        @if($popularProducts->count() > 0)
            <section>
                <h2 class="text-lg font-bold mb-3 text-orange-600">🔥 Paling Populer</h2>
                <div class="flex overflow-x-auto gap-4 pb-4 hide-scrollbar">
                    @foreach($popularProducts as $product)
                        <div class="shrink-0 w-40 bg-white rounded-lg shadow p-3 border border-orange-100">
                            <div class="h-24 bg-gray-200 rounded mb-2 overflow-hidden">
                                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/150x150?text=' . $product->name }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover">
                            </div>
                            <h3 class="font-bold text-sm truncate">{{ $product->name }}</h3>
                            <p class="text-orange-600 font-bold text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            <button
                                class="mt-2 w-full bg-orange-50 text-orange-600 text-xs font-bold py-1 rounded border border-orange-200"
                                onclick="updateCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 1)">
                                + Tambah
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section>
            <h2 class="text-lg font-bold mb-3">Makanan Berat</h2>
            <div class="space-y-4">
                @foreach($foods as $product)
                    <x-product-row :product="$product" />
                @endforeach
            </div>
        </section>

        <section>
            <h2 class="text-lg font-bold mb-3">Minuman Segar</h2>
            <div class="space-y-4">
                @foreach($drinks as $product)
                    <x-product-row :product="$product" />
                @endforeach
            </div>
        </section>

    </main>

    <div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 shadow-lg p-4">
        <div class="max-w-md mx-auto flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-500">Total Pesanan</p>
                <p class="text-lg font-bold text-gray-800" id="total-price">Rp 0</p>
            </div>
            <button onclick="openCheckoutModal()" class="bg-gray-800 text-white px-6 py-2 rounded-lg font-bold text-sm">
                Lanjut (<span id="cart-count">0</span>)
            </button>
        </div>
    </div>

    <script>
        // 1. STATE MANAGEMENT
        let cart = [];

        // 2. LOGIC: Update Cart (Tambah / Kurang)
        function updateCart(id, name, price, change) {
            // Cari apakah item sudah ada
            const existingItem = cart.find(item => item.id === id);

            if (existingItem) {
                // Update quantity
                existingItem.qty += change;

                // Jika qty jadi 0 atau kurang, hapus dari cart
                if (existingItem.qty <= 0) {
                    cart = cart.filter(item => item.id !== id);
                }
            } else {
                // Jika item belum ada & tombol tambah ditekan (change > 0)
                if (change > 0) {
                    cart.push({ id: id, name: name, price: price, qty: 1, note: '' });
                }
            }

            // Update UI (Total Bawah & Angka per Item)
            refreshUI(id);

            // Update Modal jika sedang terbuka
            if (typeof isModalOpen === 'function' && isModalOpen()) {
                renderModalItems();

                // Jika cart kosong setelah update, tutup modal otomatis
                if (cart.length === 0) {
                    closeCheckoutModal();
                }
            }
        }

        // 3. UI UPDATER
        function refreshUI(productIdToUpdate) {
            // Hitung Total Keranjang
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

            // Update Bottom Bar
            document.getElementById('cart-count').innerText = totalQty;
            document.getElementById('total-price').innerText = 'Rp ' + totalPrice.toLocaleString('id-ID');
            document.getElementById('modal-total-price').innerText = 'Rp ' + totalPrice.toLocaleString('id-ID');

            // B. Update Angka di Kartu Produk 
            const qtyDisplay = document.getElementById('qty-display-' + productIdToUpdate);
            if (qtyDisplay) {
                // Cari qty item ini di cart
                const item = cart.find(i => i.id === productIdToUpdate);
                // Jika ada tampilkan qty, jika tidak ada tampilkan 0
                qtyDisplay.innerText = item ? item.qty : 0;
            }
        }

        // 4. MODAL LOGIC 
        function renderModalItems() {
            const listContainer = document.getElementById('cart-items-list');
            listContainer.innerHTML = '';

            if (cart.length === 0) {
                listContainer.innerHTML = '<p class="text-center text-gray-400 italic">Keranjang kosong</p>';
                return;
            }

            cart.forEach(item => {
                const itemRow = `
                <div class="flex justify-between items-center py-3 border-b border-gray-100 last:border-0">
                    <div class="flex-1">
                        <span class="font-bold text-gray-800 block">${item.name}</span>
                        <span class="text-xs text-gray-500">@ Rp ${item.price.toLocaleString('id-ID')}</span>
                    </div>
                
                    <div class="flex items-center gap-3">
                         <div class="flex items-center gap-2 bg-gray-50 rounded-lg p-1">
                            <button class="w-6 h-6 rounded-md bg-white text-gray-600 shadow-sm font-bold flex items-center justify-center hover:bg-gray-100"
                                    onclick="updateCart(${item.id}, '${item.name}', ${item.price}, -1)">
                                -
                            </button>
                            <span class="font-bold text-gray-800 text-sm w-4 text-center">${item.qty}</span>
                            <button class="w-6 h-6 rounded-md bg-orange-100 text-orange-600 font-bold flex items-center justify-center hover:bg-orange-200"
                                    onclick="updateCart(${item.id}, '${item.name}', ${item.price}, 1)">
                                +
                            </button>
                        </div>
                        <span class="font-semibold text-gray-800 w-20 text-right">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</span>
                    </div>
                </div>
            `;
                listContainer.innerHTML += itemRow;
            });
        }

        function openCheckoutModal() {
            if (cart.length === 0) return;
            renderModalItems();
            document.getElementById('checkout-modal').classList.remove('hidden');
        }

        function isModalOpen() {
            return !document.getElementById('checkout-modal').classList.contains('hidden');
        }

        function closeCheckoutModal() {
            document.getElementById('checkout-modal').classList.add('hidden');
        }

        // 5. BACKEND CONNECTION 
        async function submitOrder(e) {
            e.preventDefault();

            // Cek validasi keranjang kosong
            if (cart.length === 0) {
                alert("Keranjang kosong!");
                return;
            }

            const customerName = document.getElementById('customer_name').value;
            const tableNumber = document.getElementById('table_number').value;

            const payload = {
                customer_name: customerName,
                table_number: parseInt(tableNumber),
                items: cart
            };

            try {
                const response = await fetch("{{ route('order.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });

                if (response.ok) {
                    const btn = document.querySelector('button[type="submit"]');
                    btn.innerHTML = "✅ Pesanan Terkirim!";
                    btn.classList.remove('bg-orange-600');
                    btn.classList.add('bg-green-600');

                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    console.log(await response.json());
                }
            } catch (error) {
                console.error("Error:", error);
            }
        }
    </script>

    <div id="checkout-modal"
        class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-end sm:items-center justify-center">
        <div class="bg-white w-full max-w-md p-6 rounded-t-2xl sm:rounded-2xl shadow-xl transform transition-all">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Konfirmasi Pesanan</h2>
                <button onclick="closeCheckoutModal()" class="text-gray-500 hover:text-red-500">&times;</button>
            </div>

            <div id="cart-items-list" class="max-h-48 overflow-y-auto mb-4 text-sm space-y-2 border-b pb-2">
            </div>

            <div class="flex justify-between font-bold text-lg mb-4">
                <span>Total:</span>
                <span id="modal-total-price">Rp 0</span>
            </div>

            <form id="order-form" onsubmit="submitOrder(event)" class="space-y-3">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase">Nama Pemesan</label>
                    <input type="text" id="customer_name"
                        class="w-full border p-2 rounded focus:ring-orange-500 focus:border-orange-500" required
                        placeholder="Contoh: Budi">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase">Nomor Meja</label>
                    <input type="number" id="table_number"
                        class="w-full border p-2 rounded focus:ring-orange-500 focus:border-orange-500" required
                        placeholder="Contoh: 5">
                </div>

                <button type="submit"
                    class="w-full bg-orange-600 text-white font-bold py-3 rounded-lg hover:bg-orange-700 transition">
                    🚀 Kirim Pesanan ke Dapur
                </button>
            </form>
        </div>
    </div>
</body>

</html>