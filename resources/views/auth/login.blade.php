<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login ke Sistem Informasi Sekolah">
    <title>Login &mdash; SIS Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-full font-inter antialiased" x-data>

    <div class="min-h-screen flex">

        {{-- LEFT: Hero Panel --}}
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-indigo-900 via-indigo-800 to-purple-900">
            {{-- Background decoration --}}
            <div class="absolute inset-0 opacity-20">
                <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full filter blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-400 rounded-full filter blur-3xl translate-x-1/2 translate-y-1/2"></div>
                <div class="absolute top-1/2 left-1/2 w-64 h-64 bg-indigo-400 rounded-full filter blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
            </div>

            {{-- Content --}}
            <div class="relative z-10 flex flex-col justify-center px-12 text-white">
                {{-- Logo --}}
                <div class="flex items-center gap-4 mb-12">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/30 shadow-xl">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm0 0v6.5"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black tracking-tight leading-none uppercase">SIS Sekolah</h1>
                        <p class="text-[10px] text-indigo-200 font-medium tracking-[0.2em] uppercase mt-1">Sistem Informasi Sekolah</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <h2 class="text-5xl font-extrabold leading-tight tracking-tight">
                        Sistem Informasi <br>
                        <span class="text-indigo-300">Manajemen Terpadu</span>
                    </h2>
                    <p class="text-lg text-indigo-100/80 leading-relaxed max-w-md">
                        Solusi komprehensif untuk optimalisasi administrasi akademik, manajemen keuangan, dan koordinasi sumber daya pendidikan secara profesional.
                    </p>

                    <div class="pt-8 space-y-5">
                        <div class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center border border-white/20 group-hover:bg-white/20 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <span class="text-sm font-semibold tracking-wide">Manajemen Akademik & Penjadwalan</span>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center border border-white/20 group-hover:bg-white/20 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="text-sm font-semibold tracking-wide">Administrasi Keuangan & SPP</span>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center border border-white/20 group-hover:bg-white/20 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <span class="text-sm font-semibold tracking-wide">Portal Interaktif Guru, Siswa & Orang Tua</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Login Form --}}
        <div class="flex-1 flex flex-col items-center justify-center px-6 py-12 bg-white">
            <div class="w-full max-w-md">

                {{-- Mobile Logo --}}
                <div class="lg:hidden flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-xl gradient-indigo flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-slate-900">SIS Sekolah</span>
                </div>

                {{-- Header --}}
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Autentikasi Pengguna</h1>
                    <p class="text-slate-500 mt-2 leading-relaxed">Silakan masukkan alamat email dan kata sandi Anda untuk mengakses sistem.</p>
                </div>


                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label for="email" class="text-sm font-bold text-slate-700 tracking-wide uppercase">Alamat Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@sis.sch.id"
                               required autofocus autocomplete="username"
                               class="form-input @error('email') border-red-400 ring-2 ring-red-200 @enderror">
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-2" x-data="{ showPass: false }">
                        <div class="flex justify-between items-center">
                            <label for="password" class="text-sm font-bold text-slate-700 tracking-wide uppercase">Kata Sandi</label>
                        </div>
                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'"
                                   id="password"
                                   name="password"
                                   placeholder="••••••••"
                                   required autocomplete="current-password"
                                   class="form-input pr-11 @error('password') border-red-400 ring-2 ring-red-200 @enderror">
                            <button type="button"
                                    @click="showPass = !showPass"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none">
                                <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" name="remember" id="remember"
                                   class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer">
                            <span class="text-sm text-slate-600 group-hover:text-slate-900 transition-colors">Ingat Sesi Saya</span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-primary w-full justify-center py-4 text-base font-bold tracking-wider shadow-lg shadow-indigo-100 uppercase">
                        Masuk
                    </button>
                </form>

                <p class="text-center text-xs text-slate-400 mt-8">
                    &copy; {{ date('Y') }} SIS Sekolah. Sistem Informasi Sekolah Terintegrasi.
                </p>
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>
