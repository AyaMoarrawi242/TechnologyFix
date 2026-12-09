<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HrEmployee;
use App\Models\HrDeducation;

class HrDeducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $deducations = [
            [
                'email'         => 'demo.hr.technician@techfix.test',
                'title'         => 'خصم تأخير',
                'type'          => 'late',
                'amount'        => 25000,
                'date'          => '2026-11-05',
            ],
            [
                'email'         => 'demo.hr.technician.two@techfix.test',
                'title'         => 'خصم غياب',
                'type'          => 'absence',
                'amount'        => 50000,
                'date'          => '2026-11-07',
            ],
            [
                'email'         => 'demo.hr.receptionist@techfix.test',
                'title'         => 'قسط سلفة',
                'type'          => 'loan',
                'amount'        => 100000,
                'date'          => '2026-11-25',
            ],
            [
                'email'         => 'demo.hr.stock.manager@techfix.test',
                'title'         => 'خصم إداري',
                'type'          => 'penalty',
                'amount'        => 30000,
                'date'          => '2026-11-12',
            ],
            [
                'email'         => 'demo.hr.maintenance.manager@techfix.test',
                'title'         => 'ضريبة',
                'type'          => 'tax',
                'amount'        => 50000,
                'date'          => '2026-11-30',
            ],
            [
                'email'         => 'demo.hr.reception.manager@techfix.test',
                'title'         => 'خصم آخر',
                'type'          => 'other',
                'amount'        => 20000,
                'date'          => '2026-11-22',
            ],
        ];

        foreach ($deducations as $data) {
            $employee = HrEmployee::where('email', $data['email'])->first();

            if (!$employee) {
                $this->command->error('Employee not defined');
                continue;
            }

            HrDeducation::whereDate('date', $data['date'])->firstOrCreate(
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
