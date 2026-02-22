<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            // Add new columns safely
            $table->text('gender')->nullable();
            $table->jsonb('allergies')->nullable();
            $table->jsonb('chronic_diseases')->nullable();
            
            // Rename medical_history to family_history if it exists, otherwise add it
            if (Schema::hasColumn('patients', 'medical_history')) {
                $table->renameColumn('medical_history', 'family_history');
            } else {
                $table->jsonb('family_history')->nullable();
            }
        });
    }
    
    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['gender', 'allergies', 'chronic_diseases']);
            $table->renameColumn('family_history', 'medical_history');
        });
    }
};
