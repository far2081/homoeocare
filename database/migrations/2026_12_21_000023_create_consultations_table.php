<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->foreignId('follow_up_appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->string('patient_name', 120);
            $table->string('patient_phone', 30)->nullable();
            $table->date('consultation_date');
            $table->text('presenting_complaints');
            $table->text('case_history')->nullable();
            $table->text('observations')->nullable();
            $table->text('assessment')->nullable();
            $table->text('consultation_notes')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->text('follow_up_instructions')->nullable();
            $table->boolean('is_shared_with_patient')->default(true);
            $table->string('status')->default('completed'); // open, completed, follow_up_scheduled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
