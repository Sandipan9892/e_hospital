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
    Schema::create('patients', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->text('first_name');
        $table->text('last_name')->nullable();
        $table->text('aadhar')->nullable(); // Added for your UI
        $table->text('dob')->nullable();
        $table->text('email')->nullable();
        $table->text('phone')->nullable();
        $table->text('password')->nullable();
        $table->text('blood_group')->nullable();
        
        // Metrics
        $table->string('height')->nullable();
        $table->string('weight')->nullable();
        $table->string('bp')->nullable();
        $table->string('heart_rate')->nullable();
        $table->string('sugar_level')->nullable();

        // JSONB for the dynamic History & Genetics rows
        $table->jsonb('medical_history')->nullable(); 

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
