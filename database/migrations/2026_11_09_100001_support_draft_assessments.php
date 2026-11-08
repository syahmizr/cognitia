<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Allows an assessment to be saved as "in progress" (save and resume) before it is
 * scored. Existing rows are completed assessments, so the new status defaults to
 * "completed" and every existing value is preserved.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->string('status', 20)->default('completed')->after('rule_set_id');
            $table->string('scoring_algorithm_version', 50)->nullable()->after('status');
            $table->timestamp('started_at')->nullable()->after('result_snapshot');

            $table->foreignId('rule_set_id')->nullable()->change();
            $table->unsignedTinyInteger('total_score')->nullable()->change();
            $table->string('risk_level', 20)->nullable()->change();
            $table->string('outcome', 40)->nullable()->change();
            $table->foreignId('recommendation_id')->nullable()->change();
            $table->json('result_snapshot')->nullable()->change();
            $table->timestamp('completed_at')->nullable()->change();

            $table->index(['child_profile_id', 'status']);
        });

        Schema::table('assessment_responses', function (Blueprint $table) {
            $table->boolean('is_risk')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropIndex(['child_profile_id', 'status']);
            $table->dropColumn(['status', 'scoring_algorithm_version', 'started_at']);
        });
    }
};
