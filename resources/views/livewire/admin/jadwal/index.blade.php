<div>
    {{-- Top Section --}}
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Jadwal</h2>
            <p class="text-slate-500 text-sm mt-1">Atur jadwal pelajaran untuk setiap kelas</p>
        </div>
        
        <div class="flex items-center gap-3">
            <select wire:model.live="selectedClass" class="form-input py-2">
                <option value="">-- Pilih Kelas --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->level }} - {{ $class->name }}</option>
                @endforeach
            </select>
            <button wire:click="openModal" class="btn-primary" {{ !$selectedClass ? 'disabled' : '' }}>
                <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Jadwal
            </button>
        </div>
    </div>

    {{-- Main Content --}}
    @if(!$selectedClass)
        <div class="card p-12 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-50 mb-4">
                <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-800 mb-1">Pilih Kelas</h3>
            <p class="text-slate-500">Silakan pilih kelas pada dropdown di atas untuk melihat atau mengatur jadwal pelajaran.</p>
        </div>
    @else
        <div class="grid lg:grid-cols-2 gap-6">
            @foreach($days as $day)
                <div class="card overflow-hidden">
                    <div class="bg-indigo-50 border-b border-indigo-100 px-4 py-3">
                        <h3 class="font-bold text-indigo-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $day }}
                        </h3>
                    </div>
                    
                    <div class="p-0">
                        @if(isset($schedules[$day]) && count($schedules[$day]) > 0)
                            <div class="divide-y divide-slate-100">
                                @foreach($schedules[$day] as $schedule)
                                    <div class="p-4 hover:bg-slate-50 transition-colors flex items-start gap-4 group">
                                        <div class="flex-shrink-0 text-center w-16">
                                            <div class="text-sm font-bold text-slate-700">{{ $schedule->start_time->format('H:i') }}</div>
                                            <div class="text-xs text-slate-400">s/d</div>
                                            <div class="text-sm font-bold text-slate-700">{{ $schedule->end_time->format('H:i') }}</div>
                                        </div>
                                        
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-semibold text-indigo-700 truncate" title="{{ $schedule->classSubject->subject->name }}">
                                                {{ $schedule->classSubject->subject->name }}
                                            </h4>
                                            <div class="flex items-center gap-1.5 mt-1 text-xs text-slate-500 truncate">
                                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                <span class="truncate">{{ $schedule->classSubject->teacher->user->name }}</span>
                                            </div>
                                            @if($schedule->room)
                                            <div class="flex items-center gap-1.5 mt-0.5 text-xs text-slate-500">
                                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                                <span>{{ $schedule->room }}</span>
                                            </div>
                                            @endif
                                        </div>
                                        
                                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button wire:click="editSchedule({{ $schedule->id }})" class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </button>
                                            <button onclick="confirm('Hapus jadwal ini?') || event.stopImmediatePropagation()" wire:click="deleteSchedule({{ $schedule->id }})" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-6 text-center text-slate-400 text-sm italic bg-slate-50/50">
                                Kosong / Tidak ada jadwal
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Modal Form --}}
    @if($isModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                
                {{-- Background overlay --}}
                <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="closeModal"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                {{-- Modal panel --}}
                <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-slate-200">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex justify-between items-center mb-5 pb-4 border-b border-slate-100">
                            <h3 class="text-xl font-bold text-slate-800" id="modal-title">
                                {{ $isEditMode ? 'Edit Jadwal' : 'Tambah Jadwal Baru' }}
                            </h3>
                            <button wire:click="closeModal" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-lg hover:bg-slate-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form wire:submit.prevent="save" class="space-y-4">
                            
                            <div>
                                <label class="form-label">Hari <span class="text-red-500">*</span></label>
                                <select wire:model="day" class="form-input">
                                    @foreach($days as $d)
                                        <option value="{{ $d }}">{{ $d }}</option>
                                    @endforeach
                                </select>
                                @error('day') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="form-label">Jam Mulai <span class="text-red-500">*</span></label>
                                    <input type="time" wire:model="start_time" class="form-input">
                                    @error('start_time') <span class="form-error">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="form-label">Jam Selesai <span class="text-red-500">*</span></label>
                                    <input type="time" wire:model="end_time" class="form-input">
                                    @error('end_time') <span class="form-error">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Mata Pelajaran <span class="text-red-500">*</span></label>
                                <select wire:model="subject_id" class="form-input">
                                    <option value="">-- Pilih Mata Pelajaran --</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                                @error('subject_id') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="form-label">Guru Pengajar <span class="text-red-500">*</span></label>
                                <select wire:model="teacher_id" class="form-input">
                                    <option value="">-- Pilih Guru --</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                                    @endforeach
                                </select>
                                @error('teacher_id') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="form-label">Ruangan</label>
                                <input type="text" wire:model="room" class="form-input" placeholder="Contoh: R. Kelas X-A, Lab Komputer 1">
                                @error('room') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                        </form>
                    </div>
                    
                    <div class="bg-slate-50 px-4 py-4 sm:px-6 flex justify-end gap-3 border-t border-slate-100">
                        <button type="button" wire:click="closeModal" class="btn-secondary">
                            Batal
                        </button>
                        <button type="button" wire:click="save" class="btn-primary">
                            <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Simpan Jadwal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- Tambahkan styling custom --}}
    <style>
        .group:hover .group-hover\:opacity-100 { opacity: 1; }
    </style>
</div>
