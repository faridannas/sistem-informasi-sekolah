<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Manajemen Asrama</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola data kamar dan penghuni asrama</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @for($i = 1; $i <= 6; $i++)
        <div class="card p-5 group hover:border-indigo-300 transition-colors cursor-pointer">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700">Tersedia</span>
            </div>
            <h3 class="font-bold text-slate-800 text-lg">Kamar {{ chr(64 + $i) }}-0{{ $i }}</h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">Gedung Putra • Lantai {{ ceil($i/2) }}</p>
            
            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <div class="flex -space-x-2">
                    @for($j = 1; $j <= 3; $j++)
                    <div class="w-7 h-7 rounded-full border-2 border-white bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600">S{{ $j }}</div>
                    @endfor
                </div>
                <div class="text-xs font-medium text-slate-400">3/4 Kapasitas</div>
            </div>
        </div>
        @endfor
    </div>
</div>
