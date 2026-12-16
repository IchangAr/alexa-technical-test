@extends('layouts.app')

@section('title', 'Tambah User - Alexa Medika')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Tambah User Baru</h1>
        <p class="text-sm text-slate-500 mt-1">Password akan otomatis di-hash menggunakan Argon2id.</p>
    </div>

    <x-card>
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            @include('users._form')
        </form>
    </x-card>
</div>
@endsection