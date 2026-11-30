<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Device;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        Device::truncate(); // ลบข้อมูลเก่าก่อน

        Device::create([
            'uid' => 'pump01',
            'name' => 'ปั๊มน้ำตัวที่ 1',
            'type' => 'momentary',
            'duration' => 10,
            'status' => 0,
        ]);

        Device::create([
            'uid' => 'pump02',
            'name' => 'ปั๊มน้ำตัวที่ 2',
            'type' => 'momentary',
            'duration' => 10,
            'status' => 0,
        ]);
    }
}