@extends('layouts.app')

@section('title', 'Dashboard - Alexa Medika')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Dashboard Operasional</h1>
        <p class="text-sm text-slate-500 mt-1">
            Menampilkan data cabang:
            <span class="font-semibold text-teal-700 uppercase">{{ auth()->user()->office_access }}</span>
        </p>
    </div>

    <x-alert type="info" class="py-2 px-3 text-xs">
        PostgreSQL Row-Level Security (RLS) Aktif
    </x-alert>
</div>

@if ($chartData)
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <x-card>
            <p class="text-xs font-medium text-slate-500 uppercase">Total Pendapatan (Sesuai Hak Akses)</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">
                Rp {{ number_format($chartData['totalRevenue'], 0, ',', '.') }}
            </p>
        </x-card>
        <x-card>
            <p class="text-xs font-medium text-slate-500 uppercase">Total Kunjungan / Transaksi</p>
            <p class="text-2xl font-bold text-teal-700 mt-1">
                {{ $chartData['totalTransactions'] }} Rekam Medis
            </p>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <x-card title="Pendapatan per Poli / Departemen" subtitle="Akumulasi biaya layanan (IDR)" class="lg:col-span-2">
            <div class="h-64">
                <canvas id="departmentChart"></canvas>
            </div>
        </x-card>

        <x-card title="Distribusi per Cabang" subtitle="Jumlah transaksi berdasarkan kantor">
            <div class="h-64 flex items-center justify-center">
                <canvas id="officeChart"></canvas>
            </div>
        </x-card>
    </div>
@endif

@if (auth()->user()->can_view_table)
    <x-card title="Data Transaksi Layanan Medis" subtitle="Data ditarik langsung menggunakan policy RLS PostgreSQL.">
        <x-table>
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Cabang</th>
                    <th class="px-4 py-3">Pasien</th>
                    <th class="px-4 py-3">Poli / Departemen</th>
                    <th class="px-4 py-3">Biaya</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse ($tableRecords as $record)
                    <tr>
                        <td class="px-4 py-3 text-slate-600">{{ $record->record_date }}</td>
                        <td class="px-4 py-3">
                            <x-badge variant="info">{{ $record->office }}</x-badge>
                        </td>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $record->patient_name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $record->department }}</td>
                        <td class="px-4 py-3 font-medium text-slate-800">
                            Rp {{ number_format($record->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            <x-badge :variant="$record->status === 'Completed' ? 'success' : 'warning'">
                                {{ $record->status }}
                            </x-badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">Tidak ada data tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </x-card>
@endif

@if ($chartData)
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('departmentChart'), {
            type: 'bar',
            data: {
                labels: @json($chartData['deptLabels']),
                datasets: @json($chartData['deptDatasets'])
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        new Chart(document.getElementById('officeChart'), {
            type: 'doughnut',
            data: {
                labels: @json($chartData['officeLabels']),
                datasets: [{
                    data: @json($chartData['officeCounts']),
                    backgroundColor: @json($chartData['officeColors'])
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
@endif
@endsection