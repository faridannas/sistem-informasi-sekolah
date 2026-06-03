<div>
    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Data Siswa</h1>
            <p class="page-subtitle">Masukkan informasi detail siswa baru untuk didaftarkan ke sistem.</p>
        </div>
        <a href="{{ route('admin.siswa.index') }}" class="btn-outline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="card max-w-4xl mx-auto">
        <form wire:submit.prevent="save">
            
            <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6">Informasi Akun (Login)</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="name" class="form-input @error('name') border-red-500 @enderror" placeholder="Contoh: Budi Santoso">
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email <span class="text-red-500">*</span></label>
                    <input type="email" wire:model="email" class="form-input @error('email') border-red-500 @enderror" placeholder="budi@siswa.sis.sch.id">
                    @error('email') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6">Biodata Siswa</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="form-group">
                    <label class="form-label">NIS (Nomor Induk Siswa) <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="nis" class="form-input @error('nis') border-red-500 @enderror" placeholder="Contoh: 10293847">
                    @error('nis') <span class="form-error">{{ $message }}</span> @enderror
                    <span class="text-xs text-slate-400 mt-1 block">NIS ini akan digunakan sebagai Password default.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">NISN (Nasional)</label>
                    <input type="text" wire:model="nisn" class="form-input @error('nisn') border-red-500 @enderror" placeholder="Opsional">
                    @error('nisn') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select wire:model="gender" class="form-select @error('gender') border-red-500 @enderror">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                    @error('gender') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" wire:model="birth_place" class="form-input @error('birth_place') border-red-500 @enderror" placeholder="Kota Kelahiran">
                    @error('birth_place') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" wire:model="birth_date" class="form-input @error('birth_date') border-red-500 @enderror">
                    @error('birth_date') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group mb-8">
                <label class="form-label">Alamat Lengkap</label>
                <textarea wire:model="address" rows="3" class="form-textarea @error('address') border-red-500 @enderror" placeholder="Alamat rumah tinggal saat ini"></textarea>
                @error('address') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-100">
                <button type="button" wire:click="$set('name', '')" class="btn-secondary">Reset Form</button>
                <button type="submit" class="btn-primary min-w-[140px] justify-center">
                    <span wire:loading.remove wire:target="save">Simpan Data Siswa</span>
                    <span wire:loading wire:target="save" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Menyimpan...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
