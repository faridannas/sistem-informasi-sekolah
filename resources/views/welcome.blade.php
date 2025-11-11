@extends('layouts.app')

@section('content')

    <style>
        /* Gaya khusus untuk memastikan font yang bersih dan latar belakang yang minimalis */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            background-color: #f5f5f7; /* Hampir putih, seperti latar belakang Apple */
        }
        .apple-nav {
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.8); /* Efek blur transparan seperti di macOS/iOS */
        }
        .cta-button {
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06);
        }
        .cta-button:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }
    </style>

    <header class="fixed top-0 left-0 right-0 z-10 apple-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="text-xl font-bold tracking-tight text-gray-900">Notes App</a>

            @if (Route::has('login'))
                <nav class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-3 py-1 text-sm font-medium text-white bg-indigo-600 rounded-full hover:bg-indigo-700 cta-button">
                                Sign Up
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <main class="min-h-screen pt-16 flex flex-col items-center justify-center text-center bg-gray-50">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <h1 class="text-6xl sm:text-7xl lg:text-8xl font-extrabold tracking-tight text-gray-900 leading-tight">
                <span class="block">Pikiranmu.</span>
                <span class="block text-indigo-600">Terorganisir Sempurna.</span>
            </h1>

            <p class="mt-8 max-w-2xl mx-auto text-xl text-gray-600">
                Catatan yang ringkas, terhubung di semua perangkatmu, dan didesain untuk fokus. Ini adalah cara baru untuk menyimpan dan memikirkan ide-idemu.
            </p>

            <div class="mt-10 flex justify-center space-x-4">
                <a href="{{ route('register') }}" class="px-8 py-3 text-lg font-semibold text-white bg-gray-900 rounded-full hover:bg-black cta-button shadow-indigo-500/50">
                    Mulai Sekarang, Gratis
                </a>
                <a href="#features" class="px-8 py-3 text-lg font-semibold text-gray-900 bg-white rounded-full hover:bg-gray-100 ring-1 ring-gray-300 cta-button">
                    Pelajari Fitur
                </a>
            </div>
        </div>

        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 mb-20">
            <div class="bg-white rounded-2xl p-6 md:p-12 lg:p-20 shadow-2xl shadow-indigo-200/50 border border-gray-100">
                <div class="flex flex-col space-y-4 text-left">
                    <div class="text-xs font-semibold uppercase text-indigo-600">Notes App</div>
                    <div class="h-2 bg-gray-100 rounded"></div>
                    <div class="h-4 bg-gray-900 rounded-lg w-2/3"></div>
                    <div class="h-3 bg-gray-200 rounded w-full"></div>
                    <div class="h-3 bg-gray-200 rounded w-11/12"></div>
                    <div class="h-3 bg-gray-200 rounded w-full"></div>
                    <div class="h-3 bg-gray-200 rounded w-3/4"></div>
                    <div class="h-2 bg-gray-100 rounded mt-8"></div>
                    <div class="h-4 bg-gray-900 rounded-lg w-1/2"></div>
                    <div class="h-3 bg-gray-200 rounded w-full"></div>
                    <div class="h-3 bg-gray-200 rounded w-4/5"></div>
                </div>
            </div>
        </div>
    </main>

    ---

    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-extrabold tracking-tight text-center text-gray-900 sm:text-5xl">
                Didesain untuk Fokus.
            </h2>
            <p class="mt-4 text-xl text-center text-gray-500">
                Setiap fitur dibuat untuk kesederhanaan dan kecepatan.
            </p>

            <div class="mt-16 grid grid-cols-1 gap-12 sm:grid-cols-2 lg:grid-cols-3">
                <div class="text-center p-6 border border-gray-100 rounded-lg transition-shadow hover:shadow-lg">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-full bg-indigo-100 text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-xl font-semibold text-gray-900">Sinkronisasi Awan Instan</h3>
                    <p class="mt-2 text-base text-gray-500">
                        Catatanmu selalu terbarui, di manapun kamu berada. Mulai di desktop, lanjutkan di ponsel.
                    </p>
                </div>

                <div class="text-center p-6 border border-gray-100 rounded-lg transition-shadow hover:shadow-lg">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-full bg-indigo-100 text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.862 4.487z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-xl font-semibold text-gray-900">Antarmuka Tanpa Gangguan</h3>
                    <p class="mt-2 text-base text-gray-500">
                        Desain yang bersih menghilangkan kekacauan, memungkinkanmu fokus sepenuhnya pada apa yang sedang kamu tulis.
                    </p>
                </div>

                <div class="text-center p-6 border border-gray-100 rounded-lg transition-shadow hover:shadow-lg">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-full bg-indigo-100 text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-6 3.75h18a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 14.25v-1.5" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-xl font-semibold text-gray-900">Privasi di Atas Segalanya</h3>
                    <p class="mt-2 text-base text-gray-500">
                        Catatanmu aman dan pribadi. Kami menggunakan enkripsi standar industri untuk melindungi ide-idemu.
                    </p>
                </div>
            </div>
        </div>
    </section>

    ---

    <section class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">
                Siap mencatat lebih baik?
            </h2>
            <div class="mt-8 flex justify-center">
                <a href="{{ route('register') }}" class="px-10 py-4 text-xl font-semibold text-white bg-indigo-600 rounded-full hover:bg-indigo-700 cta-button shadow-indigo-500/50">
                    Coba Gratis
                </a>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} Notes App. All rights reserved.</p>
            <div class="mt-4 sm:mt-0 flex space-x-4">
                <a href="#" class="hover:text-gray-900">Ketentuan</a>
                <a href="#" class="hover:text-gray-900">Privasi</a>
                <a href="#" class="hover:text-gray-900">Kontak</a>
            </div>
        </div>
    </footer>

@endsection