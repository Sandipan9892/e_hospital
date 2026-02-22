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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('patient_id')->nullable(); // Can be null for guests
            $table->json('symptoms_yes');  // Stores the array of 'Yes' answers
            $table->json('symptoms_no');   // Stores the array of 'No' answers
            $table->string('ai_prediction');
            $table->string('status')->default('pending'); // 'pending' or 'verified'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
