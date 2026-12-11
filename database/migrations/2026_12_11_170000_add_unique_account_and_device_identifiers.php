<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
