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
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('completed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('instrument_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('rule_set_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('child_age_months');
            $table->unsignedTinyInteger('total_score');
            $table->enum('risk_level', ['low', 'medium', 'high']);
            $table->enum('outcome', ['no_further_action', 'rescreen_after_24_months', 'followup_required', 'refer']);
            $table->foreignId('recommendation_id')->constrained()->restrictOnDelete();
            $table->json('result_snapshot');
            $table->timestamp('completed_at');
            $table->timestamps();

            $table->index(['child_profile_id', 'completed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
