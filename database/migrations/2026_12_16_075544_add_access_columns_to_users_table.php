<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('can_view_charts')->default(false);
            $table->boolean('can_view_table')->default(false);
            $table->boolean('can_view_components')->default(false);
            $table->boolean('can_manage_users')->default(false);
            $table->string('office_access')->default('Jakarta'); // 'all', 'Jakarta', atau 'Surabaya'
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'can_view_charts',
                'can_view_table',
                'can_view_components',
                'can_manage_users',
                'office_access',
            ]);
        });
    }
};