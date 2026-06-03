<div>
    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Data Siswa</h1>
            <p class="page-subtitle">Pembaruan data untuk: <span class="font-semibold text-slate-800">{{ $student->user->name }}</span></p>
        </div>
        <a href="{{ route('admin.siswa.index') }}" class="btn-outline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-5xl mx-auto">
        <form wire:submit.prevent="update">
            
            <div class="p-6 md:p-8">
                <div class="flex items-center gap-2 mb-6 pb-2 border-b border-slate-100">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <h3 class="text-lg font-semibold text-slate-800">Informasi Akun</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="name" class="form-input" placeholder="Masukkan nama lengkap">
                        @error('name') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email <span class="text-red-500">*</span></label>
                        <input type="email" wire:model="email" class="form-input" placeholder="Masukkan email aktif">
                        @error('email') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex items-center gap-2 mb-6 pb-2 border-b border-slate-100">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <h3 class="text-lg font-semibold text-slate-800">Biodata Lengkap</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="form-group">
                        <label class="form-label">NIS <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="nis" class="form-input bg-slate-50">
                        @error('nis') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">NISN</label>
                        <input type="text" wire:model="nisn" class="form-input">
                        @error('nisn') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select wire:model="gender" class="form-select">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        @error('gender') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" wire:model="birth_place" class="form-input">
                        @error('birth_place') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" wire:model="birth_date" class="form-input">
                        @error('birth_date') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Status Akademik <span class="text-red-500">*</span></label>
                        <select wire:model="status" class="form-select font-medium text-slate-700">
                            <option value="Aktif">Aktif Belajar</option>
                            <option value="Lulus">Lulus / Alumni</option>
                            <option value="Pindah">Pindah Sekolah</option>
                            <option value="Dikeluarkan">Dikeluarkan</option>
                        </select>
                        @error('status') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea wire:model="address" rows="3" class="form-textarea" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan..."></textarea>
                    @error('address') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Footer Action --}}
            <div class="bg-slate-50 p-6 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.siswa.index') }}" class="btn-outline bg-white">Batal</a>
                <button type="submit" class="btn-primary min-w-[150px] justify-center">
                    <span wire:loading.remove wire:target="update">Simpan Pembaruan</span>
                    <span wire:loading wire:target="update" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Menyimpan...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
