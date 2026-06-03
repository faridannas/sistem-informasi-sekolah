<div>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Laporan Keuangan</h2>
            <p class="text-slate-500 text-sm mt-1">Ringkasan pendapatan dan tunggakan</p>
        </div>
        <div class="flex gap-2">
            <button class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold text-slate-600 hover:bg-slate-50 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export PDF
            </button>
            <button class="btn-primary flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2-8H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2z"/></svg>
                Export Excel
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="card p-6 border-l-4 border-l-emerald-500">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Total Pendapatan (Bulan Ini)</p>
            <h3 class="text-2xl font-black text-slate-800">Rp 45.250.000</h3>
            <p class="text-xs text-emerald-600 mt-2 flex items-center gap-1 font-bold">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                12% dari bulan lalu
            </p>
        </div>
        <div class="card p-6 border-l-4 border-l-rose-500">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Total Tunggakan Siswa</p>
            <h3 class="text-2xl font-black text-slate-800">Rp 12.800.000</h3>
            <p class="text-xs text-rose-500 mt-2 font-medium italic">* 32 Siswa belum lunas</p>
        </div>
        <div class="card p-6 border-l-4 border-l-indigo-500">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Target Pendapatan</p>
            <h3 class="text-2xl font-black text-slate-800">Rp 60.000.000</h3>
            <div class="w-full bg-slate-100 rounded-full h-1.5 mt-3">
                <div class="bg-indigo-500 h-full rounded-full" style="width: 75%"></div>
            </div>
        </div>
    </div>

    <div class="card p-5">
        <h3 class="font-bold text-slate-800 mb-4">Grafik Arus Kas (Simulasi)</h3>
        <div class="h-64 bg-slate-50 rounded-xl border border-dashed border-slate-200 flex items-center justify-center">
            <p class="text-slate-400 text-sm font-medium italic">[ Area Grafik Chart.js ]</p>
        </div>
    </div>
</div>
