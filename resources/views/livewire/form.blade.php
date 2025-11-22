<div x-data="{view : form} class="countainer justify-center my-5 mt-5 py-15 scroll-mt-20"
id="form" x-intersect:enter.threshold.0.50="view = 'form'">
    <div class="row justify-center">
        <div class="{{ session('pesan') ? 'flex' : 'hidden' }} items-center justify-center p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 " role="alert">
            <x-alert-icon></x-alert-icon>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">{{ session('pesan') }}</span>.
            </div>
        </div>
        <form wire:submit.prevent="storeform" action="#" method="POST"
        class="max-w-sm mx-auto">
            @csrf
            <div class="mb-4">
                <label for="buyer-input" class="block mb-2 text-sm font-medium text-gray-900 ">Nama Buyer :</label>
                <input wire:model="nama" type="text" name="nama" id="buyer-input" 
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Masukan Nama Buyer"/>
                @error('nama')
                    <p class="text-red-500 mt-2.5 text-sm text-fg-danger-strong">
                        <span class="font-medium">{{ $message }}</span>
                    </p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="amout-input" class="block mb-2 text-sm font-medium text-gray-900 ">Jumlah Pesanan :</label>
                <input wire:model="jumlah" type="text" name="jumlah" id="amout-input" 
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Masukan Jumlah Pesanan"/>
                @error('jumlah')
                    <p class="text-red-500 mt-2.5 text-sm text-fg-danger-strong">
                        <span class="font-medium">{{ $message }}</span>
                    </p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="note-input" class="block mb-2 text-sm font-medium text-gray-900 ">Catatan :</label>
                <input wire:model="note" type="text" name="note" id="note-input" 
                class="block w-full p-4 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-base focus:ring-blue-500 focus:border-blue-500 ">
                @error('note')
                    <p class="text-red-500 mt-2.5 text-sm text-fg-danger-strong">
                        <span class="font-medium">{{ $message }}</span>
                    </p>
                @enderror
            </div>
            <div>
                <button type="submit" wire:submit.prevent="storeform"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300
                font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center ">Tambah</button>
            </div>
        </form>
    </div>
</div>