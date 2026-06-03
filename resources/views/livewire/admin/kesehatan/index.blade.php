<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Layanan Kesehatan / UKS</h2>
        <p class="text-slate-500 text-sm mt-1">Catatan medis dan kunjungan UKS siswa</p>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-0 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                    <h3 class="font-bold text-slate-800">Riwayat Kunjungan Terakhir</h3>
                    <button class="text-xs font-bold text-indigo-600 hover:text-indigo-700">Lihat Semua</button>
                </div>
                <div class="divide-y divide-slate-50">
                    @for($i = 1; $i <= 4; $i++)
                    <div class="p-4 flex items-center gap-4 hover:bg-slate-50 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 font-bold">
                            {{ chr(64 + $i) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-bold text-slate-800">Siswa Ke-{{ $i }}</h4>
                            <p class="text-xs text-slate-500">Pusing & Demam • 14:20 WIB</p>
                        </div>
                        <span class="text-[10px] font-bold px-2 py-1 bg-amber-50 text-amber-700 rounded-md uppercase">Observasi</span>
                    </div>
                    @endfor
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-5 bg-indigo-600 border-none">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-white/20 text-white flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-white">Input Rekam Medis</h3>
                </div>
                <p class="text-indigo-100 text-xs mb-5 leading-relaxed">Catat keluhan kesehatan siswa baru untuk pendataan UKS hari ini.</p>
                <button class="w-full py-2.5 rounded-lg bg-white text-indigo-600 font-bold text-sm shadow-lg shadow-indigo-900/20 hover:bg-indigo-50 transition-colors">Tambah Data Baru</button>
            </div>

            <div class="card p-5">
                <h3 class="font-bold text-slate-800 mb-4">Stok Obat Utama</h3>
                <div class="space-y-3">
                    @foreach(['Paracetamol' => 85, 'Antiseptik' => 40, 'Kasa Steril' => 12] as $obat => $stok)
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-medium">
                            <span class="text-slate-600">{{ $obat }}</span>
                            <span class="text-slate-400">{{ $stok }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-indigo-500 h-full rounded-full" style="width: {{ $stok }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
