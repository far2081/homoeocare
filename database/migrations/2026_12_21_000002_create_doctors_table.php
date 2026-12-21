<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('slug')->unique();
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('whatsapp')->nullable();
            $table->string('qualification');
            $table->string('nch_registration_number');
            $table->string('city');
            $table->string('clinic_name');
            $table->string('clinic_address');
            $table->text('areas_of_practice');
            $table->text('bio')->nullable();
            $table->string('consultation_availability')->default('Mon – Sat, 4:00 PM – 9:00 PM');
            $table->unsignedInteger('consultation_fee')->nullable();
            $table->unsignedInteger('experience_years')->default(5);
            $table->string('application_status')->default('pending'); // pending, approved, rejected
            $table->string('nch_verification_status')->default('unverified'); // unverified, pending_review, verified
            $table->text('admin_notes')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
