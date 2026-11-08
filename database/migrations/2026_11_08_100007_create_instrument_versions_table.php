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
        Schema::create('instrument_versions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50);
            $table->string('name');
            $table->string('language', 10);
            $table->string('version_label', 100);
            $table->string('copyright_notice');
            $table->text('instructions')->nullable();
            $table->unsignedTinyInteger('min_age_months');
            $table->unsignedTinyInteger('max_age_months');
            $table->text('permission_reference')->nullable();
            $table->enum('status', ['draft', 'active', 'retired'])->default('draft');
            $table->timestamp('activated_at')->nullable();

            /**
             * Only one active version per instrument code and language.
             */
            $table->string('active_code', 50)
                ->nullable()
                ->storedAs("CASE WHEN status = 'active' THEN code ELSE NULL END");

            $table->timestamps();

            $table->unique(['code', 'language', 'version_label']);
            $table->unique(['active_code', 'language']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instrument_versions');
    }
};
