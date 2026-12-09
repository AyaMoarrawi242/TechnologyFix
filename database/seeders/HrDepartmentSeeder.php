<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HrDepartment;

class HrDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name'        => 'قسم الصيانة - تجريبي',
                'description' => 'فحص الأجهزة وإصلاح الأعطال',
                'status'      => 'active',
            ],
            [
                'name'        => 'قسم الاستقبال - تجريبي',
                'description' => 'استقبال العملاء ومتابعة طلبات التصليح',
                'status'      => 'active',
            ],
            [
                'name'        => 'قسم المخزون - تجريبي',
                'description' => 'متابعة قطع الغيار والكميات',
                'status'      => 'active',
            ],
            [
                'name'        => 'قسم المبيعات - تجريبي',
                'description' => 'متابعة المنتجات والمبيعات',
                'status'      => 'inactive',
            ],
        ];

        foreach ($departments as $department) {
            HrDepartment::firstOrCreate(
                ['name' => $department['name']],
                $department
            );
        }
    }
}
