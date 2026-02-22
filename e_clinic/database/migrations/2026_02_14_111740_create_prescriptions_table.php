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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('patient_id'); // Real Patient UUID
            $table->uuid('doctor_id');  // Logged in Doctor UUID
            
            $table->text('doctor_name');
            $table->text('diagnosis');
            
            // This stores: [{name, dose, duration, timing, food}, ...]
            $table->jsonb('medicines'); 
            
            $table->text('additional_advice')->nullable();
            $table->timestamps();
        
            // Foreign keys for data integrity
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
