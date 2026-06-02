<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('doctors', function (Blueprint $table) {
            // Adds the status column; default is 'available' (ACTIVE)
            if (!Schema::hasColumn('doctors', 'current_status')) {
                $table->string('current_status')->default('available')->after('specialty');
            }
        });
    }

    public function down() {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn('current_status');
        });
    }
};