<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->timestamp('nch_submitted_at')->nullable()->after('nch_verification_status');
            $table->timestamp('nch_reviewed_at')->nullable()->after('nch_submitted_at');
            $table->text('nch_review_reason')->nullable()->after('nch_reviewed_at');
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['nch_submitted_at', 'nch_reviewed_at', 'nch_review_reason']);
        });
    }
};
