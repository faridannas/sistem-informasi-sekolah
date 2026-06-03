<div>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Pengguna</h2>
            <p class="text-slate-500 text-sm mt-1">Atur hak akses dan akun sistem</p>
        </div>
        <button class="btn-primary">Tambah User Baru</button>
    </div>

    <div class="card overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                <tr>
                    <th class="px-6 py-4 font-semibold">User</th>
                    <th class="px-6 py-4 font-semibold">Role</th>
                    <th class="px-6 py-4 font-semibold">Login Terakhir</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach(['Super Admin' => 'superadmin', 'Administrator' => 'admin', 'Guru Mapel' => 'guru'] as $name => $role)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs">
                                {{ substr($name, 0, 1) }}
                            </div>
                            <div>
                                <span class="font-medium text-slate-700 block">{{ $name }}</span>
                                <span class="text-[10px] text-slate-400">user.{{ strtolower($role) }}@sis.sch.id</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-widest bg-slate-100 text-slate-600">{{ $role }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-500 text-xs">2 jam yang lalu</td>
                    <td class="px-6 py-4 text-center">
                        <button class="p-1.5 text-slate-400 hover:text-indigo-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
