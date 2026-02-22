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
        Schema::create('patient_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('patient_id'); // Link to the Patient
            $table->uuid('doctor_id');  // Link to the Doctor who archived it
            
            // Report Content (Encrypted)
            $table->text('doctor_name'); 
            $table->text('report_title');
            $table->text('findings');
            $table->text('lab_facility');
            
            $table->timestamps();
        
            // Foreign Key constraints
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_reports');
    }
};
