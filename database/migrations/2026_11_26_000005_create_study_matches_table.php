<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('study_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_a_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_b_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_a_teaches_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('course_b_teaches_id')->constrained('courses')->cascadeOnDelete();
            $table->string('matched_day');
            $table->string('matched_time_slot');
            $table->enum('status', ['pending', 'accepted', 'completed'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_matches');
    }
};
