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
        Schema::create('child_members', function (Blueprint $table) {
            $table->id();
            /**
             * MySQL forbids cascading actions on base columns of stored generated
             * columns, so deletions are performed explicitly by the application.
             */
            $table->foreignId('child_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->enum('role', ['parent', 'caregiver', 'educator', 'other_observer']);
            $table->string('relationship_label', 100)->nullable();
            $table->enum('status', ['active', 'revoked'])->default('active');
            $table->foreignId('child_invitation_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('joined_at');
            $table->timestamp('revoked_at')->nullable();
            $table->foreignId('revoked_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            /**
             * Panel requirement 1: a non-administrator account may be linked to only
             * one child at a time. Revoked rows produce NULL and are ignored by the index.
             */
            $table->unsignedBigInteger('active_user_id')
                ->nullable()
                ->storedAs("CASE WHEN status = 'active' THEN user_id ELSE NULL END")
                ->unique();

            /**
             * Panel requirement 2: every child has exactly one primary parent.
             */
            $table->unsignedBigInteger('parent_child_profile_id')
                ->nullable()
                ->storedAs("CASE WHEN role = 'parent' THEN child_profile_id ELSE NULL END")
                ->unique();

            $table->timestamps();

            $table->index(['child_profile_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('child_members');
    }
};
