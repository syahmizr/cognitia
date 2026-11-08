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
        Schema::create('rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rule_set_id')->constrained()->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name');
            $table->unsignedSmallInteger('priority')->default(100);
            $table->enum('concludes_risk_level', ['low', 'medium', 'high']);
            $table->enum('concludes_outcome', ['no_further_action', 'rescreen_after_24_months', 'followup_required', 'refer']);
            $table->foreignId('recommendation_id')->constrained()->cascadeOnDelete();
            $table->text('explanation');
            $table->string('source_reference')->nullable();
            $table->timestamps();

            $table->unique(['rule_set_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rules');
    }
};
