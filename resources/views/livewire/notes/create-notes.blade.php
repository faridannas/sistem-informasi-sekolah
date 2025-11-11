<form wire:submit.prevent="save" action="" class="bg-white p-6 rounded-lg shadow-xl space-y-4 max-w-lg mx-auto">
    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Tambah Catatan Baru 📝</h3>

    <div>
        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
        <input 
            type="text" 
            id="title"
            wire:model="title"
            placeholder="Isi judul catatan Anda..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-150"
            {{-- Tambahkan wire:model="title" jika ini komponen Livewire --}}
        >
    </div>

    <div>
        <label for="desc" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea 
            id="desc"
            wire:model="desc"
            rows="4"
            placeholder="Isi deskripsi detail catatan Anda..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-150 resize-none"
            {{-- Tambahkan wire:model="description" jika ini komponen Livewire --}}
        ></textarea>
    </div>

    <button type="submit" class="w-full py-2 px-4 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
        Tambah Catatan
    </button>
</form>