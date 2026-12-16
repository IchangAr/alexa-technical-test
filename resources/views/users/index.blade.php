@extends('layouts.app')

@section('title', 'User Management - Alexa Medika')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">User Management</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola akun pengguna, hak akses fitur, dan isolasi kantor (RLS).</p>
    </div>

    <a href="{{ route('users.create') }}">
        <x-button variant="primary">+ Tambah User</x-button>
    </a>
</div>

@if (session('success'))
    <x-alert type="success" class="mb-6">{{ session('success') }}</x-alert>
@endif

@if (session('error'))
    <x-alert type="error" class="mb-6">{{ session('error') }}</x-alert>
@endif

<x-card>
    <x-table>
        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-3">Pengguna</th>
                <th class="px-4 py-3">Akses Kantor (RLS)</th>
                <th class="px-4 py-3">Hak Akses Fitur</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 bg-white">
            @foreach ($users as $user)
                <tr>
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-800">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <x-badge :variant="$user->office_access === 'all' ? 'success' : 'info'">
                            {{ strtoupper($user->office_access) }}
                        </x-badge>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1.5">
                            @if ($user->can_view_charts)
                                <x-badge variant="neutral">Charts</x-badge>
                            @endif
                            @if ($user->can_view_table)
                                <x-badge variant="neutral">Data Table</x-badge>
                            @endif
                            @if ($user->can_view_components)
                                <x-badge variant="neutral">Components</x-badge>
                            @endif
                            @if ($user->can_manage_users)
                                <x-badge variant="warning">Manage Users</x-badge>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('users.edit', $user) }}">
                                <x-button variant="secondary">Edit</x-button>
                            </a>

                            @if (auth()->id() !== $user->id)
                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger">Hapus</x-button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-table>
</x-card>
@endsection