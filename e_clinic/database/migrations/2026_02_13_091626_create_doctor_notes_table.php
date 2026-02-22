<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
        Schema::create('doctor_notes', function (Blueprint $table) {
            $table->id();
            $table->uuid('doctor_id'); // Link to your doctor
            $table->string('title')->nullable();
            $table->text('content');
            $table->timestamps(); // This automatically handles date and time
            
            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_notes');
    }
};
