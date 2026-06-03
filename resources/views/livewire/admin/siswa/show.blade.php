<div>
    {{-- Header --}}
    <div class="page-header">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="page-title">Profil Siswa</h1>
                @if($student->status == 'Aktif')
                    <span class="badge-success">Aktif</span>
                @elseif($student->status == 'Lulus')
                    <span class="badge-info">Lulus</span>
                @else
                    <span class="badge-danger">{{ $student->status }}</span>
                @endif
            </div>
            <p class="page-subtitle">Detail data pendaftaran dan riwayat akademik.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.siswa.index') }}" class="btn-outline">Kembali</a>
            <a href="{{ route('admin.siswa.edit', $student->id) }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                Edit Data
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Kartu Identitas Utama --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="h-32 bg-indigo-600"></div>
                <div class="px-6 pb-6 relative text-center">
                    <img src="{{ $student->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($student->user->name).'&background=f8fafc&color=4f46e5&size=128' }}" 
                         alt="Foto Profil" 
                         class="w-24 h-24 rounded-full border-4 border-white shadow-md mx-auto -mt-12 mb-4 bg-white object-cover">
                    
                    <h2 class="text-xl font-bold text-slate-900 mb-1">{{ $student->user->name }}</h2>
                    <p class="text-indigo-600 font-medium mb-4">{{ $student->nis }}</p>
                    
                    <div class="flex items-center justify-center gap-2 text-sm text-slate-600 mb-6">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Kelas: {{ $student->class ? $student->class->name : 'Belum Ditentukan' }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 border-t border-slate-100 pt-6">
                        <div>
                            <div class="text-xs text-slate-500 uppercase font-semibold mb-1">Kehadiran</div>
                            <div class="text-lg font-bold text-slate-800">98%</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase font-semibold mb-1">Tagihan SPP</div>
                            <div class="text-lg font-bold text-emerald-600">Lunas</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Rincian Lengkap --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Biodata --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <h3 class="font-bold text-slate-800">Biodata Lengkap</h3>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <dt class="text-sm font-medium text-slate-500">Nama Lengkap</dt>
                            <dd class="mt-1 text-sm text-slate-900 font-semibold">{{ $student->user->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">Email Akun</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $student->user->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">NIS / NISN</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $student->nis }} @if($student->nisn) / {{ $student->nisn }} @endif</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">Jenis Kelamin</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">Tempat, Tanggal Lahir</dt>
                            <dd class="mt-1 text-sm text-slate-900">
                                {{ $student->birth_place ?: '-' }}, 
                                {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d F Y') : '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">Tahun Ajaran Masuk</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $student->academicYear ? $student->academicYear->name : '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-slate-500">Alamat Rumah</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $student->address ?: 'Belum diisi' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Informasi Orang Tua --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <h3 class="font-bold text-slate-800">Data Wali / Orang Tua</h3>
                    </div>
                    @if(!$student->parent)
                        <button class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Tautkan Orang Tua</button>
                    @endif
                </div>
                <div class="p-6">
                    @if($student->parent)
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Nama Ayah</dt>
                                <dd class="mt-1 text-sm text-slate-900 font-semibold">{{ $student->parent->father_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Nama Ibu</dt>
                                <dd class="mt-1 text-sm text-slate-900 font-semibold">{{ $student->parent->mother_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">No. Telepon / WhatsApp</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $student->parent->phone }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Pekerjaan Ayah</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $student->parent->father_job ?: '-' }}</dd>
                            </div>
                        </dl>
                    @else
                        <div class="empty-state py-8">
                            <svg class="empty-icon text-slate-300 w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <h3 class="text-sm font-semibold text-slate-500">Belum ada data Orang Tua</h3>
                            <p class="text-xs text-slate-400 mt-1">Siswa ini belum ditautkan dengan akun orang tua mana pun.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
