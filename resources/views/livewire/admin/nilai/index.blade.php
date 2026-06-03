<div>
    {{-- Top Section --}}
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Input Nilai Siswa</h2>
            <p class="text-slate-500 text-sm mt-1">Kelola nilai tugas, UTS, dan UAS</p>
        </div>
        
        <div class="flex items-center gap-3">
            <select wire:model.live="selectedClass" class="form-input py-2 w-48">
                <option value="">-- Pilih Kelas --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->level }} - {{ $class->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="selectedSubject" class="form-input py-2 w-48">
                <option value="">-- Pilih Mata Pelajaran --</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="card overflow-hidden">
        @if(!$selectedClass || !$selectedSubject)
            <div class="p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-50 mb-4">
                    <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-800 mb-1">Pilih Kelas & Mata Pelajaran</h3>
                <p class="text-slate-500 text-sm">Pilih kelas dan mata pelajaran dari dropdown di atas untuk mulai menginput nilai.</p>
            </div>
        @elseif(count($students) == 0)
            <div class="p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-800 mb-1">Belum Ada Siswa</h3>
                <p class="text-slate-500 text-sm">Belum ada siswa yang terdaftar di kelas ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <tr>
                            <th class="px-6 py-4 font-semibold w-16">No</th>
                            <th class="px-6 py-4 font-semibold">Nama Siswa</th>
                            <th class="px-4 py-4 font-semibold text-center w-24">Tugas 1</th>
                            <th class="px-4 py-4 font-semibold text-center w-24">Tugas 2</th>
                            <th class="px-4 py-4 font-semibold text-center w-24">UTS</th>
                            <th class="px-4 py-4 font-semibold text-center w-24">UAS</th>
                            <th class="px-6 py-4 font-semibold text-center w-24">Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($students as $index => $student)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs">
                                            {{ substr($student->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="text-slate-700 font-medium block">{{ $student->user->name }}</span>
                                            <span class="text-xs text-slate-400">{{ $student->nis }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4"><input type="number" min="0" max="100" class="form-input text-center w-20 mx-auto" value="{{ rand(75, 95) }}"></td>
                                <td class="px-4 py-4"><input type="number" min="0" max="100" class="form-input text-center w-20 mx-auto" value="{{ rand(75, 95) }}"></td>
                                <td class="px-4 py-4"><input type="number" min="0" max="100" class="form-input text-center w-20 mx-auto" value="{{ rand(70, 90) }}"></td>
                                <td class="px-4 py-4"><input type="number" min="0" max="100" class="form-input text-center w-20 mx-auto" value="{{ rand(70, 95) }}"></td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex px-2 py-1 rounded text-sm font-bold bg-indigo-50 text-indigo-700">{{ rand(75, 95) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100 bg-slate-50 flex justify-between items-center">
                <p class="text-xs text-slate-500">* Nilai akhir dihitung otomatis berdasarkan bobot.</p>
                <button class="btn-primary" onclick="alert('Ini hanya versi demo UI. Data tidak tersimpan ke database secara permanen pada sesi ini.')">Simpan Nilai</button>
            </div>
        @endif
    </div>
</div>
