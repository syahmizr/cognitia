<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Structured observation template. Prompts are managed by the administrator and are
 * never scored; they only organise the supplementary observations by area.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('observation_prompts', function (Blueprint $table) {
            $table->id();
            $table->string('area', 100);
            $table->text('prompt');
            $table->text('help_text')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('observation_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('observation_report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('observation_prompt_id')->nullable()->constrained()->nullOnDelete();
            $table->string('area_snapshot', 100);
            $table->text('prompt_snapshot');
            $table->text('response');
            $table->timestamps();
        });

        Schema::table('observation_reports', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observation_responses');
        Schema::dropIfExists('observation_prompts');
    }
};
