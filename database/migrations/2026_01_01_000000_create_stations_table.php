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
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // ชื่อสถานี (STATION NAME)
            $table->string('slug')->unique();  // ยูไอดี (URL SLUG)
            $table->string('icon')->default('🌱'); // ไอคอน
            $table->text('description')->nullable(); // รายละเอียด (ปรับเป็น text เพื่อให้ใส่ได้ยาวขึ้น)
            
            // เพิ่มส่วนนี้เพื่อรองรับ Logic การกดปุ่มที่ออกแบบไว้
            $table->string('control_type')->default('momentary'); // 'momentary' (กดติดปล่อยดับ) หรือ 'timer' (ตั้งเวลา)
            $table->integer('duration')->default(5);             // ระยะเวลา (วินาที) เริ่มต้นที่ 5 วิ
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};