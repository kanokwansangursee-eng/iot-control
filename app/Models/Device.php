<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id', // สำคัญมาก: เพื่อให้รู้ว่าปุ่มนี้เป็นของสถานีไหน
        'name',
        'uid',
         'zone',  
        'type',
        'device_type',
        'logic_type',
        'duration',
        'status',
        'is_active'   // สำคัญมาก: เพื่อใช้เปิด/ปิดการแสดงผลบนจอย
    ];

    /**
     * บอกให้ Laravel รู้ว่าเวลาเรียกใช้ Route Model Binding 
     * ให้ค้นหาอุปกรณ์จากคอลัมน์ 'uid' แทน 'id'
     */
    public function getRouteKeyName()
    {
        return 'uid';
    }

    /**
     * ความสัมพันธ์: อุปกรณ์นี้เป็นของสถานีหนึ่ง
     */
    public function station()
    {
        return $this->belongsTo(Station::class);
    }
}