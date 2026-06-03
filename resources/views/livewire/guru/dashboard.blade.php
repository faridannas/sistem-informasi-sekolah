<div>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Selamat Datang, Bapak/Ibu Guru</h2>
        <p class="text-slate-500 text-sm mt-1">Pantau jadwal mengajar dan kehadiran siswa hari ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card p-5 border-l-4 border-l-indigo-500">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Mata Pelajaran</p>
            <h3 class="text-xl font-bold text-slate-800">4 Kelas</h3>
        </div>
        <div class="card p-5 border-l-4 border-l-emerald-500">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Jadwal Hari Ini</p>
            <h3 class="text-xl font-bold text-slate-800">3 Sesi</h3>
        </div>
        <div class="card p-5 border-l-4 border-l-amber-500">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Tugas Belum Dinilai</p>
            <h3 class="text-xl font-bold text-slate-800">12 Siswa</h3>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-8">
        <div class="card p-0 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 bg-white">
                <h3 class="font-bold text-slate-800">Jadwal Mengajar Hari Ini</h3>
            </div>
            <div class="p-5 space-y-4">
                @foreach([['time' => '07:30 - 09:00', 'subject' => 'Matematika', 'class' => 'X-A'], ['time' => '09:15 - 10:45', 'subject' => 'Fisika', 'class' => 'XI-B']] as $item)
                <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="w-16 text-xs font-bold text-indigo-600 text-center border-r border-slate-200 pr-4">
                        {{ $item['time'] }}
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">{{ $item['subject'] }}</h4>
                        <p class="text-xs text-slate-500">Kelas {{ $item['class'] }} • Ruang 04</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="card p-0 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 bg-white">
                <h3 class="font-bold text-slate-800">Aktivitas Terbaru</h3>
            </div>
            <div class="p-5">
                <ul class="space-y-6 relative before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-100">
                    <li class="relative pl-8">
                        <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-emerald-100 border-4 border-white flex items-center justify-center"></div>
                        <p class="text-sm font-medium text-slate-700">Berhasil menginput absensi Kelas X-A</p>
                        <p class="text-[10px] text-slate-400">10 menit yang lalu</p>
                    </li>
                    <li class="relative pl-8">
                        <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-indigo-100 border-4 border-white flex items-center justify-center"></div>
                        <p class="text-sm font-medium text-slate-700">Mempublikasikan materi Fisika baru</p>
                        <p class="text-[10px] text-slate-400">2 jam yang lalu</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
