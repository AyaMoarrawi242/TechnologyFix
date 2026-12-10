<?php

namespace Database\Seeders;

//use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Device;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = Customer::where('email', 'demo.customer@techfix.test')->first();

        if (!$customer) {
            $this->command->error('customer not defined');
            return;
        }

        Device::firstOrCreate(
            ['serial_or_imei' => 'DEMO-IMEI-001'],
            [
                'customer_id' => $customer->id,
                'device_type' => 'phone',
                'brand'       => 'Samsung',
                'model'       => 'Galaxy A54',
                'notes'       => null,
            ]
        );
    }
}
