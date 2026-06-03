<div>
    {{-- Top Section --}}
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Pendaftaran Siswa Baru (PPDB)</h2>
            <p class="text-slate-500 text-sm mt-1">Kelola calon siswa yang mendaftar ke sekolah</p>
        </div>
        
        <div class="flex items-center gap-3">
            <input type="text" wire:model.live="search" class="form-input py-2 w-64" placeholder="Cari nama/no pendaftaran...">
            <button class="btn-primary flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Pendaftar
            </button>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="card p-4 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Total Pendaftar</p>
                <h4 class="text-xl font-bold text-slate-800">124</h4>
            </div>
        </div>
        <div class="card p-4 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Diterima</p>
                <h4 class="text-xl font-bold text-slate-800">45</h4>
            </div>
        </div>
        <div class="card p-4 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Menunggu</p>
                <h4 class="text-xl font-bold text-slate-800">79</h4>
            </div>
        </div>
    </div>

    {{-- Notification --}}
    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-lg flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-rose-100 border border-rose-200 text-rose-700 rounded-lg flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm font-bold">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Main Table --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No. Pendaftaran</th>
                        <th class="px-6 py-4 font-semibold">Nama Calon Siswa</th>
                        <th class="px-6 py-4 font-semibold">Asal Sekolah</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $dummyData = [
                            ['no' => 'REG/2026/001', 'nama' => 'Aditya Pratama', 'email' => 'aditya@gmail.com', 'asal' => 'SMPN 1 Jakarta', 'status' => 'Diterima'],
                            ['no' => 'REG/2026/002', 'nama' => 'Budi Santoso', 'email' => 'budi_baru@gmail.com', 'asal' => 'SMP IT Al-Fath', 'status' => 'Menunggu'],
                            ['no' => 'REG/2026/003', 'nama' => 'Citra Lestari', 'email' => 'citra@gmail.com', 'asal' => 'SMPN 5 Bandung', 'status' => 'Menunggu'],
                        ];
                    @endphp
                    @foreach($dummyData as $data)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-indigo-600">{{ $data['no'] }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-700">{{ $data['nama'] }}</div>
                                <div class="text-xs text-slate-400">{{ $data['email'] }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $data['asal'] }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $data['status'] == 'Diterima' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $data['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    @if($data['status'] == 'Menunggu')
                                    <button 
                                        wire:click="acceptStudent('{{ $data['nama'] }}', '{{ $data['email'] }}')"
                                        wire:confirm="Apakah Anda yakin ingin menerima {{ $data['nama'] }}? Akun siswa akan otomatis dibuat."
                                        class="px-3 py-1 bg-emerald-600 text-white text-xs font-bold rounded hover:bg-emerald-700 transition-colors flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Terima Siswa
                                    </button>
                                    @endif
                                    <button class="p-1.5 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded" title="Detail">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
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
