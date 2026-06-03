<div>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Halo, {{ auth()->user()->name }}!</h2>
        <p class="text-slate-500 text-sm mt-1">Tetap semangat belajar hari ini ya.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="card p-4 text-center">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Kehadiran</p>
            <h3 class="text-xl font-bold text-emerald-600">98%</h3>
        </div>
        <div class="card p-4 text-center">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Tugas Selesai</p>
            <h3 class="text-xl font-bold text-indigo-600">14/15</h3>
        </div>
        <div class="card p-4 text-center">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Rata-rata Nilai</p>
            <h3 class="text-xl font-bold text-slate-800">88.5</h3>
        </div>
        <div class="card p-4 text-center">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Peringkat</p>
            <h3 class="text-xl font-bold text-amber-600">#3</h3>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-5">
                <h3 class="font-bold text-slate-800 mb-4">Papan Pengumuman</h3>
                <div class="space-y-4">
                    <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl">
                        <h4 class="text-sm font-bold text-blue-800">Ujian Tengah Semester</h4>
                        <p class="text-xs text-blue-600 mt-1">UTS akan dilaksanakan mulai tanggal 20 Mei 2026. Persiapkan diri Anda!</p>
                    </div>
                    <div class="p-4 bg-amber-50 border border-amber-100 rounded-xl">
                        <h4 class="text-sm font-bold text-amber-800">Libur Nasional</h4>
                        <p class="text-xs text-amber-600 mt-1">Senin depan sekolah libur memperingati hari besar nasional.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-5">
                <h3 class="font-bold text-slate-800 mb-4">Tugas Mendatang</h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-red-500"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-700 truncate">PR Matematika</p>
                            <p class="text-[10px] text-slate-400">Besok, 08:00 WIB</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-amber-500"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-700 truncate">Laporan Biologi</p>
                            <p class="text-[10px] text-slate-400">2 hari lagi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
