<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stores the PASS/FAIL results of the M-CHAT-R/F Follow-Up interview, which is
 * conducted by a trained professional outside Cognitia and recorded afterwards.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('followup_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('interviewer_name')->nullable();
            $table->date('interviewed_on');
            $table->unsignedTinyInteger('fail_count');
            $table->string('outcome', 40);
            $table->foreignId('rule_id')->constrained()->restrictOnDelete();
            $table->foreignId('recommendation_id')->constrained()->restrictOnDelete();
            $table->json('result_snapshot');
            $table->timestamps();
        });

        Schema::create('followup_item_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('followup_result_id')->constrained()->cascadeOnDelete();
            $table->foreignId('checklist_item_id')->constrained()->restrictOnDelete();
            $table->enum('result', ['pass', 'fail']);
            $table->timestamps();

            $table->unique(['followup_result_id', 'checklist_item_id'], 'followup_item_results_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('followup_item_results');
        Schema::dropIfExists('followup_results');
    }
};
