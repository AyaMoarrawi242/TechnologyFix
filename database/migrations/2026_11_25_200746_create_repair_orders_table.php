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
        Schema::create('repair_orders', function (Blueprint $table) {
            $table->id();
            $table->string('operation_number')->nullable()->unique();
            $table->foreignId('device_id')->constrained('devices')->cascadeOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained('hr_employees')->nullOnDelete();
            $table->text('problem_description')->nullable();
            $table->text('diagnosis_notes')->nullable();
            $table->text('work_notes')->nullable();
            $table->enum(
                'status',
                [
                    'received',
                    'diagnosing',
                    'waiting_parts',
                    'repairing',
                    'ready',
                    'delivered' ,
                    'cancelled' ,
                ]
            )->default('received');
            $table->timestamp('expected_ready_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repair_orders');
    }
};
