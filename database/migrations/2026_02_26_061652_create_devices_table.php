<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            
            // --- ส่วนที่เพิ่มใหม่: เชื่อมโยงกับสถานี ---
            $table->foreignId('station_id')->constrained()->onDelete('cascade');
            // ------------------------------------

            $table->string('uid')->unique(); // ID ประจำเครื่อง/อุปกรณ์
            $table->string('name');          // ชื่ออุปกรณ์

            // แก้จาก enum เป็น string เพื่อให้ยืดหยุ่น รับค่า 'momentary', 'toggle' หรืออื่นๆ ได้หมด
            $table->string('type'); 

            $table->integer('duration')->default(5);   // เวลาปิดอัตโนมัติ (Default 5 วิ)
            $table->boolean('status')->default(false); // สถานะ เปิด/ปิด
            
            // --- เพิ่มเพิ่มเติม: สถานะการแสดงผลบนหน้าจอยคอนโซล ---
            $table->boolean('is_active')->default(true); 
            // ------------------------------------

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};