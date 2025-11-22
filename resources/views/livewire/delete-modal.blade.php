<form wire:submit.prevent="deleteOrder" id="hf{{ $tranid }}">
    @csrf

    <!-- Trigger Button -->
    <button
        type="button"
        data-modal-target="md{{ $tranid }}"
        data-modal-toggle="md{{ $tranid }}"
        class="block px-5 py-2.5 text-sm font-medium text-center rounded-lg"
    >
        <svg class="w-6 h-6 text-gray-800 hover:text-blue-800" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
        </svg>
    </button>

    <!-- Modal -->
    <div
        id="md{{ $tranid }}"
        tabindex="-1"
        role="dialog"
        aria-modal="true"
        class="hidden fixed inset-0 z-50 justify-center items-center w-full h-[calc(100%-1rem)] max-h-full overflow-y-auto"
    >
        <div class="relative w-full max-w-md p-4 max-h-full">
            <div class="relative bg-white rounded-lg shadow-sm">

                <!-- Close Button -->
                <button
                    type="button"
                    data-modal-hide="md{{ $tranid }}"
                    class="absolute top-3 end-2.5 w-8 h-8 text-sm text-gray-400 bg-transparent rounded-lg hover:bg-gray-200 hover:text-gray-900 inline-flex justify-center items-center"
                >
                    <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Tutup</span>
                </button>

                <!-- Modal Content -->
                <div class="p-4 text-center md:p-5">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <h3 class="mb-5 text-lg font-normal text-gray-500">
                        Yakin ingin hapus pesanan <strong>{{ $name }}</strong>?
                    </h3>

                    <!-- Submit Button -->
                    <button
                        wire:submit.prevent="deleteOrder"
                        type="submit"
                        data-modal-hide="md{{ $tranid }}"
                        class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-800 focus:outline-none focus:ring-4 focus:ring-red-300"
                    >
                        Lanjutkan Hapus
                    </button>

                    <!-- Cancel Button -->
                    <button
                        type="button"
                        data-modal-hide="md{{ $tranid }}"
                        class="px-5 py-2.5 ms-3 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 hover:text-blue-700 focus:outline-none focus:ring-4 focus:ring-gray-100"
                    >
                        Tidak, Batalkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>