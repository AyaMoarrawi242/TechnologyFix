<?php

namespace Database\Seeders;

use App\Models\User;
//use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   //  use WithoutModelEvents;
    //يوقف أحداث الموديل 

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        $this->call([
            CustomerSeeder::class,
            DeviceSeeder::class,
            RepairOrderSeeder::class,
            HrDepartmentSeeder::class,
            HrEmployeeSeeder::class,
            HrLeaveRequestSeeder::class,
            HrBonusSeeder::class,
            HrDeducationSeeder::class,
            HrPayrollSeeder::class,
        ]);
    }
}
