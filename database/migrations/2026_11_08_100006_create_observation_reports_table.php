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
        Schema::create('observation_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('child_member_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('observer_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('observer_role', ['parent', 'caregiver', 'educator', 'other_observer']);
            $table->string('observer_name');
            $table->string('relationship_label', 100)->nullable();
            $table->date('observed_on');
            $table->enum('environment', ['home', 'childcare_school', 'community', 'other']);
            $table->string('environment_detail')->nullable();
            $table->text('content');
            $table->foreignId('supersedes_id')->nullable()->constrained('observation_reports')->nullOnDelete();
            $table->timestamp('submitted_at');
            $table->timestamps();

            $table->index(['child_profile_id', 'observed_on']);
            $table->index('observer_user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observation_reports');
    }
};
