<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            // We use text() instead of string() because Google Maps URLs can be very long
            // nullable() allows existing doctors to have an empty value initially
            $table->text('map_url')->nullable()->after('phone'); 
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn('map_url');
        });
    }
};