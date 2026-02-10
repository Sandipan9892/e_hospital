<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            // ID using UUID
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));

            // Identity - Changed to TEXT for Encryption Support
            $table->text('first_name');
            $table->text('last_name')->nullable();
            $table->text('gender')->nullable();
            $table->text('date_of_birth')->nullable(); // Encrypted dates should be text
            $table->text('phone')->nullable();
            
            // Email is NOT encrypted in your model, so keep as string for indexing/login
            $table->string('email', 150)->unique();
            
            $table->text('address')->nullable();

            // Login - Password is hashed, fits in a standard string
            $table->string('password'); 

            // Professional - Changed to TEXT for Encryption Support
            $table->text('specialty')->nullable();
            $table->text('qualifications')->nullable();
            $table->text('years_experience')->nullable(); // Encrypted numbers should be text
            $table->text('license_number')->nullable(); // Removed unique() because encrypted values vary

            // Availability / Status
            $table->text('current_status')->nullable(); 

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};