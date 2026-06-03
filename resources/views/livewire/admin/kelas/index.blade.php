<div>
    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Kelas</h1>
            <p class="page-subtitle">Kelola daftar kelas, tingkat, dan penugasan wali kelas.</p>
        </div>
        <button wire:click="openModal" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kelas Baru
        </button>
    </div>

    {{-- Alerts --}}
    @if (session()->has('message'))
        <div class="alert-success mb-6">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('message') }}
        </div>
    @endif
    
    @if (session()->has('error'))
        <div class="alert-danger mb-6">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Tools Bar --}}
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6 flex flex-col sm:flex-row justify-between gap-4">
        <div class="search-box w-full sm:w-80">
            <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama kelas atau tingkat...">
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
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Wali Kelas</th>
                    <th>Kapasitas & Terisi</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classes as $class)
                    <tr>
                        <td>
                            <div class="font-bold text-slate-800 text-base">{{ $class->name }}</div>
                        </td>
                        <td>
                            <span class="badge-slate">{{ $class->level }}</span>
                        </td>
                        <td>
                            @if($class->homeroomTeacher)
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs">
                                        {{ substr($class->homeroomTeacher->user->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-800">{{ $class->homeroomTeacher->user->name }}</div>
                                        <div class="text-xs text-slate-500">NIP: {{ $class->homeroomTeacher->nip }}</div>
                                    </div>
                                </div>
                            @else
                                <span class="text-slate-400 text-xs italic">Belum ditugaskan</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="flex-1 w-24 bg-slate-100 rounded-full h-2">
                                    @php
                                        $terisi = $class->students->count();
                                        $persen = $class->capacity > 0 ? ($terisi / $class->capacity) * 100 : 0;
                                        $bgColor = $persen >= 100 ? 'bg-red-500' : ($persen > 80 ? 'bg-amber-500' : 'bg-emerald-500');
                                    @endphp
                                    <div class="{{ $bgColor }} h-2 rounded-full" style="width: {{ min($persen, 100) }}%"></div>
                                </div>
                                <span class="text-xs font-medium text-slate-600 w-12 text-right">{{ $terisi }} / {{ $class->capacity }}</span>
                            </div>
                        </td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button wire:click="editClass({{ $class->id }})" class="btn-icon text-amber-500 hover:bg-amber-50" title="Edit Kelas">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <button wire:click="deleteClass({{ $class->id }})" wire:confirm="Hapus kelas ini? Tindakan ini tidak bisa dibatalkan." class="btn-icon text-red-500 hover:bg-red-50" title="Hapus Kelas">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <h3 class="empty-title">Data Kelas Kosong</h3>
                                <p class="empty-desc">Belum ada data kelas yang terdaftar di tahun ajaran ini.</p>
                                <button wire:click="openModal" class="btn-primary mt-4">Buat Kelas Baru</button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($classes->hasPages())
            <div class="pagination">
                {{ $classes->links('pagination::tailwind') }}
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
                            {{ $isEditMode ? 'Edit Data Kelas' : 'Tambah Kelas Baru' }}
                        </h3>
                        <button type="button" wire:click="closeModal" class="text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="modal-body space-y-4">
                        <div class="form-group">
                            <label class="form-label">Tingkat Kelas <span class="text-red-500">*</span></label>
                            <select wire:model="level" class="form-select">
                                <option value="">-- Pilih Tingkat --</option>
                                <option value="X">Kelas X (10)</option>
                                <option value="XI">Kelas XI (11)</option>
                                <option value="XII">Kelas XII (12)</option>
                            </select>
                            @error('level') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nama / Kode Kelas <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="name" class="form-input" placeholder="Contoh: X IPA 1, XII RPL A">
                            @error('name') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kapasitas Maksimal <span class="text-red-500">*</span></label>
                            <input type="number" wire:model="capacity" class="form-input" min="1" max="50">
                            @error('capacity') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Wali Kelas</label>
                            <select wire:model="homeroom_teacher_id" class="form-select">
                                <option value="">-- Belum Ditugaskan --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->user->name }} ({{ $teacher->nip }})</option>
                                @endforeach
                            </select>
                            @error('homeroom_teacher_id') <span class="form-error">{{ $message }}</span> @enderror
                            <span class="text-xs text-slate-400 block mt-1">Bisa dikosongkan dan diisi nanti.</span>
                        </div>
                    </div>

                    <div class="modal-footer bg-slate-50">
                        <button type="button" wire:click="closeModal" class="btn-outline bg-white">Batal</button>
                        <button type="submit" class="btn-primary">
                            <span wire:loading.remove wire:target="save">Simpan Kelas</span>
                            <span wire:loading wire:target="save">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
