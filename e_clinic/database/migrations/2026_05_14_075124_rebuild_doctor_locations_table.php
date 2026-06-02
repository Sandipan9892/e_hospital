<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('doctor_locations', function (Blueprint $table) {
            // 1. Remove all the separate columns that are now going into locations_data
            $oldColumns = [
                'location_name', 
                'google_place_id', 
                'is_emergency', 
                'latitude', 
                'longitude', 
                'weekly_schedule'
            ];

            foreach ($oldColumns as $column) {
                if (Schema::hasColumn('doctor_locations', $column)) {
                    $table->dropColumn($column);
                }
            }

            // 2. Add the clean "Single Index" structure
            if (!Schema::hasColumn('doctor_locations', 'locations_data')) {
                $table->json('locations_data')->nullable();
            }

            // 3. Add current_status if it's missing from this specific table
            if (!Schema::hasColumn('doctor_locations', 'current_status')) {
                $table->string('current_status')->default('available')->after('doctor_id');
            }
        });
    }

    public function down() {
        Schema::table('doctor_locations', function (Blueprint $table) {
            $table->dropColumn(['locations_data', 'current_status']);
        });
    }
};