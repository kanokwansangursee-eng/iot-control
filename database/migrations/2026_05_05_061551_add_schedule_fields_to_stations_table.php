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
        Schema::table('stations', function (Blueprint $table) {
            $table->time('start_time')->nullable(); // เวลาเริ่มทำงาน
            $table->time('end_time')->nullable();   // เวลาหยุดทำงาน
            $table->boolean('is_auto')->default(false); // เปิด/ปิดโหมดตั้งเวลาอัตโนมัติ
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stations', function (Blueprint $table) {
            //
        });
    }
};
