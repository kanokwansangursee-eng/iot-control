<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    // เพิ่มฟิลด์ใหม่ที่เพิ่งเพิ่มใน Migration เข้าไปในนี้
protected $fillable = [
    'name',
    'slug',
    'description',
    'icon',
    'architecture', 
    'control_mode', 
    'duration',     
    'user_id',      // ใส่คอมม่าปิดท้ายทุกบรรทัด
    'start_time',   // สำหรับเก็บเวลาเริ่ม (08:00)
    'end_time',     // สำหรับเก็บเวลาหยุด (17:00)
    'is_auto',      // สำหรับเปิด-ปิดโหมดตั้งเวลา (0 หรือ 1)
    'status'        // สำหรับเก็บสถานะ ONLINE/OFFLINE
];

    public function devices()
    {
        return $this->hasMany(Device::class);
    }
}