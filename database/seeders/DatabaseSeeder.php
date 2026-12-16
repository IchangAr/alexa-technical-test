<?php

namespace Database\Seeders;

use App\Models\DashboardRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 4 User sesuai tabel hak akses
        $users = [
            [
                'name' => 'User 1 Superadmin',
                'email' => 'superadmin@alexamedika.com',
                'password' => Hash::make('password123'),
                'can_view_charts' => true,
                'can_view_table' => true,
                'can_view_components' => true,
                'can_manage_users' => true,
                'office_access' => 'all',
            ],
            [
                'name' => 'User 2 Jakarta',
                'email' => 'user2@alexamedika.com',
                'password' => Hash::make('password123'),
                'can_view_charts' => true,
                'can_view_table' => false,
                'can_view_components' => false,
                'can_manage_users' => false,
                'office_access' => 'Jakarta',
            ],
            [
                'name' => 'User 3 Surabaya',
                'email' => 'user3@alexamedika.com',
                'password' => Hash::make('password123'),
                'can_view_charts' => false,
                'can_view_table' => true,
                'can_view_components' => false,
                'can_manage_users' => false,
                'office_access' => 'Surabaya',
            ],
            [
                'name' => 'User 4 Manager',
                'email' => 'user4@alexamedika.com',
                'password' => Hash::make('password123'),
                'can_view_charts' => true,
                'can_view_table' => true,
                'can_view_components' => true,
                'can_manage_users' => false,
                'office_access' => 'all',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // Dummy data untuk kantor Jakarta & Surabaya
        $records = [
            ['office' => 'Jakarta', 'department' => 'Poli Umum', 'patient_name' => 'Andi Pratama', 'amount' => 250000, 'record_date' => '2026-12-01', 'status' => 'Completed'],
            ['office' => 'Jakarta', 'department' => 'Poli Gigi', 'patient_name' => 'Siti Rahma', 'amount' => 450000, 'record_date' => '2026-12-02', 'status' => 'Completed'],
            ['office' => 'Jakarta', 'department' => 'Laboratorium', 'patient_name' => 'Budi Santoso', 'amount' => 600000, 'record_date' => '2026-12-03', 'status' => 'Pending'],
            ['office' => 'Jakarta', 'department' => 'Farmasi', 'patient_name' => 'Dewi Lestari', 'amount' => 180000, 'record_date' => '2026-12-04', 'status' => 'Completed'],
            ['office' => 'Jakarta', 'department' => 'Poli Umum', 'patient_name' => 'Rudi Hartono', 'amount' => 300000, 'record_date' => '2026-12-05', 'status' => 'Completed'],
            ['office' => 'Surabaya', 'department' => 'Poli Umum', 'patient_name' => 'Eko Prasetyo', 'amount' => 220000, 'record_date' => '2026-12-01', 'status' => 'Completed'],
            ['office' => 'Surabaya', 'department' => 'Poli Gigi', 'patient_name' => 'Rina Kusuma', 'amount' => 500000, 'record_date' => '2026-12-02', 'status' => 'Completed'],
            ['office' => 'Surabaya', 'department' => 'Laboratorium', 'patient_name' => 'Agus Wijaya', 'amount' => 750000, 'record_date' => '2026-12-03', 'status' => 'Completed'],
            ['office' => 'Surabaya', 'department' => 'Farmasi', 'patient_name' => 'Nadia Putri', 'amount' => 150000, 'record_date' => '2026-12-04', 'status' => 'Pending'],
            ['office' => 'Surabaya', 'department' => 'Poli Anak', 'patient_name' => 'Fajar Nugroho', 'amount' => 350000, 'record_date' => '2026-12-05', 'status' => 'Completed'],
        ];

        DB::statement("SELECT set_config('app.current_office', 'all', false)");

        foreach ($records as $record) {
            DashboardRecord::create($record);
        }
    }
}