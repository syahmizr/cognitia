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
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rule_set_id')->constrained()->cascadeOnDelete();
            $table->string('code', 50);
            $table->string('title');
            $table->text('explanation');
            $table->text('recommendation_text');
            $table->timestamps();

            $table->unique(['rule_set_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
