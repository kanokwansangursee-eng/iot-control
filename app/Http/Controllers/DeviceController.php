<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Station;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\Log;

class DeviceController extends Controller
{
    /**
     * เลือกประเภท → เลือก logic → ฟอร์ม (หน้า Create ปกติ)
     */
    public function create(Request $request)
    {
        $station_id = $request->query('station_id');

        if (!$request->has('device_type')) {
            return view('devices.create-type', compact('station_id'));
        }

        $device_type = $request->query('device_type');

        if ($device_type == 'switch' && !$request->has('type')) {
            return view('devices.create-logic', compact('station_id', 'device_type'));
        }

        $type = $request->query('type') ?? 'momentary';
        $stations = Station::all();

        return view('devices.create', compact('type', 'station_id', 'device_type', 'stations'));
    }

    /**
     * บันทึกข้อมูล (รองรับทั้งการ Create ใหม่ และ AJAX Update จากหน้า Control)
     */
    public function save(Request $request)
    {
        try {
            $request->validate([
                'uid'        => 'required',
                'name'       => 'required',
                'station_id' => 'required|exists:stations,id'
            ]);

            $exists = Device::where('station_id', $request->station_id)
                ->where('name', $request->name)
                ->when($request->uid, function ($q) use ($request) {
                    $q->where('uid', '!=', $request->uid);
                })
                ->exists();

            if ($exists && !$request->confirm_duplicate) {
                return back()
                    ->withInput()
                    ->with('warning', 'ชื่ออุปกรณ์นี้มีอยู่แล้ว ต้องการใช้ซ้ำหรือไม่?');
            }

            $logicType = ($request->type === 'toggle') ? 2 : 1;
            $duration  = ($request->type === 'momentary') ? 0 : ($request->duration ?? 0);

            $device = Device::updateOrCreate(
                [
                    'uid'        => $request->uid,
                    'station_id' => $request->station_id
                ],
                [
                    'name'        => $request->name,
                    'zone'        => $request->zone,
                    'device_type' => 'switch',
                    'type'        => $request->type ?? 'momentary',
                    'logic_type'  => $logicType,
                    'duration'    => $duration,
                    'is_active'   => true,
                ]
            );

            return redirect()->back()->with('success', 'เพิ่มอุปกรณ์สำเร็จ');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
    }

    /**
     * ควบคุมอุปกรณ์ (On/Off) ผ่าน AJAX
     */
    public function control(Request $request, $uid)
    {
        try {
            $device = Device::where('uid', $uid)
                ->where('station_id', $request->station_id)
                ->firstOrFail();

            $device->status = $request->status;
            $device->save();

            $topic   = "nature_iot/{$request->station_id}/{$uid}/control";
            $payload = json_encode([
                'status' => (int) $request->status,
                'logic'  => $device->logic_type,
                'time'   => $device->duration
            ]);

            return $this->sendMqtt($topic, $payload);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * อัปเดตค่าความเร็ว (Slider)
     */
    public function updateThrottle(Request $request)
    {
        $topic   = "nature_iot/{$request->station_id}/system/throttle";
        $payload = json_encode(['speed' => (int) $request->speed]);

        return $this->sendMqtt($topic, $payload);
    }

    /**
     * เปิดอุปกรณ์
     */
    public function turnOn($id)
    {
        $device         = Device::findOrFail($id);
        $device->status = 1;
        $device->save();

        if ($device->station) {
            $device->station->update(['status' => 'ONLINE']);
        }

        $topic   = "nature_iot/{$device->station_id}/{$device->uid}/control";
        $payload = json_encode([
            'status' => 1,
            'logic'  => $device->logic_type,
            'time'   => $device->duration
        ]);

        return $this->sendMqtt($topic, $payload);
    }

    /**
     * ปิดอุปกรณ์
     */
    public function turnOff($id)
    {
        $device         = Device::findOrFail($id);
        $device->status = 0;
        $device->save();

        if ($device->station) {
            $device->station->update(['status' => 'OFFLINE']);
        }

        $topic   = "nature_iot/{$device->station_id}/{$device->uid}/control";
        $payload = json_encode([
            'status' => 0,
            'logic'  => $device->logic_type,
            'time'   => $device->duration
        ]);

        return $this->sendMqtt($topic, $payload);
    }

    /**
     * 🤖 Robot: รับคำสั่งจาก browser แล้วส่งไป MQTT
     */
    public function robotControl(Request $request)
    {
        $request->validate([
            'station_slug' => 'required|string',
            'action'       => 'required|string',
        ]);

        $topic   = "nature_iot/{$request->station_slug}/control";
        $payload = json_encode([
            'station_id' => $request->station_id,
            'action'     => $request->action,
        ]);

        return $this->sendMqtt($topic, $payload);
    }

    /**
     * 🎚️ Robot: Throttle slider
     */
    public function robotThrottle(Request $request)
    {
        $request->validate([
            'station_slug' => 'required|string',
            'value'        => 'required|integer|min:0|max:100',
        ]);

        $topic   = "nature_iot/{$request->station_slug}/throttle";
        $payload = json_encode([
            'value' => (int) $request->value,
        ]);

        return $this->sendMqtt($topic, $payload);
    }

    /**
     * 🔘 Robot: Toggle button (T1, T2)
     */
    public function robotToggle(Request $request)
    {
        $request->validate([
            'station_slug' => 'required|string',
            'button_id'    => 'required|string',
            'status'       => 'required|string',
        ]);

        $topic   = "nature_iot/{$request->station_slug}/toggle";
        $payload = json_encode([
            'station_id' => $request->station_id,
            'button_id'  => $request->button_id,
            'status'     => $request->status,
        ]);

        return $this->sendMqtt($topic, $payload);
    }

    /**
     * ฟังก์ชันภายในสำหรับส่ง MQTT
     */
    private function sendMqtt($topic, $payload)
    {
        $server   = '66.42.57.167';
        $port     = 1883;
        $clientId = 'laravel_' . uniqid();

        try {
            $connectionSettings = (new ConnectionSettings)
                ->setUsername('manamqtt')
                ->setPassword('12345tgB')
                ->setConnectTimeout(2);

            $mqtt = new MqttClient($server, $port, $clientId);
            $mqtt->connect($connectionSettings);
            $mqtt->publish($topic, $payload, 0);
            $mqtt->disconnect();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error("MQTT Error: " . $e->getMessage());
            return response()->json(['success' => true, 'mqtt_error' => $e->getMessage()]);
        }
    }
}