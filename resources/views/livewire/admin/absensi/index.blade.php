<div>
    <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Absensi Siswa</h2>
            <p class="text-slate-500 text-sm mt-1">Kelola dan pantau kehadiran siswa setiap hari.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <div class="relative">
                <input type="date" wire:model.live="selectedDate" class="form-input pl-10 pr-4 py-2 text-sm">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <select wire:model.live="selectedClass" class="form-input py-2 text-sm min-w-[150px]">
                <option value="">Pilih Kelas</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->level }}-{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="card p-4 flex items-center gap-4 border-l-4 border-l-emerald-500">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase">Hadir</p>
                <h3 class="text-lg font-black text-slate-800">28</h3>
            </div>
        </div>
        <div class="card p-4 flex items-center gap-4 border-l-4 border-l-blue-500">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase">Izin/Sakit</p>
                <h3 class="text-lg font-black text-slate-800">2</h3>
            </div>
        </div>
        <div class="card p-4 flex items-center gap-4 border-l-4 border-l-rose-500">
            <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center text-rose-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase">Alpa</p>
                <h3 class="text-lg font-black text-slate-800">0</h3>
            </div>
        </div>
        <div class="card p-4 flex items-center gap-4 border-l-4 border-l-indigo-500">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase">Total Siswa</p>
                <h3 class="text-lg font-black text-slate-800">{{ count($students) }}</h3>
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-bold uppercase tracking-wider text-[11px]">Siswa</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-wider text-[11px] text-center">Status Kehadiran</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-wider text-[11px]">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($students as $student)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-500 text-xs">
                                    {{ substr($student->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $student->user->name }}</p>
                                    <p class="text-[10px] text-slate-400">NIS: {{ $student->nis ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                    <input type="radio" name="status-{{ $student->id }}" value="H" class="hidden peer" checked>
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center border-2 border-slate-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-500 peer-checked:text-white text-slate-400 transition-all">H</div>
                                    <span class="text-[10px] font-bold text-slate-400 peer-checked:text-emerald-600 uppercase">Hadir</span>
                                </label>
                                <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                    <input type="radio" name="status-{{ $student->id }}" value="I" class="hidden peer">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center border-2 border-slate-200 peer-checked:border-blue-500 peer-checked:bg-blue-500 peer-checked:text-white text-slate-400 transition-all">I</div>
                                    <span class="text-[10px] font-bold text-slate-400 peer-checked:text-blue-600 uppercase">Izin</span>
                                </label>
                                <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                    <input type="radio" name="status-{{ $student->id }}" value="S" class="hidden peer">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center border-2 border-slate-200 peer-checked:border-amber-500 peer-checked:bg-amber-500 peer-checked:text-white text-slate-400 transition-all">S</div>
                                    <span class="text-[10px] font-bold text-slate-400 peer-checked:text-amber-600 uppercase">Sakit</span>
                                </label>
                                <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                    <input type="radio" name="status-{{ $student->id }}" value="A" class="hidden peer">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center border-2 border-slate-200 peer-checked:border-rose-500 peer-checked:bg-rose-500 peer-checked:text-white text-slate-400 transition-all">A</div>
                                    <span class="text-[10px] font-bold text-slate-400 peer-checked:text-rose-600 uppercase">Alpa</span>
                                </label>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <input type="text" placeholder="Catatan tambahan..." class="w-full bg-slate-50 border-none rounded-lg text-xs py-2 px-3 focus:ring-1 focus:ring-indigo-500">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center">
                            <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <p class="text-slate-400 font-medium italic">Tidak ada data siswa untuk kelas ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button class="btn-primary shadow-lg shadow-indigo-100 px-8 py-2.5">Simpan Absensi</button>
        </div>
    </div>
</div>
