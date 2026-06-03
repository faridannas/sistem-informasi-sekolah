<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Daftar Nilai Akademik</h2>
        <p class="text-slate-500 text-sm mt-1">Pantau hasil belajar Anda di semester ini.</p>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-bold">Mata Pelajaran</th>
                        <th class="px-6 py-4 font-bold text-center">Tugas</th>
                        <th class="px-6 py-4 font-bold text-center">UTS</th>
                        <th class="px-6 py-4 font-bold text-center">UAS</th>
                        <th class="px-6 py-4 font-bold text-center">Rata-rata</th>
                        <th class="px-6 py-4 font-bold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach(['Matematika' => 85, 'B. Indonesia' => 90, 'Fisika' => 78, 'Biologi' => 82] as $mapel => $nilai)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-700">{{ $mapel }}</td>
                        <td class="px-6 py-4 text-center text-slate-600">{{ $nilai - 5 }}</td>
                        <td class="px-6 py-4 text-center text-slate-600">{{ $nilai }}</td>
                        <td class="px-6 py-4 text-center text-slate-600">{{ $nilai + 2 }}</td>
                        <td class="px-6 py-4 text-center font-black text-indigo-600">{{ $nilai }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $nilai >= 75 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $nilai >= 75 ? 'LULUS KKM' : 'DI BAWAH KKM' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
