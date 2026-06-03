<div>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Portal HRD & Kepegawaian</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola data pegawai, absensi staf, dan administrasi SDM.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card p-5">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Pegawai</p>
            <h3 class="text-xl font-black text-slate-800">42 Orang</h3>
        </div>
        <div class="card p-5">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Hadir (Hari Ini)</p>
            <h3 class="text-xl font-black text-emerald-600">38 Orang</h3>
        </div>
        <div class="card p-5">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Permohonan Cuti</p>
            <h3 class="text-xl font-black text-amber-600">2 Pending</h3>
        </div>
    </div>

    <div class="card p-5">
        <h3 class="font-bold text-slate-800 mb-4">Daftar Pegawai Terbaru</h3>
        <div class="space-y-4">
            @foreach(['Drs. H. Mulyadi' => 'Kepala Sekolah', 'Dra. Siti Aminah' => 'Wakil Kepala Sekolah'] as $nama => $jabatan)
            <div class="flex items-center justify-between p-3 rounded-lg border border-slate-100 hover:bg-slate-50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-slate-200"></div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">{{ $nama }}</h4>
                        <p class="text-[10px] text-slate-500">{{ $jabatan }}</p>
                    </div>
                </div>
                <button class="text-xs font-bold text-indigo-600">Profil</button>
            </div>
            @endforeach
        </div>
    </div>
</div>
