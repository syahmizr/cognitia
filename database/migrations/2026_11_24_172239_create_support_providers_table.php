<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Places and practitioners families can contact. Holds no information about any user or child.
     */
    public function up(): void
    {
        Schema::create('support_providers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_source_id')->constrained()->restrictOnDelete();
            $table->string('external_ref', 60)->nullable();
            $table->string('name', 200);
            $table->string('provider_type', 30);
            $table->string('facility_type_raw', 120)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('postcode', 5)->nullable()->index();
            $table->string('district', 100)->nullable();
            $table->string('state', 60)->nullable();
            $table->string('phone', 60)->nullable();
            $table->string('website', 255)->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->string('verification_status', 30);
            $table->string('register_name', 120)->nullable();
            $table->string('register_number', 60)->nullable();
            $table->date('verified_at')->nullable();
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['support_source_id', 'external_ref']);
            $table->index(['state', 'district']);
            $table->index(['latitude', 'longitude']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_providers');
    }
};
