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
        Schema::create('child_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('invited_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('email');
            $table->enum('role', ['caregiver', 'educator', 'other_observer']);
            $table->string('relationship_label', 100)->nullable();
            $table->char('token_hash', 64)->unique();
            $table->enum('status', ['pending', 'accepted', 'revoked', 'expired'])->default('pending');
            $table->timestamp('expires_at')->index();
            $table->foreignId('accepted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('revoked_at')->nullable();

            /**
             * Only one pending invitation may exist per email address for a child.
             * Non-pending rows produce NULL, which a unique index ignores.
             */
            $table->unsignedBigInteger('pending_child_profile_id')
                ->nullable()
                ->storedAs("CASE WHEN status = 'pending' THEN child_profile_id ELSE NULL END");

            $table->timestamps();

            $table->unique(['pending_child_profile_id', 'email']);
            $table->index(['email', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('child_invitations');
    }
};
