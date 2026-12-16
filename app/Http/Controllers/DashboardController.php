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
            $byDepartment = $records->groupBy('department')->map(fn ($items) => $items->sum('amount'));
            $byOffice = $records->groupBy('office')->map(fn ($items) => $items->count());

            $chartData = [
                'deptLabels' => $byDepartment->keys()->values(),
                'deptTotals' => $byDepartment->values(),
                'officeLabels' => $byOffice->keys()->values(),
                'officeCounts' => $byOffice->values(),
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