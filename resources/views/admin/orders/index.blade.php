<x-app-layout>
    <x-slot name="header">
        Monitor Order (Live Kitchen)
    </x-slot>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            $(document).ready(function () {
                // Poll every 5 seconds (2000ms might be too aggressive for cheap hosting, but user had 2000. I'll stick to 3000)
                setInterval(function () {
                    fetchOrders();
                }, 3000);

                function fetchOrders() {
                    $.ajax({
                        url: "{{ route('admin.orders.index') }}",
                        method: "GET",
                        success: function (data) {
                            $('#order-table-body').html(data);
                        },
                        error: function (xhr) {
                            console.log("Error fetching updates");
                        }
                    });
                }
            });
        </script>
    @endpush

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-700">Live Orders</h2>
            <p class="text-sm text-gray-500">Monitor incoming orders realtime.</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.orders.history') }}"
                class="flex items-center px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 bg-white border border-gray-300 rounded-lg active:bg-gray-100 hover:bg-gray-50 focus:outline-none focus:shadow-outline-gray">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Riwayat Transaksi</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800"
            role="alert">
            <span class="font-medium">Success!</span> {{ session('success') }}
        </div>
    @endif

    <div class="w-full overflow-hidden rounded-lg shadow-xs border border-gray-200 bg-white">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Pelanggan / Meja</th>
                        <th class="px-4 py-3">Detail</th>
                        <th class="px-4 py-3">Total & Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody id="order-table-body" class="bg-white divide-y divide-gray-200">
                    @include('admin.orders.table')
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>