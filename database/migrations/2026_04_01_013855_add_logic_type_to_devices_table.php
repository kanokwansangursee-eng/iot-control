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
        Schema::table('devices', function (Blueprint $table) {
            // 1. เพิ่ม device_type (สำคัญมาก เพราะ Controller เรียกใช้ตัวนี้)
            if (!Schema::hasColumn('devices', 'device_type')) {
                $table->string('device_type')->nullable()->after('name');
            }

            // 2. เช็ค logic_type
            if (!Schema::hasColumn('devices', 'logic_type')) {
                $table->integer('logic_type')->default(2)->after('device_type');
            }

            // 3. เช็ค duration
            if (!Schema::hasColumn('devices', 'duration')) {
                $table->float('duration')->default(0)->after('logic_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $columns = ['device_type', 'logic_type', 'duration'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('devices', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};