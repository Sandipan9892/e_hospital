<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Create the new locations table first
        Schema::create('doctor_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('doctor_id')->constrained()->onDelete('cascade');
            $table->string('location_name');
            $table->string('google_place_id')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->json('weekly_schedule')->nullable();
            $table->boolean('is_emergency')->default(false);
            $table->timestamps();
        });
    
        // Update the doctors table
        Schema::table('doctors', function (Blueprint $table) {
            // Drop the old single-location columns
            $table->dropColumn(['address', 'map_url']);
            
            // Convert specialty and license_number to searchable strings
            // Note: You may need to manually decrypt existing data before this step
            $table->string('specialty')->change();
            $table->string('license_number')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
