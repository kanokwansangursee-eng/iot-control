<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Station;
use App\Models\Device;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; // 🔥 เพิ่ม

class StationController extends Controller
{
    /**
     * 1. แสดงเฉพาะ station ของตัวเอง
     */
    public function index() {
        $stations = Station::where('user_id', auth()->id())->get(); // 🔥 แก้
        return view('stations.index', compact('stations'));
    }

    /**
     * 2. ฟอร์มสร้าง
     */
    public function create() {
        return view('stations.create');
    }

    /**
     * 3. บันทึก (ใส่ user_id)
     */
public function store(Request $request)
{
    // ✅ เช็คก่อนว่าชื่อซ้ำไหม
    $request->validate([
        'name' => 'required|string|max:255|unique:stations,name',
    ], [
        'name.unique' => 'ชื่อนี้มีแล้ว ไม่สามารถใช้ได้ กรุณาใช้ชื่อใหม่',
        'name.required' => 'กรุณากรอกชื่อ',
    ]);

    $slug = Str::slug($request->name);

    Station::create([
        'name' => $request->name,
        'slug' => $slug,
        'description' => $request->description,
        'control_type' => $request->control_type,
        'duration' => $request->duration ?? 0,
        'user_id' => Auth::id()
    ]);

    return redirect()->route('stations.index')->with('success', 'สร้างสถานีใหม่เรียบร้อยแล้ว!');
}

    /**
     * 4. ดู station (กันแฮก)
     */
    public function show($slug) {
        $station = Station::where('slug', $slug)
            ->where('user_id', auth()->id()) // 🔥 กันดูของคนอื่น
            ->firstOrFail();

        $devices = Device::where('station_id', $station->id)->get();

        return view('stations.control', compact('station', 'devices'));
    }

    /**
     * 5. แก้ไข (กันแฮก)
     */
    public function edit($id) {
        $station = Station::where('id', $id)
            ->where('user_id', auth()->id()) // 🔥
            ->firstOrFail();

        return view('stations.edit', compact('station'));
    }

    /**
     * 6. อัปเดต (กันแฮก)
     */
    public function update(Request $request, $id) {
        $station = Station::where('id', $id)
            ->where('user_id', auth()->id()) // 🔥
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:stations,slug,' . $id,
            'description' => 'nullable|string',

            'start_time' => 'nullable',
        'end_time' => 'nullable',
        'is_auto' => 'nullable|boolean',
        ]);

        $station->update($validated);

        return redirect()->route('stations.index')->with('success', 'Station updated successfully!');
    }

    /**
     * 7. ลบ (กันแฮก)
     */
    public function destroy($id) {
        $station = Station::where('id', $id)
            ->where('user_id', auth()->id()) // 🔥
            ->firstOrFail();

        $station->delete();

        return redirect()->route('stations.index')->with('success', 'Station deleted successfully!');
    }
    /**
 * 8. อัปเดตตารางเวลา (เรียกใช้ผ่าน AJAX)
 */
public function updateSchedule(Request $request, $id)
{
    try {
        $station = \App\Models\Station::findOrFail($id);
        
        // บังคับแปลงเวลาที่รับมาจากหน้าเว็บ (HH:mm) ให้เป็น Format 24 ชม. 
        // เพื่อป้องกันปัญหาเวลาบันทึกลงฐานข้อมูลแล้วเพี้ยนเป็น AM/PM
        $startTime = date("H:i", strtotime($request->start_time));
        $endTime = date("H:i", strtotime($request->end_time));

        $station->update([
            'start_time' => $startTime,
            'end_time'   => $endTime,
            'is_auto'    => $request->is_auto ? true : false, // บันทึกโหมด Auto
        ]);

        return response()->json([
            'success' => true,
            'message' => 'บันทึกตารางเวลาแบบ 24 ชม. เรียบร้อยแล้ว'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
        ], 500);
    }
    
}
   public function toggle(Request $request, $id)
{
    $station = Station::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $newStatus = $station->status === 'ONLINE' ? 'OFFLINE' : 'ONLINE';

    $station->status = $newStatus;
    $station->save();

    // Publish MQTT
    try {
        $server   = '66.42.57.167';
        $port     = 1883;
        $clientId = 'laravel_' . uniqid();

        $connectionSettings = (new \PhpMqtt\Client\ConnectionSettings)
            ->setUsername('manamqtt')
            ->setPassword('12345tgB')
            ->setConnectTimeout(2);

        $mqtt = new \PhpMqtt\Client\MqttClient($server, $port, $clientId);
        $mqtt->connect($connectionSettings);
        $mqtt->publish("nature_iot/{$station->slug}/status", json_encode([
            'station_id' => $station->id,
            'status'     => $newStatus,
        ]), 0);
        $mqtt->disconnect();

    } catch (\Exception $e) {
        \Log::error("MQTT toggle error: " . $e->getMessage());
    }

    return response()->json([
        'success' => true,
        'status'  => $station->fresh()->status, // อ่านจาก DB จริงๆ
    ]);
} 
}