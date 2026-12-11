<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Opening hours and a short services note for listings, saved places, correction reports
     * from families, and a log of directory imports. Additive only.
     */
    public function up(): void
    {
        Schema::table('support_providers', function (Blueprint $table) {
            $table->string('operating_hours', 255)->nullable()->after('website');
            $table->string('services_summary', 500)->nullable()->after('operating_hours');
        });

        Schema::create('saved_support_providers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('support_provider_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'support_provider_id']);
        });

        Schema::create('support_provider_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_provider_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reported_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('issue', 30);
            $table->string('details', 1000)->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('review_note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('support_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_source_id')->constrained()->restrictOnDelete();
            $table->foreignId('imported_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('file_name', 255)->nullable();
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('updated_count')->default(0);
            $table->unsignedInteger('inactivated_count')->default(0);
            $table->unsignedInteger('skipped_count')->default(0);
            $table->json('errors')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_imports');
        Schema::dropIfExists('support_provider_corrections');
        Schema::dropIfExists('saved_support_providers');

        Schema::table('support_providers', function (Blueprint $table) {
            $table->dropColumn(['operating_hours', 'services_summary']);
        });
    }
};
