<?php

use App\Livewire\Admin\Dashboard;
use Illuminate\Support\Facades\Route;

// ===== LANDING PAGE =====
Route::get('/', function () {
    return view('welcome');
});

// ===== AUTHENTICATED ROUTES =====
Route::middleware(['auth'])->group(function () {

    // Generic dashboard (redirect ke role-specific)
    Route::get('/dashboard', function () {
        return redirect(auth()->user()->dashboard_route);
    })->name('dashboard');

    // Dummy component untuk route yang belum dibangun
    $dummy = function() { 
        return view('layouts.app')->with('slot', '
            <div class="empty-state">
                <span class="text-6xl mb-4">🚧</span>
                <h3 class="empty-title">Under Construction</h3>
                <p class="empty-desc">Modul ini sedang dalam tahap pengembangan. Silakan kembali lagi nanti.</p>
            </div>
        '); 
    };

    // ====================================================
    // ADMIN & SUPERADMIN ROUTES
    // ====================================================
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['role:superadmin|admin'])
        ->group(function () use ($dummy) {

            // Dashboard
            Route::get('/dashboard', Dashboard::class)->name('dashboard');

            // Data Siswa (SUDAH DIBUAT)
            Route::get('/siswa', \App\Livewire\Admin\Siswa\Index::class)->name('siswa.index');
            Route::get('/siswa/tambah', \App\Livewire\Admin\Siswa\Create::class)->name('siswa.create');
            Route::get('/siswa/{student}', \App\Livewire\Admin\Siswa\Show::class)->name('siswa.show');
            Route::get('/siswa/{student}/edit', \App\Livewire\Admin\Siswa\Edit::class)->name('siswa.edit');

            // Data Kelas
            Route::get('/kelas', \App\Livewire\Admin\Kelas\Index::class)->name('kelas.index');

            // Data Guru
            Route::get('/guru', \App\Livewire\Admin\Guru\Index::class)->name('guru.index');

            // Mata Pelajaran
            Route::get('/mata-pelajaran', \App\Livewire\Admin\Mapel\Index::class)->name('mapel.index');

            // Jadwal
            Route::get('/jadwal', \App\Livewire\Admin\Jadwal\Index::class)->name('jadwal.index');

            // Absensi
            Route::get('/absensi', \App\Livewire\Admin\Absensi\Index::class)->name('absensi.index');

            // Nilai & Rapor
            Route::get('/nilai', \App\Livewire\Admin\Nilai\Index::class)->name('nilai.index');
            Route::get('/rapor', \App\Livewire\Admin\Rapor\Index::class)->name('rapor.index');

            // Keuangan
            Route::get('/tagihan', \App\Livewire\Admin\Keuangan\Index::class)->name('tagihan.index');
            Route::get('/pembayaran', \App\Livewire\Admin\Keuangan\Pembayaran::class)->name('pembayaran.index');
            Route::get('/laporan-keuangan', \App\Livewire\Admin\Keuangan\Laporan::class)->name('laporan-keuangan.index');

            // PPDB
            Route::get('/ppdb', \App\Livewire\Admin\Ppdb\Index::class)->name('ppdb.index');

            // HRD
            Route::get('/pegawai', \App\Livewire\Admin\Pegawai\Index::class)->name('pegawai.index');

            // Asrama
            Route::get('/asrama', \App\Livewire\Admin\Asrama\Index::class)->name('asrama.index');

            // Kesehatan
            Route::get('/kesehatan', \App\Livewire\Admin\Kesehatan\Index::class)->name('kesehatan.index');

            // Superadmin only
            Route::middleware(['role:superadmin'])->group(function () {
                Route::get('/users', \App\Livewire\Admin\Users\Index::class)->name('users.index');
                Route::get('/tahun-ajaran', \App\Livewire\Admin\TahunAjaran\Index::class)->name('tahun-ajaran.index');
            });
        });

    // ====================================================
    // PORTAL GURU
    // ====================================================
    Route::prefix('guru')
        ->name('guru.')
        ->middleware(['role:guru|wali_kelas'])
        ->group(function () {
            Route::get('/dashboard', \App\Livewire\Guru\Dashboard::class)->name('dashboard');
            Route::get('/jadwal', \App\Livewire\Admin\Jadwal\Index::class)->name('jadwal');
            Route::get('/absensi', \App\Livewire\Admin\Absensi\Index::class)->name('absensi');
            Route::get('/nilai', \App\Livewire\Admin\Nilai\Index::class)->name('nilai');
            Route::get('/materi', \App\Livewire\Admin\Mapel\Index::class)->name('materi');
            Route::get('/ujian', \App\Livewire\Admin\Jadwal\Index::class)->name('ujian');
            Route::get('/rapor', \App\Livewire\Admin\Rapor\Index::class)->name('rapor');
            Route::get('/siswa-kelas', \App\Livewire\Admin\Siswa\Index::class)->name('siswa-kelas');
        });

    // ====================================================
    // PORTAL SISWA
    // ====================================================
    Route::prefix('siswa')
        ->name('siswa.')
        ->middleware(['role:siswa'])
        ->group(function () {
            Route::get('/dashboard', \App\Livewire\Siswa\Dashboard::class)->name('dashboard');
            Route::get('/jadwal', \App\Livewire\Admin\Jadwal\Index::class)->name('jadwal'); // Jadwal is read-only anyway
            Route::get('/absensi', \App\Livewire\Siswa\Absensi::class)->name('absensi');
            Route::get('/nilai', \App\Livewire\Siswa\Nilai::class)->name('nilai');
            Route::get('/rapor', \App\Livewire\Siswa\Rapor::class)->name('rapor');
            Route::get('/tugas', \App\Livewire\Siswa\Nilai::class)->name('tugas');
            Route::get('/ujian', \App\Livewire\Admin\Jadwal\Index::class)->name('ujian');
            Route::get('/tagihan', \App\Livewire\Siswa\Tagihan::class)->name('tagihan');
        });

    // ====================================================
    // PORTAL ORANG TUA
    // ====================================================
    Route::prefix('ortu')
        ->name('ortu.')
        ->middleware(['role:orang_tua'])
        ->group(function () {
            Route::get('/dashboard', \App\Livewire\Ortu\Dashboard::class)->name('dashboard');
            Route::get('/jadwal', \App\Livewire\Admin\Jadwal\Index::class)->name('jadwal');
            Route::get('/absensi', \App\Livewire\Siswa\Absensi::class)->name('absensi');
            Route::get('/nilai', \App\Livewire\Siswa\Nilai::class)->name('nilai');
            Route::get('/rapor', \App\Livewire\Siswa\Rapor::class)->name('rapor');
            Route::get('/tagihan', \App\Livewire\Siswa\Tagihan::class)->name('tagihan');
        });

    // ====================================================
    // PORTAL KEUANGAN
    // ====================================================
    Route::prefix('keuangan')
        ->name('keuangan.')
        ->middleware(['role:keuangan|superadmin'])
        ->group(function () {
            Route::get('/dashboard', \App\Livewire\Finance\Dashboard::class)->name('dashboard');
            Route::get('/tagihan', \App\Livewire\Admin\Keuangan\Index::class)->name('tagihan');
            Route::get('/pembayaran', \App\Livewire\Admin\Keuangan\Pembayaran::class)->name('pembayaran');
            Route::get('/payroll', \App\Livewire\Admin\Keuangan\Laporan::class)->name('payroll');
            Route::get('/laporan', \App\Livewire\Admin\Keuangan\Laporan::class)->name('laporan');
        });

    // ====================================================
    // PORTAL HRD
    // ====================================================
    Route::prefix('hrd')
        ->name('hrd.')
        ->middleware(['role:hrd|superadmin'])
        ->group(function () {
            Route::get('/dashboard', \App\Livewire\Hrd\Dashboard::class)->name('dashboard');
            Route::get('/pegawai', \App\Livewire\Admin\Pegawai\Index::class)->name('pegawai');
            Route::get('/absensi', \App\Livewire\Admin\Absensi\Index::class)->name('absensi');
            Route::get('/cuti', \App\Livewire\Admin\Pegawai\Index::class)->name('cuti');
            Route::get('/payroll', \App\Livewire\Admin\Keuangan\Laporan::class)->name('payroll');
        });
});

// ===== AUTH ROUTES (Breeze/Fortify) =====
require __DIR__ . '/auth.php';
