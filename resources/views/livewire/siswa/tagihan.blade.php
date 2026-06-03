<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Tagihan & Pembayaran</h2>
        <p class="text-slate-500 text-sm mt-1">Informasi biaya pendidikan dan administrasi sekolah.</p>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 bg-white">
                    <h3 class="font-bold text-slate-800">Riwayat Pembayaran</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Bulan</th>
                                <th class="px-5 py-3 font-semibold">Tgl Bayar</th>
                                <th class="px-5 py-3 font-semibold text-right">Nominal</th>
                                <th class="px-5 py-3 font-semibold text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach(['April' => '2026-04-05', 'Maret' => '2026-03-02', 'Februari' => '2026-02-10'] as $bulan => $tgl)
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-700">SPP {{ $bulan }} 2026</td>
                                <td class="px-5 py-3 text-slate-500">{{ $tgl }}</td>
                                <td class="px-5 py-3 text-right font-bold text-slate-800">Rp 500.000</td>
                                <td class="px-5 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">LUNAS</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-5 border-t-4 border-t-rose-500">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Tagihan Belum Dibayar</p>
                <div class="mb-6">
                    <h3 class="text-3xl font-black text-slate-800">Rp 500.000</h3>
                    <p class="text-xs text-rose-500 mt-1 font-bold italic">SPP Bulan Mei 2026</p>
                </div>
                <button class="w-full btn-primary py-3 shadow-lg shadow-indigo-100">Bayar Sekarang</button>
            </div>
        </div>
    </div>
</div>
