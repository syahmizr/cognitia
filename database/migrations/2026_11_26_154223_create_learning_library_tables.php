<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The parent resource library (links to trusted publishers), the activity library, and
     * each signed-in user's saved, viewed and finished Learning Hub items. None of these
     * tables holds information about a child.
     */
    public function up(): void
    {
        Schema::create('learning_resources', function (Blueprint $table) {
            $table->id();
            $table->string('collection', 40)->nullable()->index();
            $table->string('category', 40)->index();
            $table->json('title');
            $table->json('description');
            $table->json('audience')->nullable();
            $table->string('publisher', 150);
            $table->string('url', 500);
            $table->string('language', 20);
            $table->date('published_on')->nullable();
            $table->date('verified_on');
            $table->string('licence_note', 300)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->foreignId('updated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('parent_activities', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->json('title');
            $table->json('summary');
            $table->string('area', 40)->index();
            $table->string('setting', 30);
            $table->unsignedSmallInteger('min_age_months');
            $table->unsignedSmallInteger('max_age_months');
            $table->json('materials')->nullable();
            $table->unsignedSmallInteger('duration_minutes');
            $table->json('instructions');
            $table->json('guidance');
            $table->json('safety');
            $table->string('source_title', 200);
            $table->string('source_url', 500);
            $table->string('reviewed_by', 150)->nullable();
            $table->date('reviewed_on')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->foreignId('updated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('learning_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 20);
            $table->string('item_type', 20);
            $table->string('item_key', 120);
            $table->string('title', 200)->nullable();
            $table->string('url', 500)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'kind', 'item_type', 'item_key'], 'learning_activities_item_unique');
            $table->index(['user_id', 'kind', 'updated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_activities');
        Schema::dropIfExists('parent_activities');
        Schema::dropIfExists('learning_resources');
    }
};
