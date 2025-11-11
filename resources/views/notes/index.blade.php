@extends('layouts.app')

@section('title', 'Notes - Livewire')
@section('content')

<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

<!-- Header Utama -->
<header class="mb-8">
    <!-- Judul menggunakan font tebal (extrabold) dan border pemisah -->
    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl border-b pb-4">
        <span class="text-indigo-600">Ini Notes</span> Livewire Dashboard
    </h1>
    <!-- Deskripsi di bawah judul -->
    <p class="mt-2 text-lg text-gray-500">Daftar semua catatan dan pendataan penting Anda.</p>
</header>

<!-- Komponen Livewire -->
<!-- Ini akan memuat daftar kartu catatan yang telah dihias Tailwind -->
@livewire('notes.list-notes')

</div>
@endsection