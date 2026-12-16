<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboard_records', function (Blueprint $table) {
            $table->id();
            $table->string('office'); // 'Jakarta' atau 'Surabaya'
            $table->string('department');
            $table->string('patient_name');
            $table->integer('amount');
            $table->date('record_date');
            $table->string('status')->default('Completed');
            $table->timestamps();
        });

        // Aktifkan Row-Level Security (RLS) di PostgreSQL
        DB::statement('ALTER TABLE dashboard_records ENABLE ROW LEVEL SECURITY');
        DB::statement('ALTER TABLE dashboard_records FORCE ROW LEVEL SECURITY');

        // Policy SELECT: hanya tampilkan data sesuai kantor user yang sedang login
        DB::statement("
            CREATE POLICY office_isolation_select ON dashboard_records
            FOR SELECT
            USING (
                current_setting('app.current_office', true) = 'all'
                OR office = current_setting('app.current_office', true)
            )
        ");

        // Policy INSERT: izinkan insert data (untuk seeder/input)
        DB::statement("
            CREATE POLICY allow_insert_records ON dashboard_records
            FOR INSERT
            WITH CHECK (true)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_records');
    }
};