<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'semester')) {
                $table->unsignedTinyInteger('semester')->nullable()->after('nim');
            }
            if (!Schema::hasColumn('users', 'age')) {
                $table->unsignedTinyInteger('age')->nullable()->after('semester');
            }
            if (!Schema::hasColumn('users', 'mentor_status')) {
                $table->string('mentor_status', 20)->default('none')->after('is_verified_mentor');
            }
        });
        if (!Schema::hasTable('mentor_applications')) {
            Schema::create('mentor_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('mastered_courses_text');
                $table->string('teaching_course_name');
                $table->foreignId('teaching_course_id')->nullable()->constrained('courses')->nullOnDelete();
                $table->string('grade_or_proof', 100)->nullable();
                $table->text('teaching_plan')->nullable();
                $table->string('status', 20)->default('pending');
                $table->text('admin_note')->nullable();
                $table->timestamps();
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('mentor_applications');
        Schema::table('users', function (Blueprint $table) {
            foreach (['semester', 'age', 'mentor_status'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};