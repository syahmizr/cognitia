<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lets Cognitia hold more than one screening instrument: the M-CHAT-R (yes/no, in Malay and
 * English) and the Malay AQ-Child (four-point agreement scale). Additive only: existing
 * instruments, items, assessments and answers keep their values.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('instrument_versions', function (Blueprint $table) {
            $table->string('response_format', 20)->default('yes_no')->after('language');
            $table->json('scoring_config')->nullable()->after('max_age_months');
            $table->text('source_reference')->nullable()->after('permission_reference');
        });

        Schema::table('checklist_items', function (Blueprint $table) {
            $table->unsignedTinyInteger('source_item_number')->nullable()->after('item_number');
            $table->string('scoring_direction', 10)->nullable()->after('risk_answer');
            $table->enum('risk_answer', ['yes', 'no'])->nullable()->change();
        });

        Schema::table('assessment_responses', function (Blueprint $table) {
            $table->enum('answer', ['yes', 'no'])->nullable()->change();
            $table->string('likert_answer', 30)->nullable()->after('answer');
            $table->unsignedTinyInteger('item_score')->nullable()->after('is_risk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessment_responses', function (Blueprint $table) {
            $table->dropColumn(['likert_answer', 'item_score']);
        });

        Schema::table('checklist_items', function (Blueprint $table) {
            $table->dropColumn(['source_item_number', 'scoring_direction']);
        });

        Schema::table('instrument_versions', function (Blueprint $table) {
            $table->dropColumn(['response_format', 'scoring_config', 'source_reference']);
        });
    }
};
