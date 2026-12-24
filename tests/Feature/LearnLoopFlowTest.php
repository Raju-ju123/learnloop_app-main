<?php

namespace Tests\Feature;

use App\Models\Availability;
use App\Models\Course;
use App\Models\MentorSession;
use App\Models\SessionRegistration;
use App\Models\StudyMatch;
use App\Models\User;
use App\Models\UserSkill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearnLoopFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_matching_finds_new_partner_when_one_active_match_already_exists(): void
    {
        $prog = Course::create(['code' => 'IF101', 'name' => 'Pemrograman Dasar']);
        $calc = Course::create(['code' => 'MA102', 'name' => 'Kalkulus']);

        $andi = User::factory()->create(['role' => 'student']);
        UserSkill::create(['user_id' => $andi->id, 'course_id' => $prog->id, 'type' => 'mastered', 'grade' => 'A']);
        UserSkill::create(['user_id' => $andi->id, 'course_id' => $calc->id, 'type' => 'needed']);
        Availability::create(['user_id' => $andi->id, 'day_of_week' => 'Senin', 'start_time' => '14:00', 'end_time' => '17:00']);

        $budi = User::factory()->create(['role' => 'student']);
        UserSkill::create(['user_id' => $budi->id, 'course_id' => $calc->id, 'type' => 'mastered', 'grade' => 'A-']);
        UserSkill::create(['user_id' => $budi->id, 'course_id' => $prog->id, 'type' => 'needed']);
        Availability::create(['user_id' => $budi->id, 'day_of_week' => 'Senin', 'start_time' => '15:00', 'end_time' => '18:00']);

        $citra = User::factory()->create(['role' => 'student']);
        UserSkill::create(['user_id' => $citra->id, 'course_id' => $calc->id, 'type' => 'mastered', 'grade' => 'A']);
        UserSkill::create(['user_id' => $citra->id, 'course_id' => $prog->id, 'type' => 'needed']);
        Availability::create(['user_id' => $citra->id, 'day_of_week' => 'Senin', 'start_time' => '14:30', 'end_time' => '16:30']);

        // First match: Andi & Budi
        $this->actingAs($andi)->post(route('matching.find'))->assertOk();
        $this->assertDatabaseHas('study_matches', [
            'student_a_id' => min($andi->id, $budi->id),
            'student_b_id' => max($andi->id, $budi->id),
        ]);

        // Second match: Andi should now match with Citra instead of being stuck on Budi
        $this->actingAs($andi)->post(route('matching.find'))->assertOk();
        $this->assertDatabaseHas('study_matches', [
            'student_a_id' => min($andi->id, $citra->id),
            'student_b_id' => max($andi->id, $citra->id),
        ]);
    }

    public function test_student_cannot_checkin_twice_for_same_session(): void
    {
        $course = Course::create(['code' => 'IF201', 'name' => 'Basis Data']);
        $mentor = User::factory()->create(['role' => 'mentor', 'is_verified_mentor' => true]);
        $student = User::factory()->create(['role' => 'student']);

        $session = MentorSession::create([
            'mentor_id' => $mentor->id,
            'course_id' => $course->id,
            'topic' => 'SQL Join',
            'location' => 'Perpus Lt 2',
            'session_date' => now()->toDateString(),
            'start_time' => now()->subMinutes(5)->format('H:i'),
            'end_time' => now()->addMinutes(55)->format('H:i'),
            'max_quota' => 5,
        ]);

        SessionRegistration::create([
            'session_id' => $session->id,
            'student_id' => $student->id,
        ]);

        $this->actingAs($student)
            ->post(route('sessions.checkin', $session))
            ->assertSessionHas('success');

        $this->actingAs($student)
            ->post(route('sessions.checkin', $session))
            ->assertSessionHas('error');
    }

    public function test_all_three_role_dashboards_and_chat_render_successfully(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $otherStudent = User::factory()->create(['role' => 'student']);
        $mentor = User::factory()->create(['role' => 'mentor', 'is_verified_mentor' => true]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($student)->get(route('dashboard'))->assertOk();
        $this->actingAs($student)->get(route('chat.index'))->assertOk();
        $this->actingAs($student)->get(route('student.partners'))->assertOk();
        $this->actingAs($student)->get(route('student.notifications'))->assertOk();
        $this->actingAs($student)->get(route('student.profile.edit'))->assertOk();
        $this->actingAs($student)->get(route('sessions.index'))->assertOk();
        $this->actingAs($student)->get(route('sessions.index', ['q' => 'Basis Data', 'only_available' => 1]))->assertOk();

        $this->actingAs($mentor)->get(route('dashboard'))->assertOk();
        $this->actingAs($mentor)->get(route('chat.index'))->assertOk();
        $this->actingAs($mentor)->get(route('mentor.profile.edit'))->assertOk();
        $this->actingAs($mentor)->get(route('mentor.notifications'))->assertOk();

        $this->actingAs($admin)->get(route('admin.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.notifications'))->assertOk();
        $this->actingAs($admin)->get(route('admin.mentors'))->assertOk();
        $this->actingAs($admin)->get(route('admin.mentors.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users'))->assertOk();
        $this->actingAs($admin)->get(route('admin.students.show', $student))->assertOk();
    }
}
