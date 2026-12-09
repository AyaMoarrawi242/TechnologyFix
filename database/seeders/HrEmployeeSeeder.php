<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HrDepartment;
use App\Models\HrEmployee;

class HrEmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = [
            [
                'email'      => 'demo.hr.maintenance.manager@techfix.test',
                'name'       => 'أحمد خالد',
                'department' => 'قسم الصيانة - تجريبي',
                'phone'      => '0599000101',
                'job_title'  => 'رئيس قسم الصيانة',
                'is_manager' => true,
                'hire_date'  => '2025-01-15',
                'salary'     => 2500000,
                'status'     => 'active',
            ],
            [
                'email'      => 'demo.hr.technician@techfix.test',
                'name'       => 'محمد علي',
                'department' => 'قسم الصيانة - تجريبي',
                'phone'      => '0599000102',
                'job_title'  => 'فني صيانة',
                'is_manager' => false,
                'hire_date'  => '2025-04-10',
                'salary'     => 1800000,
                'status'     => 'active',
            ],
            [
                'email'      => 'demo.hr.technician.two@techfix.test',
                'name'       => 'عمر محمود',
                'department' => 'قسم الصيانة - تجريبي',
                'phone'      => '0599000103',
                'job_title'  => 'فني صيانة',
                'is_manager' => false,
                'hire_date'  => '2025-07-01',
                'salary'     => 1700000,
                'status'     => 'on_leave',
            ],
            [
                'email'      => 'demo.hr.reception.manager@techfix.test',
                'name'       => 'سارة حسن',
                'department' => 'قسم الاستقبال - تجريبي',
                'phone'      => '0599000104',
                'job_title'  => 'رئيسة قسم الاستقبال',
                'is_manager' => true,
                'hire_date'  => '2025-02-01',
                'salary'     => 2100000,
                'status'     => 'active',
            ],
            [
                'email'      => 'demo.hr.receptionist@techfix.test',
                'name'       => 'نور إبراهيم',
                'department' => 'قسم الاستقبال - تجريبي',
                'phone'      => '0599000105',
                'job_title'  => 'موظفة استقبال',
                'is_manager' => false,
                'hire_date'  => '2026-01-12',
                'salary'     => 1500000,
                'status'     => 'active',
            ],
            [
                'email'      => 'demo.hr.stock.manager@techfix.test',
                'name'       => 'خالد يوسف',
                'department' => 'قسم المخزون - تجريبي',
                'phone'      => '0599000106',
                'job_title'  => 'مسؤول المخزون',
                'is_manager' => true,
                'hire_date'  => '2025-03-20',
                'salary'     => 2000000,
                'status'     => 'active',
            ],
            [
                'email'      => 'demo.hr.sales@techfix.test',
                'name'       => 'ريم مصطفى',
                'department' => 'قسم المبيعات - تجريبي',
                'phone'      => '0599000107',
                'job_title'  => 'موظفة مبيعات',
                'is_manager' => false,
                'hire_date'  => '2025-08-05',
                'salary'     => 1400000,
                'status'     => 'inactive',
            ],
            [
                'email'      => 'demo.hr.former@techfix.test',
                'name'       => 'محمود صالح',
                'department' => 'قسم المبيعات - تجريبي',
                'phone'      => '0599000108',
                'job_title'  => 'موظف مبيعات',
                'is_manager' => false,
                'hire_date'  => '2025-09-01',
                'salary'     => 1300000,
                'status'     => 'terminated',
            ],
        ];

        foreach ($employees as $data) {
            $department = HrDepartment::where('name', $data['department'])->first();

            if (!$department) {
                $this->command->error('Department not defined');
                continue;
            }

            $employee = HrEmployee::firstOrCreate(
                ['email' => $data['email']],
                [
                    'department_id' => $department->id,
                    'name'          => $data['name'],
                    'phone'         => $data['phone'],
                    'address'       => 'حلب',
                    'job_title'     => $data['job_title'],
                    'is_manager'    => $data['is_manager'],
                    'hire_date'     => $data['hire_date'],
                    'salary'        => $data['salary'],
                    'status'        => $data['status'],
                    'notes'         => 'بيانات تجريبية',
                ]
            );

            if ($employee->is_manager && $employee->department_id == $department->id && !$department->manager_id) {
                $department->update(['manager_id' => $employee->id]);
            }
        }
    }
}
