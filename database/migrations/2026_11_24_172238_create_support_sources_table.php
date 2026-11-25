<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Where listings come from, and what Cognitia is allowed to do with each source.
     */
    public function up(): void
    {
        Schema::create('support_sources', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique();
            $table->string('name', 150);
            $table->string('url', 255)->nullable();
            $table->string('description', 500)->nullable();
            $table->string('licence_note', 500)->nullable();
            $table->string('permission_status', 30);
            $table->string('permission_reference', 255)->nullable();
            $table->boolean('is_register')->default(false);
            $table->date('dataset_date')->nullable();
            $table->timestamp('last_imported_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_sources');
    }
};
