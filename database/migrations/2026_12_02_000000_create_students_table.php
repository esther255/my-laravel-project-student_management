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
        Schema::create('students', function (Blueprint $table) {
            $table->id();                                   // BIGINT, PK, auto increment
            $table->string('student_name', 100);            // VARCHAR(100)
            $table->string('registration_number', 50);      // VARCHAR(50)
            $table->string('email', 100);                   // VARCHAR(100)
            $table->string('gender', 10);                   // VARCHAR(10)
            $table->timestamps();                           // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
