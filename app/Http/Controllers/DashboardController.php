<?php

namespace App\Http\Controllers;

use App\Models\DashboardRecord;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user->can_view_charts && ! $user->can_view_table) {
            abort(403, 'Anda tidak memiliki akses ke fitur Dashboard.');
        }

        // PostgreSQL RLS otomatis memfilter baris data sesuai app.current_office
        $records = DashboardRecord::orderBy('record_date', 'desc')->get();

        // Enforce di server: data chart hanya diproses jika user punya akses charts
        $chartData = null;
        if ($user->can_view_charts) {
            $officeColors = [
                'Jakarta' => '#0d9488',  // Teal
                'Surabaya' => '#0284c7', // Biru
            ];

            $departments = $records->pluck('department')->unique()->values();
            $deptDatasets = [];

            foreach (['Jakarta', 'Surabaya'] as $office) {
                $officeRecords = $records->where('office', $office);
                if ($officeRecords->isNotEmpty()) {
                    $deptDatasets[] = [
                        'label' => $office,
                        'data' => $departments->map(
                            fn ($dept) => $officeRecords->where('department', $dept)->sum('amount')
                        )->values(),
                        'backgroundColor' => $officeColors[$office],
                        'borderRadius' => 6,
                    ];
                }
            }

            $byOffice = $records->groupBy('office')->map(fn ($items) => $items->count());
            $officeLabels = $byOffice->keys()->values();

            $chartData = [
                'deptLabels' => $departments,
                'deptDatasets' => $deptDatasets,
                'officeLabels' => $officeLabels,
                'officeCounts' => $byOffice->values(),
                'officeColors' => $officeLabels->map(fn ($office) => $officeColors[$office] ?? '#64748b')->values(),
                'totalRevenue' => $records->sum('amount'),
                'totalTransactions' => $records->count(),
            ];
        }

        // Enforce di server: data tabel hanya dikirim jika user punya akses table
        $tableRecords = $user->can_view_table ? $records : collect();

        return view('dashboard', [
            'chartData' => $chartData,
            'tableRecords' => $tableRecords,
        ]);
    }
}