<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        // 1. Clean up the old doctor_locations table (or drop it if you no longer need it)
        Schema::table('doctor_locations', function (Blueprint $table) {
            // Drop columns that are now being moved into the JSON index
            $columnsToDrop = ['latitude', 'longitude', 'google_place_id', 'is_emergency', 'weekly_schedule', 'location_name'];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('doctor_locations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        // 2. Setup the Doctor table for the new "Single Index" structure
        Schema::table('doctors', function (Blueprint $table) {
            // This column will store the entire array of clinic dictionaries
            if (!Schema::hasColumn('doctors', 'locations_data')) {
                $table->json('locations_data')->nullable()->after('current_status');
            }

            // Keep these as strings as per your previous migration
            $table->string('specialty')->change();
            $table->string('license_number')->change();
        });
    }

    public function down() {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn('locations_data');
        });
    }
};