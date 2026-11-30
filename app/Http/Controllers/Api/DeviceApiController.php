<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Device;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings; // ต้องนำเข้าคลาสนี้เพิ่ม

class DeviceApiController extends Controller
{
    public function control(Request $request, $uid)
    {
        $statusValue = $request->input('status') ? "1" : "0"; 

        // 1. ตั้งค่าการเชื่อมต่อ (ใส่ User/Pass ตามที่คุณให้มา)
        $server   = '66.42.57.167'; 
        $port     = 1883;
        $clientId = 'laravel_api_' . uniqid();

        $settings = (new ConnectionSettings)
            ->setUsername('manamqtt') // ใส่ username
            ->setPassword('12345tgB') // ใส่ password
            ->setKeepAliveInterval(60);

        $mqtt = new MqttClient($server, $port, $clientId);

        try {
            // 2. เชื่อมต่อโดยใช้ settings ที่ตั้งไว้
            $mqtt->connect($settings);
            
            // ส่งไปที่ Topic ตามโครงสร้างที่คุณใช้ (ตัวอย่าง: /ledControll หรือ farm/device/{uid})
            $mqtt->publish("farm/device/{$uid}", $statusValue, 0); 
            
            $mqtt->disconnect();

            // 3. อัปเดต Database
            $device = Device::where('uid', $uid)->first();
            if ($device) {
                $device->update(['status' => $request->input('status')]);
            }

            return response()->json([
                'success' => true, 
                'message' => "ส่งค่า $statusValue ไปยัง $uid พร้อม Authentication สำเร็จ"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'MQTT Auth Error: ' . $e->getMessage()
            ], 500);
        }
    }
}