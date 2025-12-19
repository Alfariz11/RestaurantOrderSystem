<x-app-layout>
    <x-slot name="header">
        Kelola Waiter (Staff)
    </x-slot>

    <div class="mb-4 flex justify-between items-center">
        <div class="flex-1 pr-4">
            <div class="relative md:w-1/3">
                <input type="search"
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 shadow-sm"
                    placeholder="Search staff...">
                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                        <circle cx="10" cy="10" r="7" />
                        <line x1="21" y1="21" x2="15" y2="15" />
                    </svg>
                </div>
            </div>
        </div>
        <div>
            <a href="{{ route('admin.waiters.create') }}"
                class="flex items-center justify-center w-full px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-lg active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue">
                <svg class="w-4 h-4 mr-2 -ml-1" fill="none" class="w-6 h-6" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Waiter</span>
            </a>
        </div>
    </div>

    <div class="w-full overflow-hidden rounded-lg shadow-xs border border-gray-200 bg-white">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">Waiter Name</th>
                        <th class="px-4 py-3">Email Address</th>
                        <th class="px-4 py-3">Join Date</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($waiters as $waiter)
                        <tr class="text-gray-700 hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <div
                                        class="relative hidden w-8 h-8 mr-3 rounded-full md:block bg-blue-100 flex items-center justify-center text-blue-500 font-bold">
                                        {{ substr($waiter->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold">{{ $waiter->name }}</p>
                                        <p class="text-xs text-gray-600">Staff ID: #{{ $waiter->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $waiter->email }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $waiter->created_at->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('admin.waiters.destroy', $waiter->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun waiter ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-red-600 rounded-lg focus:outline-none focus:shadow-outline-gray hover:bg-red-100"
                                        aria-label="Delete">
                                        <svg class="w-5 h-5 mr-2" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Hapus Akun
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div
            class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50 sm:grid-cols-9">
            <span class="flex items-center col-span-3">
                Total {{ count($waiters) }} Staff
            </span>
        </div>
    </div>
</x-app-layout>