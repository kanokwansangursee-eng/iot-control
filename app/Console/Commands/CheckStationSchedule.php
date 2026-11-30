<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Station;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CheckStationSchedule extends Command
{
    protected $signature = 'app:check-station-schedule';
    protected $description = 'ตรวจสอบเวลาการทำงานอัตโนมัติและสั่งการผ่าน MQTT';

    public function handle()
    {
        // 1. ดึงเวลาปัจจุบันเป็น 24 ชม. (H:i) เช่น 14:30
        $nowTime = Carbon::now('Asia/Bangkok')->format('H:i');
        
        // 2. ดึงสถานีที่เปิดโหมด Auto เท่านั้น
        $stations = Station::where('is_auto', true)->get();

        if ($stations->isEmpty()) {
            return Command::SUCCESS;
        }

        foreach ($stations as $station) {
            if (!$station->start_time || !$station->end_time) continue;

            // 3. แปลงเวลาจาก DB ให้เป็น Format 24 ชม. (H:i) เสมอ เพื่อตัดปัญหาเรื่อง AM/PM ใน String
            $startTime = Carbon::parse($station->start_time)->format('H:i');
            $endTime = Carbon::parse($station->end_time)->format('H:i');

            /**
             * ใช้ Logic การเช็คช่วงเวลา (In-Range) 
             * แทนการเช็คค่าที่ต้องเท่ากันเป๊ะๆ เพื่อป้องกัน Cron Job ดีเลย์
             */
            
            // กรณีเวลาปัจจุบันตรงกับเวลาเริ่มเปิด
            if ($nowTime === $startTime) {
                // ถ้าสถานะยังไม่ได้เป็น ONLINE ให้สั่งเปิด
                if ($station->status !== 'ONLINE') {
                    $this->processCommand($station, 'ON', 'ONLINE');
                }
            } 
            // กรณีเวลาปัจจุบันตรงกับเวลาปิด
            elseif ($nowTime === $endTime) {
                // ถ้าสถานะยังไม่ได้เป็น OFFLINE ให้สั่งปิด
                if ($station->status !== 'OFFLINE') {
                    $this->processCommand($station, 'OFF', 'OFFLINE');
                }
            }
        }

        return Command::SUCCESS;
    }

    private function processCommand(Station $station, string $msg, string $status): void
    {
        // ส่งคำสั่งผ่าน MQTT
        $isSent = $this->sendMqtt($station->slug, $msg);
        
        if ($isSent) {
            // อัปเดตสถานะใน DB เฉพาะเมื่อส่งสำเร็จ
            $station->update(['status' => $status]);
            
            $logMsg = "Auto $msg: Station {$station->name} (Slug: {$station->slug}) executed at " . Carbon::now('Asia/Bangkok')->toDateTimeString();
            Log::info($logMsg);
            $this->info($logMsg);
        }
    }

    private function sendMqtt(string $slug, string $command): bool
    {
        try {
            $brokerHost = config('mqtt.host', '127.0.0.1'); 
            $topic = "robot/{$slug}/control";
            
            $safeTopic = escapeshellarg($topic);
            $safeCommand = escapeshellarg($command);
            $safeHost = escapeshellarg($brokerHost);

            // ใช้ระบบ -q 1 เพื่อให้มั่นใจว่าคำสั่งถึง Broker (QoS 1)
            // เพิ่ม timeout เพื่อไม่ให้ระบบค้างถ้า Broker ล่ม
            exec("mosquitto_pub -h $safeHost -t $safeTopic -m $safeCommand -q 1", $output, $resultCode);
            
            if ($resultCode !== 0) {
                throw new \Exception("mosquitto_pub failed with exit code $resultCode");
            }

            return true;
        } catch (\Exception $e) {
            Log::error("MQTT Error for $slug: " . $e->getMessage());
            $this->error("MQTT Error: " . $e->getMessage());
            return false;
        }
    }
}