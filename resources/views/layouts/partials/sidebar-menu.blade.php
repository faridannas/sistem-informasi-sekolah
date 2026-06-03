{{-- Sidebar Navigation Menu --}}
{{-- Menu ditampilkan berdasarkan role user --}}

@php
    $user = auth()->user();
    $role = $user?->primary_role ?? 'guest';
    $currentRoute = request()->route()?->getName() ?? '';
@endphp

{{-- ====== SUPERADMIN & ADMIN ====== --}}
@if(in_array($role, ['superadmin', 'admin']))

    <x-sidebar-group label="Utama">
        <x-sidebar-item route="admin.dashboard" icon="chart-pie" label="Dashboard" :active="str_starts_with($currentRoute, 'admin.dashboard')"/>
    </x-sidebar-group>

    <x-sidebar-group label="Akademik">
        <x-sidebar-item route="admin.siswa.index" icon="users" label="Data Siswa" :active="str_starts_with($currentRoute, 'admin.siswa')"/>
        <x-sidebar-item route="admin.kelas.index" icon="office-building" label="Data Kelas" :active="str_starts_with($currentRoute, 'admin.kelas')"/>
        <x-sidebar-item route="admin.guru.index" icon="academic-cap" label="Data Guru" :active="str_starts_with($currentRoute, 'admin.guru')"/>
        <x-sidebar-item route="admin.mapel.index" icon="book-open" label="Mata Pelajaran" :active="str_starts_with($currentRoute, 'admin.mapel')"/>
        <x-sidebar-item route="admin.jadwal.index" icon="calendar" label="Jadwal" :active="str_starts_with($currentRoute, 'admin.jadwal')"/>
        <x-sidebar-item route="admin.absensi.index" icon="clipboard-check" label="Absensi" :active="str_starts_with($currentRoute, 'admin.absensi')"/>
        <x-sidebar-item route="admin.nilai.index" icon="star" label="Nilai" :active="str_starts_with($currentRoute, 'admin.nilai')"/>
        <x-sidebar-item route="admin.rapor.index" icon="document-text" label="Rapor" :active="str_starts_with($currentRoute, 'admin.rapor')"/>
    </x-sidebar-group>

    <x-sidebar-group label="Keuangan">
        <x-sidebar-item route="admin.tagihan.index" icon="receipt-tax" label="Tagihan SPP" :active="str_starts_with($currentRoute, 'admin.tagihan')"/>
        <x-sidebar-item route="admin.pembayaran.index" icon="cash" label="Pembayaran" :active="str_starts_with($currentRoute, 'admin.pembayaran')"/>
        <x-sidebar-item route="admin.laporan-keuangan.index" icon="chart-bar" label="Laporan Keuangan" :active="str_starts_with($currentRoute, 'admin.laporan-keuangan')"/>
    </x-sidebar-group>

    <x-sidebar-group label="PPDB">
        <x-sidebar-item route="admin.ppdb.index" icon="user-add" label="Pendaftaran" :active="str_starts_with($currentRoute, 'admin.ppdb')"/>
    </x-sidebar-group>

    <x-sidebar-group label="HRD & Kepegawaian">
        <x-sidebar-item route="admin.pegawai.index" icon="identification" label="Data Pegawai" :active="str_starts_with($currentRoute, 'admin.pegawai')"/>
        <x-sidebar-item route="admin.asrama.index" icon="home" label="Asrama" :active="str_starts_with($currentRoute, 'admin.asrama')"/>
        <x-sidebar-item route="admin.kesehatan.index" icon="heart" label="Kesehatan/UKS" :active="str_starts_with($currentRoute, 'admin.kesehatan')"/>
    </x-sidebar-group>

    @if($role === 'superadmin')
    <x-sidebar-group label="Pengaturan">
        <x-sidebar-item route="admin.users.index" icon="cog" label="Manajemen User" :active="str_starts_with($currentRoute, 'admin.users')"/>
        <x-sidebar-item route="admin.tahun-ajaran.index" icon="calendar" label="Tahun Ajaran" :active="str_starts_with($currentRoute, 'admin.tahun-ajaran')"/>
    </x-sidebar-group>
    @endif

{{-- ====== GURU & WALI KELAS ====== --}}
@elseif(in_array($role, ['guru', 'wali_kelas']))

    <x-sidebar-group label="Portal Guru">
        <x-sidebar-item route="guru.dashboard" icon="chart-pie" label="Dashboard" :active="str_starts_with($currentRoute, 'guru.dashboard')"/>
        <x-sidebar-item route="guru.jadwal" icon="calendar" label="Jadwal Mengajar" :active="str_starts_with($currentRoute, 'guru.jadwal')"/>
        <x-sidebar-item route="guru.absensi" icon="clipboard-check" label="Input Absensi" :active="str_starts_with($currentRoute, 'guru.absensi')"/>
        <x-sidebar-item route="guru.nilai" icon="star" label="Input Nilai" :active="str_starts_with($currentRoute, 'guru.nilai')"/>
        <x-sidebar-item route="guru.materi" icon="book-open" label="Materi & Tugas" :active="str_starts_with($currentRoute, 'guru.materi')"/>
        <x-sidebar-item route="guru.ujian" icon="pencil-alt" label="Ujian CBT" :active="str_starts_with($currentRoute, 'guru.ujian')"/>
    </x-sidebar-group>

    @if($role === 'wali_kelas')
    <x-sidebar-group label="Wali Kelas">
        <x-sidebar-item route="guru.rapor" icon="document-text" label="Rapor Kelas" :active="str_starts_with($currentRoute, 'guru.rapor')"/>
        <x-sidebar-item route="guru.siswa-kelas" icon="users" label="Daftar Siswa" :active="str_starts_with($currentRoute, 'guru.siswa-kelas')"/>
    </x-sidebar-group>
    @endif

{{-- ====== SISWA ====== --}}
@elseif($role === 'siswa')

    <x-sidebar-group label="Portal Siswa">
        <x-sidebar-item route="siswa.dashboard" icon="chart-pie" label="Dashboard" :active="str_starts_with($currentRoute, 'siswa.dashboard')"/>
        <x-sidebar-item route="siswa.jadwal" icon="calendar" label="Jadwal" :active="str_starts_with($currentRoute, 'siswa.jadwal')"/>
        <x-sidebar-item route="siswa.absensi" icon="clipboard-check" label="Absensi Saya" :active="str_starts_with($currentRoute, 'siswa.absensi')"/>
        <x-sidebar-item route="siswa.nilai" icon="star" label="Nilai" :active="str_starts_with($currentRoute, 'siswa.nilai')"/>
        <x-sidebar-item route="siswa.rapor" icon="document-text" label="Rapor" :active="str_starts_with($currentRoute, 'siswa.rapor')"/>
        <x-sidebar-item route="siswa.tugas" icon="pencil" label="Tugas" :active="str_starts_with($currentRoute, 'siswa.tugas')"/>
        <x-sidebar-item route="siswa.ujian" icon="pencil-alt" label="Ujian Online" :active="str_starts_with($currentRoute, 'siswa.ujian')"/>
        <x-sidebar-item route="siswa.tagihan" icon="receipt-tax" label="Tagihan SPP" :active="str_starts_with($currentRoute, 'siswa.tagihan')"/>
    </x-sidebar-group>

{{-- ====== ORANG TUA ====== --}}
@elseif($role === 'orang_tua')

    <x-sidebar-group label="Portal Orang Tua">
        <x-sidebar-item route="ortu.dashboard" icon="chart-pie" label="Dashboard" :active="str_starts_with($currentRoute, 'ortu.dashboard')"/>
        <x-sidebar-item route="ortu.absensi" icon="clipboard-check" label="Absensi Anak" :active="str_starts_with($currentRoute, 'ortu.absensi')"/>
        <x-sidebar-item route="ortu.nilai" icon="star" label="Nilai Anak" :active="str_starts_with($currentRoute, 'ortu.nilai')"/>
        <x-sidebar-item route="ortu.tagihan" icon="receipt-tax" label="Tagihan" :active="str_starts_with($currentRoute, 'ortu.tagihan')"/>
    </x-sidebar-group>

{{-- ====== KEUANGAN ====== --}}
@elseif($role === 'keuangan')

    <x-sidebar-group label="Portal Keuangan">
        <x-sidebar-item route="keuangan.dashboard" icon="chart-pie" label="Dashboard" :active="str_starts_with($currentRoute, 'keuangan.dashboard')"/>
        <x-sidebar-item route="keuangan.tagihan" icon="receipt-tax" label="Tagihan" :active="str_starts_with($currentRoute, 'keuangan.tagihan')"/>
        <x-sidebar-item route="keuangan.pembayaran" icon="cash" label="Pembayaran" :active="str_starts_with($currentRoute, 'keuangan.pembayaran')"/>
        <x-sidebar-item route="keuangan.payroll" icon="currency-dollar" label="Payroll" :active="str_starts_with($currentRoute, 'keuangan.payroll')"/>
        <x-sidebar-item route="keuangan.laporan" icon="chart-bar" label="Laporan" :active="str_starts_with($currentRoute, 'keuangan.laporan')"/>
    </x-sidebar-group>

{{-- ====== HRD ====== --}}
@elseif($role === 'hrd')

    <x-sidebar-group label="Portal HRD">
        <x-sidebar-item route="hrd.dashboard" icon="chart-pie" label="Dashboard" :active="str_starts_with($currentRoute, 'hrd.dashboard')"/>
        <x-sidebar-item route="hrd.pegawai" icon="identification" label="Data Pegawai" :active="str_starts_with($currentRoute, 'hrd.pegawai')"/>
        <x-sidebar-item route="hrd.absensi" icon="clipboard-check" label="Absensi Pegawai" :active="str_starts_with($currentRoute, 'hrd.absensi')"/>
        <x-sidebar-item route="hrd.cuti" icon="calendar" label="Cuti" :active="str_starts_with($currentRoute, 'hrd.cuti')"/>
        <x-sidebar-item route="hrd.payroll" icon="currency-dollar" label="Payroll" :active="str_starts_with($currentRoute, 'hrd.payroll')"/>
    </x-sidebar-group>

@endif
