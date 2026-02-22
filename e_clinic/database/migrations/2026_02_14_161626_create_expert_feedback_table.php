<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expert_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id');
            $table->string('final_diagnosis');
            $table->json('corrected_vector'); // Stores the 0/1 symptom changes
            $table->text('doctor_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expert_feedback');
    }
};
