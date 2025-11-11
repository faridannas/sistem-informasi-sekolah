@extends('layouts.app')

@section('title', 'Create Notes')

@section('content')
<div class="py-10 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-6">Buat Catatan Baru</h2>
        
        @livewire('notes.create-notes')
        
    </div>
</div>
@endsection