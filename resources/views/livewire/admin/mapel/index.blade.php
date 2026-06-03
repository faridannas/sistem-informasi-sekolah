<div>
    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Mata Pelajaran</h1>
            <p class="page-subtitle">Kelola kurikulum, mata pelajaran, dan standar KKM (Kriteria Ketuntasan Minimal).</p>
        </div>
        <button wire:click="openModal" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Mapel Baru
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
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau kode mapel...">
        </div>
    </div>

    {{-- Table Data --}}
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Kategori / Tipe</th>
                    <th>Nilai KKM</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subjects as $mapel)
                    <tr>
                        <td>
                            <span class="font-mono text-sm font-semibold text-slate-700 bg-slate-100 px-2 py-1 rounded">{{ $mapel->code }}</span>
                        </td>
                        <td>
                            <div class="font-bold text-slate-800">{{ $mapel->name }}</div>
                        </td>
                        <td>
                            @if($mapel->type == 'Umum')
                                <span class="badge-slate">Umum</span>
                            @elseif($mapel->type == 'Kejuruan' || $mapel->type == 'Peminatan')
                                <span class="badge-info">{{ $mapel->type }}</span>
                            @else
                                <span class="badge-warning">{{ $mapel->type }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-bold {{ $mapel->kkm >= 80 ? 'text-emerald-600' : 'text-amber-600' }}">{{ $mapel->kkm }}</span>
                            </div>
                        </td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button wire:click="editSubject({{ $mapel->id }})" class="btn-icon text-amber-500 hover:bg-amber-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <button wire:click="deleteSubject({{ $mapel->id }})" wire:confirm="Yakin ingin menghapus mata pelajaran ini?" class="btn-icon text-red-500 hover:bg-red-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                <h3 class="empty-title">Data Mata Pelajaran Kosong</h3>
                                <p class="empty-desc">Sistem belum memiliki mata pelajaran terdaftar.</p>
                                <button wire:click="openModal" class="btn-primary mt-4">Tambah Mapel</button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($subjects->hasPages())
            <div class="pagination">
                {{ $subjects->links('pagination::tailwind') }}
            </div>
        @endif
    </div>

    {{-- MODAL CREATE / EDIT --}}
    @if($isModalOpen)
        <div class="modal-backdrop">
            <div class="modal-box w-full max-w-md">
                <form wire:submit.prevent="save">
                    <div class="modal-header">
                        <h3 class="text-lg font-bold text-slate-800">
                            {{ $isEditMode ? 'Edit Mata Pelajaran' : 'Tambah Mapel Baru' }}
                        </h3>
                        <button type="button" wire:click="closeModal" class="text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="modal-body space-y-4">
                        <div class="form-group">
                            <label class="form-label">Kode Mapel <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="code" class="form-input" placeholder="Contoh: MAT, IND, ING">
                            @error('code') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="name" class="form-input" placeholder="Contoh: Matematika Wajib">
                            @error('name') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="form-group">
                                <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                                <select wire:model="type" class="form-select">
                                    <option value="Umum">Umum</option>
                                    <option value="Peminatan">Peminatan</option>
                                    <option value="Kejuruan">Kejuruan</option>
                                    <option value="Muatan Lokal">Muatan Lokal</option>
                                </select>
                                @error('type') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Nilai KKM <span class="text-red-500">*</span></label>
                                <input type="number" wire:model="kkm" class="form-input" min="0" max="100">
                                @error('kkm') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-slate-50">
                        <button type="button" wire:click="closeModal" class="btn-outline bg-white">Batal</button>
                        <button type="submit" class="btn-primary">Simpan Mapel</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
