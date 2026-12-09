<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('hr_departments', function (Blueprint $table) {
            $table->foreignId('manager_id')
            ->nullable()
            ->after('status')
            ->constrained('hr_employees')->nullOnDelete();        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hr_departments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('manager_id');
        });
    }
};
