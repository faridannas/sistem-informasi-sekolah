<div>
    {{-- Top Section --}}
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Pegawai</h2>
            <p class="text-slate-500 text-sm mt-1">Kelola data staf dan karyawan sekolah</p>
        </div>
        
        <div class="flex items-center gap-3">
            <input type="text" wire:model.live="search" class="form-input py-2 w-64" placeholder="Cari nama/NIP...">
            <button class="btn-primary flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Pegawai
            </button>
        </div>
    </div>

    {{-- Main Table --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Nama Pegawai</th>
                        <th class="px-6 py-4 font-semibold">NIP / Jabatan</th>
                        <th class="px-6 py-4 font-semibold">Email / Telp</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $dummyPegawai = [
                            ['nama' => 'H. Ahmad Syarif', 'nip' => '198005122010011001', 'jabatan' => 'Kepala Tata Usaha', 'status' => 'Aktif'],
                            ['nama' => 'Siti Aminah', 'nip' => '198503152015032002', 'jabatan' => 'Bendahara', 'status' => 'Aktif'],
                            ['nama' => 'Rudi Hermawan', 'nip' => '199007202020011005', 'jabatan' => 'Staf Administrasi', 'status' => 'Aktif'],
                            ['nama' => 'Maya Sari', 'nip' => '199201102022032010', 'jabatan' => 'Pustakawan', 'status' => 'Izin'],
                            ['nama' => 'Bambang Tri', 'nip' => '197512252005011003', 'jabatan' => 'Keamanan', 'status' => 'Aktif'],
                        ];
                    @endphp
                    @foreach($dummyPegawai as $pegawai)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold">
                                        {{ substr($pegawai['nama'], 0, 1) }}
                                    </div>
                                    <span class="font-medium text-slate-700">{{ $pegawai['nama'] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-slate-600">{{ $pegawai['nip'] }}</div>
                                <div class="text-xs text-indigo-500 font-medium uppercase">{{ $pegawai['jabatan'] }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-xs">
                                <div>{{ strtolower(str_replace(' ', '.', $pegawai['nama'])) }}@sis.sch.id</div>
                                <div>0812-XXXX-XXXX</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $pegawai['status'] == 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $pegawai['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <button class="p-1.5 text-indigo-600 hover:bg-indigo-50 rounded" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button class="p-1.5 text-red-500 hover:bg-red-50 rounded" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 text-center">
            <span class="text-xs text-slate-400 italic">* Menampilkan data simulasi demo</span>
        </div>
    </div>
</div>
