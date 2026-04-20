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
        Schema::create('training_courses_enrolments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('StudentID')->references('id')->on('students')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('training_courses_id')->references('id')->on('training_courses')->onUpdate
            ('cascade')->onDelete('cascade');
            $table->date('enrolments_date')->comment('Training course record date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_courses_enrolments');
    }
};
