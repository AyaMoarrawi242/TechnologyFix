<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // تحقق من البيانات قبل إنشاء القيود كي لا نفقد أي سجلات موجودة.
        foreach (['hr_employees' => 'user_id', 'devices' => 'serial_or_imei'] as $table => $column) {
            if (DB::table($table)->whereNotNull($column)
                ->groupBy($column)->havingRaw('COUNT(*) > 1')->exists()) {
                throw new \RuntimeException("Resolve duplicate values in {$table}.{$column} before migrating.");
            }
        }

        Schema::table('hr_employees', function (Blueprint $table) {
            $table->unique('user_id');
        });

        Schema::table('devices', function (Blueprint $table) {
            $table->unique('serial_or_imei');
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropUnique(['serial_or_imei']);
        });

        Schema::table('hr_employees', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });
    }
};
