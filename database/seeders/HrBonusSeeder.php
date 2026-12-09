<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HrEmployee;
use App\Models\HrBonus;

class HrBonusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bonuses = [
            [
                'email'         => 'demo.hr.maintenance.manager@techfix.test',
                'title'         => 'مكافأة الأداء',
                'type'          => 'performance',
                'amount'        => 200000,
                'date'          => '2026-11-15',
            ],
            [
                'email'         => 'demo.hr.technician@techfix.test',
                'title'         => 'ساعات عمل إضافية',
                'type'          => 'overtime',
                'amount'        => 150000,
                'date'          => '2026-11-18',
            ],
            [
                'email'         => 'demo.hr.technician@techfix.test',
                'title'         => 'مكافأة الأداء',
                'type'          => 'performance',
                'amount'        => 100000,
                'date'          => '2026-11-25',
            ],
            [
                'email'         => 'demo.hr.receptionist@techfix.test',
                'title'         => 'مكافأة العطلة',
                'type'          => 'holiday',
                'amount'        => 75000,
                'date'          => '2026-11-20',
            ],
            [
                'email'         => 'demo.hr.reception.manager@techfix.test',
                'title'         => 'عمولة المبيعات',
                'type'          => 'commission',
                'amount'        => 125000,
                'date'          => '2026-11-28',
            ],
            [
                'email'         => 'demo.hr.stock.manager@techfix.test',
                'title'         => 'مكافأة جرد المخزون',
                'type'          => 'other',
                'amount'        => 100000,
                'date'          => '2026-11-27',
            ],
        ];

        foreach ($bonuses as $data) {
            $employee = HrEmployee::where('email', $data['email'])->first();

            if (!$employee) {
                $this->command->error('Employee not defined');
                continue;
            }

            HrBonus::whereDate('date', $data['date'])->firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'title'       => $data['title'],
                    'type'        => $data['type'],
                ],
                [
                    'date'   => $data['date'],
                    'amount' => $data['amount'],
                    'notes'  => 'بيانات تجريبية',
                ]
            );
        }
    }
}
