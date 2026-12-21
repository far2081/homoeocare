<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->unsignedSmallInteger('default_slot_duration')->default(30)->after('consultation_fee');
            $table->string('break_start', 10)->nullable()->after('default_slot_duration');
            $table->string('break_end', 10)->nullable()->after('break_start');
            $table->unsignedSmallInteger('max_daily_appointments')->nullable()->after('break_end');
            $table->text('booking_instructions')->nullable()->after('max_daily_appointments');
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn([
                'default_slot_duration',
                'break_start',
                'break_end',
                'max_daily_appointments',
                'booking_instructions',
            ]);
        });
    }
};
