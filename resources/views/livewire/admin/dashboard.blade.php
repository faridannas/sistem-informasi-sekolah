<div>
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">
                Selamat datang, <span class="font-semibold text-indigo-600">{{ auth()->user()->name }}</span>
                &mdash; {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="badge-indigo text-xs px-3 py-1.5">
                TA {{ $academicYear->name }} - {{ ucfirst($academicYear->semester) }}
            </span>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

        {{-- Total Siswa --}}
        <div class="stat-card card-hover group">
            <div class="stat-icon gradient-indigo">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900">{{ number_format($totalSiswa) }}</p>
                <p class="text-sm text-slate-500">Total Siswa Aktif</p>
            </div>
        </div>

        {{-- Total Guru --}}
        <div class="stat-card card-hover">
            <div class="stat-icon gradient-emerald">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900">{{ number_format($totalGuru) }}</p>
                <p class="text-sm text-slate-500">Guru Aktif</p>
            </div>
        </div>

        {{-- Total Kelas --}}
        <div class="stat-card card-hover">
            <div class="stat-icon gradient-sky">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900">{{ number_format($totalKelas) }}</p>
                <p class="text-sm text-slate-500">Total Kelas</p>
            </div>
        </div>

        {{-- Hadir Hari Ini --}}
        <div class="stat-card card-hover">
            <div class="stat-icon gradient-amber">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900">{{ number_format($siswaHadir) }}</p>
                <p class="text-sm text-slate-500">Hadir Hari Ini</p>
            </div>
        </div>
    </div>

    {{-- Keuangan Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">

        {{-- Total Pendapatan --}}
        <div class="card bg-gradient-to-br from-emerald-500 to-teal-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm font-medium mb-1">Total Pendapatan (Lunas)</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    <p class="text-emerald-200 text-xs mt-2">Tahun Ajaran {{ $academicYear->name }}</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Tagihan Belum Lunas --}}
        <div class="card bg-gradient-to-br from-rose-500 to-pink-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-rose-100 text-sm font-medium mb-1">Tagihan Belum Lunas</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</p>
                    <p class="text-rose-200 text-xs mt-2">Perlu segera ditindaklanjuti</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Grid: Quick Access --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Quick Links --}}
        <div class="card">
            <h3 class="text-base font-semibold text-slate-800 mb-4">Akses Cepat</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.siswa.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-indigo-50 transition-colors group">
                    <div class="w-9 h-9 rounded-lg gradient-indigo flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-slate-700 group-hover:text-indigo-600">Kelola Data Siswa</span>
                    <svg class="w-4 h-4 text-slate-300 ml-auto group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.absensi.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-emerald-50 transition-colors group">
                    <div class="w-9 h-9 rounded-lg gradient-emerald flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-slate-700 group-hover:text-emerald-600">Input Absensi Hari Ini</span>
                    <svg class="w-4 h-4 text-slate-300 ml-auto group-hover:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.tagihan.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-rose-50 transition-colors group">
                    <div class="w-9 h-9 rounded-lg gradient-rose flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-slate-700 group-hover:text-rose-600">Tagihan & Pembayaran</span>
                    <svg class="w-4 h-4 text-slate-300 ml-auto group-hover:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.ppdb.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-sky-50 transition-colors group">
                    <div class="w-9 h-9 rounded-lg gradient-sky flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-slate-700 group-hover:text-sky-600">PPDB Pendaftaran</span>
                    <svg class="w-4 h-4 text-slate-300 ml-auto group-hover:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        {{-- Info Sekolah --}}
        <div class="card lg:col-span-2">
            <h3 class="text-base font-semibold text-slate-800 mb-4">Ringkasan Sistem</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div class="bg-indigo-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-indigo-600">{{ $totalSiswa }}</p>
                    <p class="text-xs text-indigo-500 mt-1">Siswa Aktif</p>
                </div>
                <div class="bg-emerald-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-emerald-600">{{ $totalGuru }}</p>
                    <p class="text-xs text-emerald-500 mt-1">Guru Aktif</p>
                </div>
                <div class="bg-sky-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-sky-600">{{ $totalKelas }}</p>
                    <p class="text-xs text-sky-500 mt-1">Kelas</p>
                </div>
                <div class="bg-purple-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-purple-600">{{ $totalPegawai }}</p>
                    <p class="text-xs text-purple-500 mt-1">Pegawai</p>
                </div>
                <div class="bg-amber-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-amber-600">{{ $siswaHadir }}</p>
                    <p class="text-xs text-amber-500 mt-1">Hadir Hari Ini</p>
                </div>
                <div class="bg-rose-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-rose-600">{{ $absenHariIni > 0 ? number_format(($siswaHadir/$absenHariIni)*100, 1) : 0 }}%</p>
                    <p class="text-xs text-rose-500 mt-1">Tingkat Kehadiran</p>
                </div>
            </div>
        </div>
    </div>
</div>
