<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('devices', function (Blueprint $table) {
        // เพิ่มเฉพาะฟิลด์ที่ยังไม่มีใน Database นะครับ
        if (!Schema::hasColumn('devices', 'device_type')) {
            $table->string('device_type')->default('switch')->after('type');
        }
        if (!Schema::hasColumn('devices', 'logic_type')) {
            $table->integer('logic_type')->default(1)->after('device_type');
        }
        if (!Schema::hasColumn('devices', 'is_active')) {
            $table->boolean('is_active')->default(true)->after('status');
        }
        
        // ถ้าสถานะพังเพราะ station_id ไม่ยอมให้เป็น null แต่เราไม่ได้ส่งไป
        // ให้แก้เป็น nullable หรือมั่นใจว่าส่ง station_id ไปด้วยครับ
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            //
        });
    }
};
