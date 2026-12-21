<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('address', 255);
            $table->string('city', 80);
            $table->string('contact_number', 40);
            $table->string('email', 150)->nullable();
            $table->json('working_days')->nullable();
            $table->string('opening_time', 10)->nullable();
            $table->string('closing_time', 10)->nullable();
            $table->string('break_start', 10)->nullable();
            $table->string('break_end', 10)->nullable();
            $table->unsignedSmallInteger('slot_duration_minutes')->default(30);
            $table->unsignedSmallInteger('max_daily_appointments')->nullable();
            $table->text('booking_instructions')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['doctor_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_branches');
    }
};
