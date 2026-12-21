<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 0 = Sunday .. 6 = Saturday
            $table->string('start_time', 5); // HH:MM (24h)
            $table->string('end_time', 5);   // HH:MM (24h)
            $table->unsignedSmallInteger('slot_duration_minutes')->default(30); // 15, 20, 30, 45, 60
            $table->unsignedSmallInteger('break_minutes')->default(0);
            $table->unsignedSmallInteger('max_appointments')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_availabilities');
    }
};
