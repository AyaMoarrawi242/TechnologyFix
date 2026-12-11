<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HrEmployee;
use App\Models\HrPayroll;

class HrPayrollSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payrolls = [
            [
                'email'         => 'demo.hr.maintenance.manager@techfix.test',
                'status'        => 'paid',
                'paid_at'       => '2026-12-01 10:00:00',
            ],
            [
                'email'         => 'demo.hr.technician@techfix.test',
                'status'        => 'paid',
                'paid_at'       => '2026-12-01 10:00:00',
            ],
            [
                'email'         => 'demo.hr.technician.two@techfix.test',
                'status'        => 'paid',
                'paid_at'       => '2026-12-01 10:00:00',
            ],
            [
                'email'         => 'demo.hr.reception.manager@techfix.test',
                'status'        => 'paid',
                'paid_at'       => '2026-12-01 10:00:00',
            ],
            [
                'email'         => 'demo.hr.receptionist@techfix.test',
                'status'        => 'draft',
                'paid_at'       => null,
            ],
            [
                'email'         => 'demo.hr.stock.manager@techfix.test',
                'status'        => 'draft',
                'paid_at'       => null,
            ],
        ];

        $year = 2026;
        $month = 11;

        foreach ($payrolls as $data) {
            $employee = HrEmployee::where('email', $data['email'])->first();

            if (!$employee) {
                $this->command->error('Employee not defined');
                continue;
            }

            $totals = HrPayroll::totalsFor($employee, $year, $month);

            HrPayroll::firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'year'        => $year,
                    'month'       => $month,
                ],
                array_merge($totals, [
                    'status'  => $data['status'],
                    'paid_at' => $data['paid_at'],
                    'notes'   => 'بيانات تجريبية',
                ])
            );
        }
    }
}
