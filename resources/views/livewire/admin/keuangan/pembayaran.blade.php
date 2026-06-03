<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Transaksi Pembayaran</h2>
        <p class="text-slate-500 text-sm mt-1">Catat dan verifikasi pembayaran dari siswa</p>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 bg-white flex justify-between items-center">
                    <h3 class="font-bold text-slate-800">Riwayat Transaksi Terbaru</h3>
                    <input type="text" placeholder="Cari transaksi..." class="form-input py-1.5 text-xs w-48">
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-5 py-3 font-semibold">ID Transaksi</th>
                                <th class="px-5 py-3 font-semibold">Siswa</th>
                                <th class="px-5 py-3 font-semibold text-right">Nominal</th>
                                <th class="px-5 py-3 font-semibold text-center">Metode</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach(['TRX-001' => 'Andi', 'TRX-002' => 'Budi', 'TRX-003' => 'Caca'] as $trx => $nama)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-3 font-medium text-indigo-600">{{ $trx }}</td>
                                <td class="px-5 py-3 text-slate-700">{{ $nama }}</td>
                                <td class="px-5 py-3 text-right font-bold text-emerald-600">Rp 500.000</td>
                                <td class="px-5 py-3 text-center"><span class="text-[10px] font-bold px-2 py-0.5 bg-slate-100 rounded text-slate-500">TRANSFER</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card p-5">
            <h3 class="font-bold text-slate-800 mb-5">Input Pembayaran Baru</h3>
            <form class="space-y-4">
                <div>
                    <label class="form-label">Cari Siswa</label>
                    <input type="text" class="form-input" placeholder="NIS / Nama Siswa">
                </div>
                <div>
                    <label class="form-label">Jumlah Bayar</label>
                    <input type="number" class="form-input" placeholder="Rp 0">
                </div>
                <div>
                    <label class="form-label">Metode Pembayaran</label>
                    <select class="form-input">
                        <option>Tunai / Cash</option>
                        <option>Transfer Bank</option>
                    </select>
                </div>
                <button type="button" class="w-full btn-primary py-3">Proses Pembayaran</button>
            </form>
        </div>
    </div>
</div>
