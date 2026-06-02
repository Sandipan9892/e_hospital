<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('doctor_locations', function (Blueprint $table) {
            // Drop old coordinate columns
            if (Schema::hasColumn('doctor_locations', 'latitude')) {
                $table->dropColumn(['latitude', 'longitude']);
            }
            // Ensure JSON support for the dictionary structure
            $table->json('weekly_schedule')->nullable()->change();
            // Add emergency column if missing
            if (!Schema::hasColumn('doctor_locations', 'is_emergency')) {
                $table->boolean('is_emergency')->default(false)->after('google_place_id');
            }
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->string('specialty')->change();
            $table->string('license_number')->change();
        });
    }

    public function down() {
        // Safe to leave empty for this patch
    }
};