<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\Facades\MQTT;
use App\Models\Device;
use App\Models\DeviceLog; // อย่าลืมสร้าง Model นี้ไว้เก็บประวัติด้วยนะครับ

class MqttListener extends Command
{
    protected $signature = 'mqtt:listen';
    protected $description = 'Listen to MQTT topics and update device status';

    public function handle()
    {
        $mqtt = MQTT::connection();

        // ฟังทุกอุปกรณ์ที่ส่งสถานะกลับมา (ใช้เครื่องหมาย + แทน UID อะไรก็ได้)
        $mqtt->subscribe('devices/+/state', function (string $topic, string $message) {
            $data = json_decode($message, true);
            
            // ดึง UID จาก Topic (เช่น จาก devices/ESP32_01/state จะได้ ESP32_01)
            $uid = explode('/', $topic)[1];

            $this->info("Received status from $uid: $message");

            // 1. อัปเดตสถานะ Online/Offline และ Status ในฐานข้อมูล
            $device = Device::where('uid', $uid)->first();
            if ($device) {
                $device->update([
                    'status' => $data['status'] ?? 0,
                    'is_online' => $data['online'] ?? true
                ]);

                // 2. ถ้าสถานะเป็น 1 (เปิดน้ำ) ให้บันทึกลง Log เพื่อทำรายงาน
                if (($data['status'] ?? 0) == 1) {
                    DeviceLog::create([
                        'device_uid' => $uid,
                        'action' => 'on',
                        'started_at' => now(),
                    ]);
                }
            }
        }, 0);

        $mqtt->loop(true);
    }
}