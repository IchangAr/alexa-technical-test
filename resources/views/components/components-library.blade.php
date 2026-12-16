@extends('layouts.app')

@section('title', 'Component Library - Alexa Medika')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Component Library</h1>
    <p class="text-sm text-slate-500 mt-1">Dokumentasi komponen Blade reusable yang digunakan di seluruh aplikasi Alexa Medika.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Buttons -->
    <x-card title="Buttons (<x-button>)" subtitle="Komponen tombol untuk aksi utama, sekunder, dan hapus data.">
        <div class="flex flex-wrap gap-3">
            <x-button variant="primary">Primary Button</x-button>
            <x-button variant="secondary">Secondary Button</x-button>
            <x-button variant="danger">Danger Button</x-button>
        </div>
    </x-card>

    <!-- Badges -->
    <x-card title="Badges (<x-badge>)" subtitle="Label status transaksi, peran pengguna, dan cabang kantor.">
        <div class="flex flex-wrap gap-3">
            <x-badge variant="success">Completed / Active</x-badge>
            <x-badge variant="warning">Pending</x-badge>
            <x-badge variant="info">Jakarta / Surabaya</x-badge>
            <x-badge variant="neutral">Default</x-badge>
        </div>
    </x-card>

    <!-- Form Inputs -->
    <x-card title="Form Input (<x-input>)" subtitle="Input teks standar dengan label dan indikator wajib isi.">
        <div class="space-y-3">
            <x-input name="demo_name" label="Nama Lengkap" placeholder="Masukkan nama pengguna..." :required="true" />
            <x-input name="demo_email" type="email" label="Alamat Email" placeholder="nama@alexamedika.com" />
        </div>
    </x-card>

    <!-- Alerts -->
    <x-card title="Alerts (<x-alert>)" subtitle="Notifikasi umpan balik sistem untuk pengguna.">
        <div class="space-y-3">
            <x-alert type="success">Data pengguna berhasil disimpan ke database.</x-alert>
            <x-alert type="error">Terjadi kesalahan atau akses tidak diizinkan.</x-alert>
            <x-alert type="info">Data difilter otomatis berdasarkan PostgreSQL Row-Level Security.</x-alert>
        </div>
    </x-card>

    <!-- Data Table -->
    <x-card title="Data Table (<x-table>)" subtitle="Tabel responsif untuk menampilkan rekam medis dan daftar pengguna." class="md:col-span-2">
        <x-table>
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Cabang</th>
                    <th class="px-4 py-3">Poli / Departemen</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                <tr>
                    <td class="px-4 py-3 font-medium">Jakarta</td>
                    <td class="px-4 py-3">Poli Umum</td>
                    <td class="px-4 py-3"><x-badge variant="success">Completed</x-badge></td>
                </tr>
                <tr>
                    <td class="px-4 py-3 font-medium">Surabaya</td>
                    <td class="px-4 py-3">Laboratorium</td>
                    <td class="px-4 py-3"><x-badge variant="warning">Pending</x-badge></td>
                </tr>
            </tbody>
        </x-table>
    </x-card>
</div>
@endsection