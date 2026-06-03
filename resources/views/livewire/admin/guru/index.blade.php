<div>
    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Guru</h1>
            <p class="page-subtitle">Kelola data tenaga pendidik, kontak, dan penugasan status.</p>
        </div>
        <button wire:click="openModal" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            Tambah Guru Baru
        </button>
    </div>

    {{-- Alerts --}}
    @if (session()->has('message'))
        <div class="alert-success mb-6">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('message') }}
        </div>
    @endif

    {{-- Tools Bar --}}
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6 flex flex-col sm:flex-row justify-between gap-4">
        <div class="search-box w-full sm:w-80">
            <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama guru atau NIP...">
        </div>
        
        <div class="flex items-center gap-2">
            <span class="text-sm font-medium text-slate-500">Tampilkan:</span>
            <select wire:model.live="perPage" class="form-select py-2">
                <option value="10">10 Baris</option>
                <option value="25">25 Baris</option>
                <option value="50">50 Baris</option>
            </select>
        </div>
    </div>

    {{-- Table Data --}}
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Profil Guru</th>
                    <th>NIP</th>
                    <th>Kontak (Email / Telp)</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teachers as $teacher)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $teacher->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($teacher->user->name).'&background=e0e7ff&color=4338ca' }}" 
                                     alt="Avatar" class="w-10 h-10 rounded-full border border-slate-200">
                                <div>
                                    <div class="font-bold text-slate-800">{{ $teacher->user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $teacher->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="font-mono text-sm text-slate-700">{{ $teacher->nip }}</span>
                        </td>
                        <td>
                            <div class="text-sm text-slate-800">{{ $teacher->user->email }}</div>
                            <div class="text-xs text-slate-500">{{ $teacher->phone ?: '-' }}</div>
                        </td>
                        <td>
                            @if($teacher->status == 'Aktif')
                                <span class="badge-success">Aktif</span>
                            @elseif($teacher->status == 'Cuti')
                                <span class="badge-warning">Cuti</span>
                            @else
                                <span class="badge-slate">{{ $teacher->status }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <button wire:click="editTeacher({{ $teacher->id }})" class="btn-icon text-amber-500 hover:bg-amber-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <h3 class="empty-title">Data Guru Kosong</h3>
                                <p class="empty-desc">Sistem belum memiliki data tenaga pendidik.</p>
                                <button wire:click="openModal" class="btn-primary mt-4">Tambah Guru Pertama</button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($teachers->hasPages())
            <div class="pagination">
                {{ $teachers->links('pagination::tailwind') }}
            </div>
        @endif
    </div>

    {{-- MODAL CREATE / EDIT --}}
    @if($isModalOpen)
        <div class="modal-backdrop">
            <div class="modal-box w-full max-w-2xl">
                <form wire:submit.prevent="save">
                    <div class="modal-header">
                        <h3 class="text-lg font-bold text-slate-800">
                            {{ $isEditMode ? 'Edit Data Guru' : 'Registrasi Guru Baru' }}
                        </h3>
                        <button type="button" wire:click="closeModal" class="text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="modal-body space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap (Sesuai Gelar) <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="name" class="form-input" placeholder="Siti Aminah, S.Pd">
                                @error('name') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Email Aktif <span class="text-red-500">*</span></label>
                                <input type="email" wire:model="email" class="form-input" placeholder="guru@sekolah.sch.id">
                                @error('email') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">NIP (Nomor Induk Pegawai) <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="nip" class="form-input bg-slate-50" placeholder="1980XXXX...">
                                @error('nip') <span class="form-error">{{ $message }}</span> @enderror
                                @if(!$isEditMode) <span class="text-xs text-slate-400 block mt-1">Digunakan sebagai Password Login.</span> @endif
                            </div>

                            <div class="form-group">
                                <label class="form-label">No. Telepon / WhatsApp</label>
                                <input type="text" wire:model="phone" class="form-input">
                                @error('phone') <span class="form-error">{{ $message }}</span> @enderror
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
                                <label class="form-label">Status Pegawai <span class="text-red-500">*</span></label>
                                <select wire:model="status" class="form-select">
                                    <option value="Aktif">Aktif Mengajar</option>
                                    <option value="Cuti">Cuti</option>
                                    <option value="Pindah">Pindah Tugas</option>
                                    <option value="Pensiun">Pensiun</option>
                                </select>
                                @error('status') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea wire:model="address" class="form-textarea" rows="2"></textarea>
                            @error('address') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="modal-footer bg-slate-50 flex justify-end gap-3">
                        <button type="button" wire:click="closeModal" class="btn-outline bg-white">Batal</button>
                        <button type="submit" class="btn-primary min-w-[140px] justify-center">
                            <span wire:loading.remove wire:target="save">Simpan Data</span>
                            <span wire:loading wire:target="save">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
