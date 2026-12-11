<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * An optional voice note recorded by the observer, kept in private storage. Additive only.
     */
    public function up(): void
    {
        Schema::table('observation_reports', function (Blueprint $table) {
            $table->string('voice_note_path', 255)->nullable()->after('content');
            $table->string('voice_note_mime', 60)->nullable()->after('voice_note_path');
            $table->unsignedSmallInteger('voice_note_seconds')->nullable()->after('voice_note_mime');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('observation_reports', function (Blueprint $table) {
            $table->dropColumn(['voice_note_path', 'voice_note_mime', 'voice_note_seconds']);
        });
    }
};
