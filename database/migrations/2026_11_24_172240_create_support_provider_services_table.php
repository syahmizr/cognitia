<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Each service a provider offers, attached explicitly with the evidence for it.
     */
    public function up(): void
    {
        Schema::create('support_provider_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_provider_id')->constrained()->cascadeOnDelete();
            $table->string('stage', 30);
            $table->string('specialty', 40);
            $table->string('evidence', 500)->nullable();
            $table->date('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['support_provider_id', 'specialty']);
            $table->index(['stage', 'specialty']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_provider_services');
    }
};
