<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('slot_start_time', 5)->nullable()->after('preferred_time');
            $table->string('slot_end_time', 5)->nullable()->after('slot_start_time');
            $table->string('active_slot_key')->nullable()->unique()->after('slot_end_time');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropUnique(['active_slot_key']);
            $table->dropColumn(['slot_start_time', 'slot_end_time', 'active_slot_key']);
        });
    }
};
