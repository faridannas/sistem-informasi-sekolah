<div>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Portal Orang Tua</h2>
        <p class="text-slate-500 text-sm mt-1">Pantau perkembangan akademik dan administrasi anak Anda.</p>
    </div>

    <div class="card p-6 mb-8 bg-gradient-to-r from-indigo-600 to-violet-600 border-none">
        <div class="flex items-center gap-6 text-white">
            <div class="w-20 h-20 rounded-full bg-white/20 border-4 border-white/30 flex items-center justify-center text-3xl font-black">
                AF
            </div>
            <div>
                <h3 class="text-2xl font-bold">Ahmad Fauzi</h3>
                <p class="text-indigo-100">Kelas X-A • NIS: 2026001</p>
                <div class="mt-4 flex gap-2">
                    <span class="px-3 py-1 rounded-full bg-white/10 text-xs font-medium border border-white/20">Hadir Hari Ini</span>
                    <span class="px-3 py-1 rounded-full bg-white/10 text-xs font-medium border border-white/20">SPP Lunas</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-8">
        <div class="card p-5">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Perkembangan Nilai Terakhir
            </h3>
            <div class="space-y-4">
                @foreach(['Matematika' => 85, 'B. Indonesia' => 92, 'B. Inggris' => 78] as $mapel => $nilai)
                <div class="flex justify-between items-center">
                    <span class="text-sm text-slate-600 font-medium">{{ $mapel }}</span>
                    <span class="text-sm font-bold {{ $nilai >= 80 ? 'text-emerald-600' : 'text-amber-600' }}">{{ $nilai }}</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-1.5">
                    <div class="bg-indigo-500 h-full rounded-full" style="width: {{ $nilai }}%"></div>
                </div>
                @endforeach
            </div>
            <button class="w-full mt-8 py-2 text-indigo-600 text-sm font-bold hover:bg-indigo-50 rounded-lg transition-colors">Lihat Rapor Lengkap</button>
        </div>

        <div class="card p-5">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Informasi Keuangan
            </h3>
            <div class="p-4 rounded-xl border border-slate-100 bg-slate-50 mb-4">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Tagihan Bulan Mei</p>
                <div class="flex justify-between items-end">
                    <h4 class="text-xl font-black text-slate-800">Rp 500.000</h4>
                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold">LUNAS</span>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between text-xs">
                    <span class="text-slate-500">Biaya Buku Semester</span>
                    <span class="text-slate-800 font-bold">Rp 250.000</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-slate-500">Biaya Seragam Olahraga</span>
                    <span class="text-slate-800 font-bold text-rose-500">Belum Bayar</span>
                </div>
            </div>
            <button class="w-full mt-6 py-3 bg-emerald-600 text-white text-sm font-bold rounded-lg shadow-lg shadow-emerald-200 hover:bg-emerald-700 transition-colors">Bayar Sekarang</button>
        </div>
    </div>
</div>
