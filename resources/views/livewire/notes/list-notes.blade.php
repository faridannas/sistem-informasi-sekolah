<div class="mt-10">

<!-- HEADER DAN TOMBOL CREATE BARU -->
<div class="flex justify-between items-center mb-8">
    <!-- Header Komponen List -->
    <h2 class="text-3xl font-bold text-gray-800 border-l-4 border-emerald-500 pl-3">Pendataan Catatan</h2>

    <!-- Tombol Create Baru (wire:click harus diimplementasikan di Livewire PHP Class) -->
    <button 
        
        class="flex items-center space-x-2 px-6 py-2 bg-indigo-600 text-white font-semibold rounded-xl 
               shadow-lg hover:bg-indigo-700 transition duration-150 transform hover:scale-105"
    >
        <!-- Icon Plus (SVG) -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
        </svg>
        <a href={{ route('notes.create') }}>Buat Catatan Baru</a>
    </button>
</div>

<!-- GRID Daftar Catatan Responsif -->
<!-- Grid menyesuaikan dari 2 kolom (sm) hingga 4 kolom (xl) -->
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    
    @foreach ($date as $notes)
    <!-- Kartu Catatan Tunggal -->
    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 
                 transition duration-200 transform hover:shadow-2xl hover:scale-[1.01]">
        
        <!-- Judul Catatan -->
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-xl font-semibold text-gray-800 truncate">{{ $notes->title }}</h3>
            <span class="text-xs font-medium text-white bg-indigo-600 px-3 py-1 rounded-full shadow-md">
                Note
            </span>
        </div>

        <!-- Deskripsi Catatan -->
        <p class="text-gray-600 mb-4 line-clamp-3 h-16">
            <!-- h-16 memastikan tinggi deskripsi konsisten untuk mencegah CLS (Cumulative Layout Shift) -->
            {{ $notes->desc }}
        </p>

        <!-- Metadata dan Aksi -->
        <div class="pt-4 border-t border-gray-100">
            <p class="text-sm text-gray-400 mb-4 truncate">
                User ID: <span class="font-medium text-gray-600">{{ $notes->user_id }}</span>
            </p>

            <!-- Tombol Aksi -->
            <div class="flex space-x-3 justify-end">
                <!-- Tombol Edit -->
                <button 
                    wire:click="editNote({{ $notes->id }})" 
                    class="px-4 py-2 text-sm font-semibold text-indigo-600 bg-indigo-50 rounded-lg 
                            hover:bg-indigo-100 hover:shadow-md transition duration-150"
                >
                    Edit
                </button>

                <!-- Tombol Delete -->
                <button 
                    wire:click="deleteNote({{ $notes->id }})" 
                    class="px-4 py-2 text-sm font-semibold text-red-600 bg-red-50 rounded-lg 
                            hover:bg-red-100 hover:shadow-md transition duration-150"
                >
                    Delete
                </button>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Jika $date kosong, tampilkan pesan -->
    @if ($date->isEmpty())
    <div class="col-span-full p-8 bg-yellow-50 rounded-xl shadow-sm border border-yellow-200 text-center">
        <p class="text-lg text-yellow-800 font-semibold">
            Ouch! Belum ada catatan yang tersimpan. 📝
        </p>
        <p class="text-yellow-600 mt-1">Ayo klik tombol **Buat Catatan Baru** di atas!</p>
    </div>
    @endif
    
</div>

</div>