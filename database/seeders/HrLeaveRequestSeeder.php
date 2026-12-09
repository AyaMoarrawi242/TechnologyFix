<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HrEmployee;
use App\Models\HrLeaveRequest;

class HrLeaveRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leaveRequests = [
            [
                'email'         => 'demo.hr.technician@techfix.test',
                'type'          => 'annual',
                'status'        => 'approved',
                'start_date'    => '2026-11-10',
                'end_date'      => '2026-11-12',
                'reason'        => 'إجازة سنوية',
                'reviewed_at'   => '2026-11-08 10:00:00',
                'review_notes'  => 'تمت الموافقة',
            ],
            [
                'email'         => 'demo.hr.technician.two@techfix.test',
                'type'          => 'sick',
                'status'        => 'approved',
                'start_date'    => '2026-12-08',
                'end_date'      => '2026-12-12',
                'reason'        => 'إجازة مرضية',
                'reviewed_at'   => '2026-12-08 09:00:00',
                'review_notes'  => 'تمت الموافقة',
            ],
            [
                'email'         => 'demo.hr.receptionist@techfix.test',
                'type'          => 'emergency',
                'status'        => 'pending',
                'start_date'    => '2026-12-15',
                'end_date'      => '2026-12-15',
                'reason'        => 'ظرف عائلي',
                'reviewed_at'   => null,
                'review_notes'  => null,
            ],
            [
                'email'         => 'demo.hr.stock.manager@techfix.test',
                'type'          => 'unpaid',
                'status'        => 'rejected',
                'start_date'    => '2026-11-23',
                'end_date'      => '2026-11-25',
                'reason'        => 'أسباب شخصية',
                'reviewed_at'   => '2026-11-20 11:00:00',
                'review_notes'  => 'عدم توفر بديل',
            ],
            [
                'email'         => 'demo.hr.reception.manager@techfix.test',
                'type'          => 'annual',
                'status'        => 'pending',
                'start_date'    => '2026-12-20',
                'end_date'      => '2026-12-22',
                'reason'        => 'إجازة سنوية',
                'reviewed_at'   => null,
                'review_notes'  => null,
            ],
        ];

        foreach ($leaveRequests as $data) {
            $employee = HrEmployee::where('email', $data['email'])->first();

            if (!$employee) {
                $this->command->error('Employee not defined');
                continue;
            }

            HrLeaveRequest::whereDate('start_date', $data['start_date'])
                ->whereDate('end_date', $data['end_date'])
                ->firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'type'        => $data['type'],
                ],
                [
                    'start_date'   => $data['start_date'],
                    'end_date'     => $data['end_date'],
                    'status'       => $data['status'],
                    'days'         => HrLeaveRequest::calculateDays($data['start_date'], $data['end_date']),
                    'reason'       => $data['reason'],
                    'reviewed_at'  => $data['reviewed_at'],
                    'review_notes' => $data['review_notes'],
                ]
            );
        }
    }
}
