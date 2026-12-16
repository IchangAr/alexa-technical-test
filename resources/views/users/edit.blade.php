@extends('layouts.app')

@section('title', 'Edit User - Alexa Medika')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Edit User: {{ $user->name }}</h1>
        <p class="text-sm text-slate-500 mt-1">Ubah profil, cabang kantor RLS, atau hak akses halaman.</p>
    </div>

    @if (session('error'))
        <x-alert type="error" class="mb-4">{{ session('error') }}</x-alert>
    @endif

    <x-card>
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('users._form')
        </form>
    </x-card>
</div>
@endsection