<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Approximate postcode centres, derived from the MoH facility coordinates, so a postcode
     * search never needs an outside geocoding service.
     */
    public function up(): void
    {
        Schema::create('postcode_areas', function (Blueprint $table) {
            $table->string('postcode', 5)->primary();
            $table->decimal('latitude', 9, 6);
            $table->decimal('longitude', 9, 6);
            $table->string('district', 100)->nullable();
            $table->string('state', 60)->nullable();
            $table->unsignedInteger('facility_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postcode_areas');
    }
};
