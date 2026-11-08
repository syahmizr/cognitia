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
        Schema::create('checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_version_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('item_number');
            $table->text('question_text');
            $table->text('example_text')->nullable();
            $table->enum('risk_answer', ['yes', 'no']);
            $table->timestamps();

            $table->unique(['instrument_version_id', 'item_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checklist_items');
    }
};
