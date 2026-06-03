<div>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Laporan Hasil Belajar (Rapor)</h2>
            <p class="text-slate-500 text-sm mt-1">Unduh rapor digital Anda di sini.</p>
        </div>
    </div>

    <div class="card p-8 border-t-8 border-t-indigo-600">
        <div class="flex flex-col md:flex-row justify-between gap-8 mb-12">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Siswa</p>
                <h3 class="text-xl font-black text-slate-800 uppercase">{{ auth()->user()->name }}</h3>
                <p class="text-sm text-slate-500">NIS: 2026001 • Kelas: X-A</p>
            </div>
            <div class="text-right space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tahun Ajaran</p>
                <h3 class="text-lg font-bold text-slate-800">2025/2026</h3>
                <p class="text-sm text-slate-500">Semester: Ganjil</p>
            </div>
        </div>

        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-slate-800">Rapor_Semester_Ganjil_2025.pdf</h4>
                    <p class="text-xs text-slate-400">PDF • 1.2 MB • Diunggah 2 hari yang lalu</p>
                </div>
            </div>
            <button class="btn-primary flex items-center gap-2 px-8">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh Rapor
            </button>
        </div>
    </div>
</div>
