<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Rekap Presensi Siswa</h2>
        <p class="text-slate-500 text-sm mt-1">Laporan kehadiran Anda di sekolah.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card p-5 border-l-4 border-l-emerald-500">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Total Hadir</p>
            <h3 class="text-2xl font-black text-slate-800">92 Hari</h3>
        </div>
        <div class="card p-5 border-l-4 border-l-blue-500">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Izin / Sakit</p>
            <h3 class="text-2xl font-black text-slate-800">4 Hari</h3>
        </div>
        <div class="card p-5 border-l-4 border-l-rose-500">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Tanpa Keterangan</p>
            <h3 class="text-2xl font-black text-slate-800">0 Hari</h3>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 bg-white">
            <h3 class="font-bold text-slate-800">Riwayat Presensi Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 font-bold uppercase tracking-wider text-[11px]">Tanggal</th>
                        <th class="px-6 py-3 font-bold uppercase tracking-wider text-[11px]">Status</th>
                        <th class="px-6 py-3 font-bold uppercase tracking-wider text-[11px]">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach(['2026-05-14' => 'Hadir', '2026-05-13' => 'Hadir', '2026-05-12' => 'Sakit'] as $tgl => $status)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-600 font-medium">{{ $tgl }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $status == 'Hadir' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ strtoupper($status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-400 italic text-xs">{{ $status == 'Sakit' ? 'Surat dokter dilampirkan' : '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
