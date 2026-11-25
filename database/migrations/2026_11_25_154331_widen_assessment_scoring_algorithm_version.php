<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The scoring-procedure label stored with each assessment can be longer than 50 characters
 * (the M-CHAT-R label is 64), which MySQL rejected on submission. Widening the column keeps
 * every existing value and loses nothing.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->string('scoring_algorithm_version', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->string('scoring_algorithm_version', 50)->nullable()->change();
        });
    }
};
