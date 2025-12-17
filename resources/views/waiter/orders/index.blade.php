<!DOCTYPE html>
<html lang="id">
<head>
    <title>Monitor Order Live</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> </head>
<body class="bg-gray-100 p-6">
    
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">📡 Monitor Order (Live)</h1>
            
            <div>
                <a href="{{ route('waiter.orders.history') }}" class="bg-green-600 text-white px-4 py-2 rounded mr-2 hover:bg-green-700">
                    📜 Lihat Riwayat Lunas
                </a>

                <a href="{{ route('waiter.dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded">
                    Kembali
                </a>
            </div>
        </div>
        @if(session('success'))
            <div id="flash-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-200">
            <table class="min-w-full leading-normal">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-5 py-3 text-left">Waktu</th>
                        <th class="px-5 py-3 text-left">Pelanggan</th>
                        <th class="px-5 py-3 text-left">Detail</th>
                        <th class="px-5 py-3 text-left">Info</th>
                        <th class="px-5 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody id="order-table-body">
                    @include('waiter.orders.table')
                </tbody>
            </table>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Jalankan fungsi setiap 2000ms (2 detik)
            setInterval(function() {
                fetchOrders();
            }, 2000);

            function fetchOrders() {
                $.ajax({
                    url: "{{ route('waiter.orders.index') }}", // Panggil route yang sama
                    method: "GET",
                    success: function(data) {
                        // Ganti isi tbody dengan HTML baru dari server
                        $('#order-table-body').html(data);
                    },
                    error: function(xhr) {
                        console.log("Error fetching updates");
                    }
                });
            }
        });
    </script>
</body>
</html>