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
        Schema::create('rule_sets', function (Blueprint $table) {
            $table->id();
            $table->string('instrument_code', 50);
            $table->string('name');
            $table->string('version_label', 100);
            $table->text('source_reference')->nullable();
            $table->enum('status', ['draft', 'active', 'retired'])->default('draft');
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('activated_at')->nullable();

            /**
             * Only one active rule set per instrument.
             */
            $table->string('active_instrument_code', 50)
                ->nullable()
                ->storedAs("CASE WHEN status = 'active' THEN instrument_code ELSE NULL END")
                ->unique();

            $table->timestamps();

            $table->unique(['instrument_code', 'version_label']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rule_sets');
    }
};
