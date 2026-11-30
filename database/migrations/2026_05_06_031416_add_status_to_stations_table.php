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
        $table->string('status')->default('OFFLINE')->after('is_auto');
    });
}

public function down(): void
{
    Schema::table('stations', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}
};
