<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Device;
use App\Models\RepairOrder;
use App\Models\RepairStatusLog;

class RepairOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $device = Device::where('serial_or_imei', 'DEMO-IMEI-001')->first();

        if (!$device) {
            $this->command->error('Device not defined');
            return;
        }

        $order = RepairOrder::firstOrCreate(
            ['device_id' => $device->id],
            [
                'problem_description' => 'الشاشة لا تستجيب للمس',
                'status'              => 'received',
                'received_at'         => now(),
                'expected_ready_at'   => now()->addDays(3),
            ]
        );

        $order->refresh();

        if ($order->repairStatusLogs()->count() <= 1) {
            foreach (['diagnosing'] as $status) {
                RepairStatusLog::create([
                    'repair_order_id'    => $order->id,
                    'status'             => $status,
                    'note'               => 'تحديث تجريبي',
                    'changed_by_user_id' => null,
                ]);
            }
        }

        $order->refresh();
        $this->command->info('رقم التتبع: ' . ($order->operation_number ?? '—'));
    }
}
