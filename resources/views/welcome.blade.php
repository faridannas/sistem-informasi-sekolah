<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Sekolah Terpadu</title>
    
    <!-- Fonts: Formal Style -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Source Sans 3', sans-serif; background-color: #0f172a; }
        h1, h2, h3, .font-heading { font-family: 'Merriweather', Georgia, serif; letter-spacing: -0.01em; }
        .navbar-scrolled {
            background-color: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        /* Parallax effect on hero right panel */
        #hero-mockup-wrapper {
            transition: transform 0.12s ease-out;
            transform-style: preserve-3d;
            will-change: transform;
        }
        /* Star rating color */
        .star { color: #facc15; }
    </style>
</head>
<body class="antialiased text-white min-h-screen relative overflow-x-hidden">

    {{-- Navbar --}}
    <nav id="navbar" class="fixed w-full z-50 top-0 transition-all duration-300">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            <div class="flex justify-between items-center h-24 transition-all duration-300" id="navbar-container">
                {{-- Logo --}}
                <div class="flex items-center gap-3" data-aos="fade-right" data-aos-duration="800">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Logo Sekolah"
                        class="w-12 h-12 object-contain drop-shadow-md"
                        onerror="this.onerror=null;this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/1/1e/Logo_Tut_Wuri_Handayani.svg/240px-Logo_Tut_Wuri_Handayani.svg.png';"
                    >
                    <div class="flex flex-col">
                        <span class="text-[10px] text-gray-300 font-medium tracking-wider uppercase">Sistem Informasi Sekolah</span>
                    </div>
                </div>
                
                {{-- Desktop Menu --}}
                <div class="hidden lg:flex items-center gap-10 font-medium text-gray-200" data-aos="fade-down" data-aos-duration="800" data-aos-delay="100">
                    <a href="#fitur" class="hover:text-white transition-colors">Fitur</a>
                    <a href="#modul" class="hover:text-white transition-colors">Modul</a>
                    <a href="#harga" class="hover:text-white transition-colors">Harga</a>
                    <a href="#testimoni" class="hover:text-white transition-colors">Testimoni</a>
                    <a href="#kontak" class="hover:text-white transition-colors">Kontak</a>
                </div>
                
                {{-- CTA Buttons --}}
                <div class="flex items-center gap-6" data-aos="fade-left" data-aos-duration="800">
                    <a href="#" class="hidden md:block font-medium text-gray-200 hover:text-white transition-colors">Hubungi Kami</a>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-3 rounded-full font-bold text-[#2563eb] bg-white hover:bg-blue-50 transition-colors shadow-lg hover:shadow-xl hover:-translate-y-0.5 transform duration-200">
                            Ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-3 rounded-full font-bold text-[#2563eb] bg-white hover:bg-blue-50 transition-colors shadow-lg hover:shadow-xl hover:-translate-y-0.5 transform duration-200">
                            Coba Gratis
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <main id="hero" class="relative min-h-screen flex items-center overflow-hidden">

        {{-- Background Foto Sekolah --}}
        <div class="absolute inset-0 z-0">
            <img
                src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=1600"
                alt="Foto Sekolah"
                class="w-full h-full object-cover"
            >
            {{-- Overlay gelap supaya teks terbaca --}}
            <div class="absolute inset-0 bg-gradient-to-r from-[#0a1628]/95 via-[#0f172a]/80 to-[#0f172a]/50"></div>
        </div>

        <div class="relative z-10 w-full max-w-[1400px] mx-auto px-6 lg:px-12 pt-36 pb-20 grid lg:grid-cols-2 gap-16 items-center">

            {{-- KIRI: Konten Teks --}}
            <div>
                {{-- Badge --}}
                <div data-aos="fade-right" data-aos-duration="900"
                     class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-400/30 bg-blue-500/10 backdrop-blur-sm mb-6">
                    <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                    <span class="text-xs font-semibold text-blue-200 tracking-widest uppercase">Platform Sekolah Terpadu #1</span>
                </div>

                {{-- Judul --}}
                <h1 data-aos="fade-right" data-aos-delay="80" data-aos-duration="900"
                    class="font-heading text-4xl md:text-5xl lg:text-[56px] font-bold leading-snug text-white mb-5">
                    Platform Manajemen<br>
                    <span class="text-[#38bdf8]">Sekolah Terpadu</span><br>
                    yang Terintegrasi
                </h1>

                {{-- Sub --}}
                <p data-aos="fade-right" data-aos-delay="160" data-aos-duration="900"
                   class="text-gray-300 text-base md:text-lg leading-relaxed max-w-md mb-8">
                    Kelola akademik, keuangan, PPDB, dan portal orang tua dalam satu sistem terpadu yang cepat, aman, dan mudah digunakan.
                </p>

                {{-- CTA Buttons --}}
                <div data-aos="fade-up" data-aos-delay="240" data-aos-duration="900"
                     class="flex flex-wrap gap-3 mb-7">
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 rounded-lg font-bold text-white bg-[#2563eb] hover:bg-blue-600 shadow-lg shadow-blue-700/30 hover:-translate-y-0.5 transform transition-all duration-200 text-sm">
                        Demo Aplikasi Gratis
                    </a>
                    <a href="#kontak"
                       class="px-6 py-3 rounded-lg font-semibold text-white border border-white/25 hover:bg-white/10 backdrop-blur-sm transition-all duration-200 hover:-translate-y-0.5 transform text-sm">
                        Konsultasi Gratis
                    </a>
                </div>

                {{-- Rating Row --}}
                <div data-aos="fade-up" data-aos-delay="320" data-aos-duration="900"
                     class="flex flex-wrap items-center gap-5">
                    {{-- Stars --}}
                    <div class="flex items-center gap-2">
                        <div class="flex gap-0.5">
                            <svg class="w-4 h-4 star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-4 h-4 star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-4 h-4 star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-4 h-4 star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-4 h-4 star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <span class="text-white font-bold text-sm">4.9</span>
                        <span class="text-gray-400 text-xs">dari 2.400+ sekolah</span>
                    </div>
                    <div class="hidden sm:block w-px h-5 bg-white/20"></div>
                    {{-- Avatar stacks --}}
                    <div class="flex items-center gap-2">
                        <div class="flex -space-x-2">
                            <img class="w-7 h-7 rounded-full border-2 border-[#0f172a]" src="https://ui-avatars.com/api/?name=A&background=2563eb&color=fff&size=32" alt="">
                            <img class="w-7 h-7 rounded-full border-2 border-[#0f172a]" src="https://ui-avatars.com/api/?name=B&background=38bdf8&color=fff&size=32" alt="">
                            <img class="w-7 h-7 rounded-full border-2 border-[#0f172a]" src="https://ui-avatars.com/api/?name=C&background=6366f1&color=fff&size=32" alt="">
                            <img class="w-7 h-7 rounded-full border-2 border-[#0f172a]" src="https://ui-avatars.com/api/?name=D&background=0ea5e9&color=fff&size=32" alt="">
                        </div>
                        <span class="text-gray-300 text-xs">Dipercaya ribuan sekolah</span>
                    </div>
                </div>
            </div>

            {{-- KANAN: Gambar Dashboard dengan Parallax --}}
            <div class="relative flex justify-center items-center" id="hero-parallax-area">

                {{-- Mockup Utama --}}
                <div id="hero-mockup-wrapper" class="relative w-full max-w-lg rounded-2xl overflow-visible">

                    {{-- Browser Frame --}}
                    <div class="rounded-2xl border-[6px] border-slate-700 bg-slate-800 shadow-2xl overflow-hidden" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                        <div class="flex items-center gap-1.5 h-6 bg-slate-700 px-3">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-green-400"></span>
                        </div>
                        <img
                            src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=900"
                            alt="Dashboard Preview"
                            class="w-full object-cover"
                        >
                    </div>

                    {{-- Floating Card: Pembayaran Diterima (kanan atas) --}}
                    <div data-aos="fade-down" data-aos-delay="600" data-aos-duration="800"
                         class="absolute -top-5 -right-5 z-20 bg-white rounded-xl px-4 py-3 shadow-xl flex items-center gap-3 min-w-max">
                        <div class="w-9 h-9 rounded-full bg-green-100 flex items-center justify-center text-green-500 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="leading-tight">
                            <div class="text-slate-900 font-bold text-xs">Pembayaran Diterima</div>
                            <div class="text-slate-400 text-xs">SPP Mei ✓ 248 siswa</div>
                        </div>
                    </div>

                    {{-- Floating Card: Siswa Aktif (kiri bawah) --}}
                    <div data-aos="fade-up" data-aos-delay="800" data-aos-duration="800"
                         class="absolute -bottom-5 -left-5 z-20 bg-white rounded-xl px-4 py-3 shadow-xl flex items-center gap-3 min-w-max">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-[#2563eb] shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="leading-tight">
                            <div class="text-slate-900 font-extrabold text-lg">1,248</div>
                            <div class="text-[#38bdf8] font-semibold text-xs">Siswa Aktif</div>
                        </div>
                    </div>

                </div>{{-- end hero-mockup-wrapper --}}
            </div>{{-- end kanan --}}

        </div>{{-- end grid --}}
    </main>

    {{-- Stats Section --}}
    <section class="py-10 bg-[#2563eb] relative z-20">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-white/20">
                <div data-aos="fade-up" data-aos-delay="100"><div class="text-3xl md:text-5xl font-extrabold text-white mb-1">2.4K+</div><div class="text-blue-100 font-medium text-sm">Sekolah Bergabung</div></div>
                <div data-aos="fade-up" data-aos-delay="200"><div class="text-3xl md:text-5xl font-extrabold text-white mb-1">11</div><div class="text-blue-100 font-medium text-sm">Modul Terintegrasi</div></div>
                <div data-aos="fade-up" data-aos-delay="300"><div class="text-3xl md:text-5xl font-extrabold text-white mb-1">100%</div><div class="text-blue-100 font-medium text-sm">Keamanan Data</div></div>
                <div data-aos="fade-up" data-aos-delay="400"><div class="text-3xl md:text-5xl font-extrabold text-white mb-1">24/7</div><div class="text-blue-100 font-medium text-sm">Dukungan Teknis</div></div>
            </div>
        </div>
    </section>

    {{-- Fitur / Modul Section --}}
    <section id="fitur" class="py-24 bg-white text-gray-900 relative">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-[#2563eb] font-bold tracking-wide uppercase text-sm mb-3">Keunggulan & Modul iSCH</h2>
                <h3 class="font-heading text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">Satu Platform Untuk Semua Kebutuhan Sekolah Anda</h3>
                <p class="text-gray-600 text-lg">Dari urusan akademik, administrasi PPDB, hingga pengelolaan keuangan. Semua saling terhubung.</p>
            </div>

            <div id="modul" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Modul 1 --}}
                <div data-aos="fade-up" data-aos-delay="100" class="bg-gray-50 rounded-3xl p-8 border border-gray-100 hover:shadow-xl hover:border-blue-200 transition-all duration-300 group hover:-translate-y-2">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-[#2563eb] mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">Akademik & Penilaian</h4>
                    <p class="text-gray-600">Manajemen jadwal, absensi digital, input nilai, ujian CBT, hingga cetak rapor otomatis sesuai kurikulum terbaru.</p>
                </div>
                {{-- Modul 2 --}}
                <div data-aos="fade-up" data-aos-delay="200" class="bg-gray-50 rounded-3xl p-8 border border-gray-100 hover:shadow-xl hover:border-blue-200 transition-all duration-300 group hover:-translate-y-2">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-[#2563eb] mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">PPDB Online</h4>
                    <p class="text-gray-600">Pendaftaran siswa baru secara online, proses seleksi, ujian masuk, hingga daftar ulang terintegrasi otomatis ke data siswa.</p>
                </div>
                {{-- Modul 3 --}}
                <div data-aos="fade-up" data-aos-delay="300" class="bg-gray-50 rounded-3xl p-8 border border-gray-100 hover:shadow-xl hover:border-blue-200 transition-all duration-300 group hover:-translate-y-2">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-[#2563eb] mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">Keuangan & Tagihan</h4>
                    <p class="text-gray-600">Sistem pembayaran SPP, tagihan otomatis via WhatsApp, pencatatan kas sekolah, serta rekapitulasi laporan keuangan.</p>
                </div>
                {{-- Modul 4 --}}
                <div data-aos="fade-up" data-aos-delay="400" class="bg-gray-50 rounded-3xl p-8 border border-gray-100 hover:shadow-xl hover:border-blue-200 transition-all duration-300 group hover:-translate-y-2">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-[#2563eb] mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">Portal Orang Tua</h4>
                    <p class="text-gray-600">Aplikasi khusus orang tua untuk memantau kehadiran, grafik nilai akademik, pelanggaran, hingga tagihan SPP anak secara realtime.</p>
                </div>
                {{-- Modul 5 --}}
                <div data-aos="fade-up" data-aos-delay="500" class="bg-gray-50 rounded-3xl p-8 border border-gray-100 hover:shadow-xl hover:border-blue-200 transition-all duration-300 group hover:-translate-y-2">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-[#2563eb] mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">Asrama / Pesantren</h4>
                    <p class="text-gray-600">Modul khusus mengelola asrama, daftar kamar, program tahfidz, catatan ibadah harian, perizinan pulang, dan buku pelanggaran.</p>
                </div>
                {{-- Modul 6 --}}
                <div data-aos="fade-up" data-aos-delay="600" class="bg-gray-50 rounded-3xl p-8 border border-gray-100 hover:shadow-xl hover:border-blue-200 transition-all duration-300 group hover:-translate-y-2">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-[#2563eb] mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">Dashboard Analytics</h4>
                    <p class="text-gray-600">Pantau performa sekolah, statistik kehadiran, laporan kas harian, dan mutasi data mutakhir hanya dari satu layar.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Harga Section --}}
    <section id="harga" class="py-24 bg-[#f8fafc]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-[#2563eb] font-bold tracking-wide uppercase text-sm mb-3">Paket Berlangganan</h2>
                <h3 class="font-heading text-4xl font-extrabold text-gray-900 mb-6">Harga Transparan, Sesuai Kebutuhan</h3>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                {{-- Paket 1 --}}
                <div data-aos="fade-up" data-aos-delay="100" class="bg-white rounded-3xl p-8 border border-gray-200 shadow-sm hover:shadow-xl transition-shadow duration-300">
                    <h4 class="text-xl font-bold text-gray-900 mb-2">Basic</h4>
                    <div class="text-4xl font-extrabold text-[#2563eb] mb-6">Rp500k<span class="text-lg text-gray-400 font-medium">/bln</span></div>
                    <ul class="space-y-4 mb-8 text-gray-600">
                        <li class="flex gap-3"><svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Hingga 500 Siswa</li>
                        <li class="flex gap-3"><svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Modul Akademik & Nilai</li>
                        <li class="flex gap-3"><svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Modul SPP Standard</li>
                    </ul>
                    <a href="#" class="block w-full py-3 px-4 bg-blue-50 text-[#2563eb] text-center rounded-xl font-bold hover:bg-blue-100 transition-colors">Pilih Paket</a>
                </div>
                {{-- Paket 2 --}}
                <div data-aos="fade-up" data-aos-delay="200" class="bg-gray-900 rounded-3xl p-8 border border-gray-800 shadow-xl transform md:-translate-y-4 relative hover:shadow-2xl transition-shadow duration-300">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-[#2563eb] text-white px-4 py-1 rounded-full text-sm font-bold tracking-wide">Paling Laris</div>
                    <h4 class="text-xl font-bold text-white mb-2">Pro / Premium</h4>
                    <div class="text-4xl font-extrabold text-[#38bdf8] mb-6">Rp1.5M<span class="text-lg text-gray-400 font-medium">/bln</span></div>
                    <ul class="space-y-4 mb-8 text-gray-300">
                        <li class="flex gap-3"><svg class="w-5 h-5 text-[#38bdf8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Unlimited Siswa</li>
                        <li class="flex gap-3"><svg class="w-5 h-5 text-[#38bdf8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Semua 11 Modul ERP</li>
                        <li class="flex gap-3"><svg class="w-5 h-5 text-[#38bdf8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Aplikasi Mobile (Android/iOS)</li>
                    </ul>
                    <a href="#" class="block w-full py-3 px-4 bg-[#2563eb] text-white text-center rounded-xl font-bold hover:bg-blue-700 transition-colors">Coba Gratis 14 Hari</a>
                </div>
                {{-- Paket 3 --}}
                <div data-aos="fade-up" data-aos-delay="300" class="bg-white rounded-3xl p-8 border border-gray-200 shadow-sm hover:shadow-xl transition-shadow duration-300">
                    <h4 class="text-xl font-bold text-gray-900 mb-2">Enterprise</h4>
                    <div class="text-4xl font-extrabold text-[#2563eb] mb-6">Custom</div>
                    <ul class="space-y-4 mb-8 text-gray-600">
                        <li class="flex gap-3"><svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Private Server Instalasi</li>
                        <li class="flex gap-3"><svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Custom Fitur & Integrasi</li>
                        <li class="flex gap-3"><svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Training On-Site</li>
                    </ul>
                    <a href="#" class="block w-full py-3 px-4 bg-blue-50 text-[#2563eb] text-center rounded-xl font-bold hover:bg-blue-100 transition-colors">Hubungi Sales</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimoni Section (Carousel/Slider) --}}
    <section id="testimoni" class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-[#2563eb] font-bold tracking-wide uppercase text-sm mb-3">Testimoni Klien</h2>
                <h3 class="font-heading text-4xl font-extrabold text-gray-900 mb-6">Apa Kata Sekolah yang Menggunakan iSCH?</h3>
            </div>

            {{-- Slider Container --}}
            <div class="relative max-w-6xl mx-auto" data-aos="fade-up" data-aos-delay="200">
                {{-- Scrollable wrapper with scroll-snap --}}
                <div class="flex overflow-x-auto snap-x snap-mandatory hide-scrollbar gap-6 pb-8 pt-4 px-4" style="scroll-behavior: smooth;">
                    
                    {{-- Testimoni 1 --}}
                    <div class="snap-center shrink-0 w-[320px] md:w-[400px] bg-white rounded-3xl p-8 border border-gray-100 shadow-lg shadow-gray-200/50 relative hover:shadow-xl transition-shadow duration-300">
                        <div class="text-[#2563eb] mb-6">
                            <svg class="w-10 h-10 opacity-40" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        </div>
                        <p class="text-gray-600 mb-8 italic">"Sistem iSCH sangat membantu dalam mengelola tagihan SPP bulanan. Laporannya transparan dan otomatis mengirim notifikasi ke WhatsApp orang tua siswa."</p>
                        <div class="flex items-center gap-4">
                            <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=dbeafe&color=2563eb" alt="Avatar" class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                            <div>
                                <h5 class="font-bold text-gray-900">Budi Santoso</h5>
                                <p class="text-sm text-gray-500">Bendahara SMAN 1 Harapan</p>
                            </div>
                        </div>
                    </div>

                    {{-- Testimoni 2 --}}
                    <div class="snap-center shrink-0 w-[320px] md:w-[400px] bg-gray-900 rounded-3xl p-8 border border-gray-800 shadow-xl relative hover:shadow-2xl transition-shadow duration-300">
                        <div class="text-[#38bdf8] mb-6">
                            <svg class="w-10 h-10 opacity-40" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        </div>
                        <p class="text-gray-300 mb-8 italic">"Modul Asrama sangat luar biasa. Kami bisa mencatat hafalan Al-Quran santri dan memantau kedisiplinan mereka secara realtime. Orang tua pun tenang."</p>
                        <div class="flex items-center gap-4">
                            <img src="https://ui-avatars.com/api/?name=Ust.+Ahmad&background=38bdf8&color=fff" alt="Avatar" class="w-12 h-12 rounded-full border-2 border-gray-800 shadow-sm">
                            <div>
                                <h5 class="font-bold text-white">Ust. Ahmad Ridwan</h5>
                                <p class="text-sm text-gray-400">Pengasuh Ponpes Al-Hidayah</p>
                            </div>
                        </div>
                    </div>

                    {{-- Testimoni 3 --}}
                    <div class="snap-center shrink-0 w-[320px] md:w-[400px] bg-white rounded-3xl p-8 border border-gray-100 shadow-lg shadow-gray-200/50 relative hover:shadow-xl transition-shadow duration-300">
                        <div class="text-[#2563eb] mb-6">
                            <svg class="w-10 h-10 opacity-40" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        </div>
                        <p class="text-gray-600 mb-8 italic">"Proses PPDB tahun ini jadi sangat ringan. Aplikasi Pendaftaran Online dari iSCH membuat rekapitulasi nilai dan seleksi pendaftar berjalan otomatis 100%."</p>
                        <div class="flex items-center gap-4">
                            <img src="https://ui-avatars.com/api/?name=Rini+Wulandari&background=e0f2fe&color=0284c7" alt="Avatar" class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                            <div>
                                <h5 class="font-bold text-gray-900">Rini Wulandari</h5>
                                <p class="text-sm text-gray-500">Panitia PPDB SMPN 2</p>
                            </div>
                        </div>
                    </div>

                    {{-- Testimoni 4 --}}
                    <div class="snap-center shrink-0 w-[320px] md:w-[400px] bg-white rounded-3xl p-8 border border-gray-100 shadow-lg shadow-gray-200/50 relative hover:shadow-xl transition-shadow duration-300">
                        <div class="text-[#2563eb] mb-6">
                            <svg class="w-10 h-10 opacity-40" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        </div>
                        <p class="text-gray-600 mb-8 italic">"Sebagai wali kelas, pekerjaan cetak rapor yang biasanya butuh waktu seminggu, kini selesai dalam hitungan jam karena semua nilai terintegrasi."</p>
                        <div class="flex items-center gap-4">
                            <img src="https://ui-avatars.com/api/?name=Dewi+Susanti&background=dcfce7&color=16a34a" alt="Avatar" class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                            <div>
                                <h5 class="font-bold text-gray-900">Dewi Susanti, S.Pd</h5>
                                <p class="text-sm text-gray-500">Wali Kelas SMK IT</p>
                            </div>
                        </div>
                    </div>

                </div>
                
                {{-- Decorative gradient to hide edges of slider --}}
                <div class="absolute top-0 right-0 w-24 h-full bg-gradient-to-l from-white to-transparent pointer-events-none hidden md:block z-10"></div>
                <div class="absolute top-0 left-0 w-24 h-full bg-gradient-to-r from-white to-transparent pointer-events-none hidden md:block z-10"></div>
            </div>
            
            {{-- Instruction Note --}}
            <div class="text-center mt-6" data-aos="fade-up" data-aos-delay="300">
                <span class="inline-flex items-center gap-2 text-sm text-gray-400 font-medium bg-gray-50 px-4 py-2 rounded-full border border-gray-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    Geser (Swipe) untuk melihat selengkapnya
                </span>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer id="kontak" class="bg-[#020617] pt-20 pb-10 border-t border-gray-800">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            <div class="grid md:grid-cols-4 gap-12 mb-16">
                <div class="md:col-span-2" data-aos="fade-right">
                    <div class="flex items-center gap-3 mb-6">
                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="Logo Sekolah"
                            class="w-12 h-12 object-contain drop-shadow-md"
                            onerror="this.onerror=null;this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/1/1e/Logo_Tut_Wuri_Handayani.svg/240px-Logo_Tut_Wuri_Handayani.svg.png';"
                        >
                        <span class="text-sm text-gray-300 font-medium uppercase tracking-wider">Sistem Informasi Sekolah</span>
                    </div>
                    <p class="text-gray-400 max-w-sm mb-6">Sistem Informasi Sekolah Terpadu #1 di Indonesia. Solusi digitalisasi administrasi untuk pendidikan yang lebih baik dan modern.</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-[#2563eb] hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-[#2563eb] hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    </div>
                </div>
                
                <div data-aos="fade-up" data-aos-delay="100">
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Produk</h4>
                    <ul class="space-y-4 text-gray-400">
                        <li><a href="#" class="hover:text-[#2563eb] transition-colors">Modul Akademik</a></li>
                        <li><a href="#" class="hover:text-[#2563eb] transition-colors">PPDB Online</a></li>
                        <li><a href="#" class="hover:text-[#2563eb] transition-colors">Keuangan & SPP</a></li>
                        <li><a href="#" class="hover:text-[#2563eb] transition-colors">Aplikasi Mobile Wali Murid</a></li>
                    </ul>
                </div>
                
                <div data-aos="fade-up" data-aos-delay="200" class="md:col-span-2 lg:col-span-1">
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Hubungi Kami</h4>
                    <ul class="space-y-4 text-gray-400">
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-[#2563eb] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg> Jakarta Selatan, Indonesia</li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-[#2563eb] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg> halo@isch.sch.id</li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-[#2563eb] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg> +62 811-2233-4455</li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-500" data-aos="fade-in" data-aos-delay="400">
                <p>&copy; {{ date('Y') }} iSCH Sistem Informasi Sekolah. Hak Cipta Dilindungi.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- AOS Animation Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            once: true, // Animasi hanya berjalan 1 kali saat di-scroll
            offset: 50, // Muncul sedikit lebih cepat
            easing: 'ease-out-cubic', // Efek lebih smooth
        });

        // Sticky & Blur Navbar on Scroll
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            const navContainer = document.getElementById('navbar-container');
            if (window.scrollY > 20) {
                navbar.classList.add('navbar-scrolled');
                navContainer.classList.remove('h-24');
                navContainer.classList.add('h-20');
            } else {
                navbar.classList.remove('navbar-scrolled');
                navContainer.classList.remove('h-20');
                navContainer.classList.add('h-24');
            }
        });

        // Parallax mouse effect on hero mockup
        const parallaxArea = document.getElementById('hero-parallax-area');
        const mockupWrapper = document.getElementById('hero-mockup-wrapper');
        if (parallaxArea && mockupWrapper) {
            parallaxArea.addEventListener('mousemove', function(e) {
                const rect = parallaxArea.getBoundingClientRect();
                const cx = rect.left + rect.width / 2;
                const cy = rect.top + rect.height / 2;
                const dx = (e.clientX - cx) / rect.width;
                const dy = (e.clientY - cy) / rect.height;
                const rotX = (-dy * 8).toFixed(2);
                const rotY = (dx * 10).toFixed(2);
                mockupWrapper.style.transform = `perspective(900px) rotateX(${rotX}deg) rotateY(${rotY}deg) scale(1.02)`;
            });
            parallaxArea.addEventListener('mouseleave', function() {
                mockupWrapper.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) scale(1)';
            });
        }
    </script>
    <!-- Floating WhatsApp Button -->
    <a
        href="https://wa.me/62895320066297"
        target="_blank"
        rel="noopener noreferrer"
        title="Chat via WhatsApp"
        class="fixed bottom-6 right-6 z-[999] w-14 h-14 bg-[#25D366] hover:bg-[#1da851] rounded-full shadow-xl shadow-green-500/40 flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-green-500/60"
        style="animation: wa-pulse 2.5s infinite;"
    >
        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    <style>
        @keyframes wa-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(37,211,102,0.5); }
            50% { box-shadow: 0 0 0 10px rgba(37,211,102,0); }
        }
    </style>
</body>
</html>