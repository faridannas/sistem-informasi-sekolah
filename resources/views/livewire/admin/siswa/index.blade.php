<div>
    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Data Siswa</h1>
            <p class="page-subtitle">Kelola data seluruh siswa aktif, alumni, dan pindahan.</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="btn-outline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export
            </button>
            <a href="{{ route('admin.siswa.create') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Siswa
            </a>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if (session()->has('message'))
        <div class="alert-success mb-6">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('message') }}
        </div>
    @endif

    {{-- Filter & Search Card --}}
    <div class="card mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4 w-full md:w-auto">
                {{-- Search --}}
                <div class="search-box w-full md:w-72">
                    <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama, NIS, atau NISN...">
                </div>

                {{-- Status Filter --}}
                <select wire:model.live="status" class="form-select w-full md:w-48">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Lulus">Lulus / Alumni</option>
                    <option value="Pindah">Pindah</option>
                    <option value="Dikeluarkan">Dikeluarkan</option>
                </select>
            </div>

            {{-- Per Page --}}
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500">Tampilkan:</span>
                <select wire:model.live="perPage" class="form-select py-1.5 px-3">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>NIS / NISN</th>
                    <th>Kelas</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $student->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($student->user->name).'&background=4f46e5&color=fff' }}" 
                                     alt="{{ $student->user->name }}" 
                                     class="avatar-md">
                                <div>
                                    <div class="font-medium text-slate-900">{{ $student->user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $student->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-slate-900">{{ $student->nis }}</div>
                            <div class="text-xs text-slate-500">{{ $student->nisn }}</div>
                        </td>
                        <td>
                            @if($student->class)
                                <span class="badge-indigo">{{ $student->class->name }}</span>
                            @else
                                <span class="text-slate-400 text-xs italic">Belum ada kelas</span>
                            @endif
                        </td>
                        <td>
                            {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>
                        <td>
                            @if($student->status == 'Aktif')
                                <span class="badge-success">Aktif</span>
                            @elseif($student->status == 'Lulus')
                                <span class="badge-info">Lulus</span>
                            @elseif($student->status == 'Pindah')
                                <span class="badge-warning">Pindah</span>
                            @else
                                <span class="badge-danger">{{ $student->status }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.siswa.show', $student->id) }}" class="btn-icon text-indigo-600 hover:bg-indigo-50" title="Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('admin.siswa.edit', $student->id) }}" class="btn-icon text-amber-500 hover:bg-amber-50" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <button wire:click="deleteStudent({{ $student->id }})" 
                                        wire:confirm="Yakin ingin menghapus siswa ini? Semua data nilai dan tagihan akan ikut terhapus."
                                        class="btn-icon text-red-500 hover:bg-red-50" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <h3 class="empty-title">Tidak Ada Data Siswa</h3>
                                <p class="empty-desc">Belum ada data siswa yang terdaftar atau tidak ada yang cocok dengan pencarian.</p>
                                <a href="{{ route('admin.siswa.create') }}" class="btn-primary mt-4">Tambah Siswa Baru</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($students->hasPages())
            <div class="pagination">
                {{ $students->links('pagination::tailwind') }}
            </div>
        @endif
    </div>
</div>
