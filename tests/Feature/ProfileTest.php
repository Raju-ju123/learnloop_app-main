<?php

namespace Tests\Feature;

use App\Models\Availability;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_skills_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('profile.skills.edit'));

        $response->assertOk();
    }

    public function test_profile_skills_and_availability_can_be_updated(): void
    {
        $user = User::factory()->create();
        $courseA = Course::create(['code' => 'IF101', 'name' => 'Pemrograman Dasar']);
        $courseB = Course::create(['code' => 'MA102', 'name' => 'Kalkulus']);

        $response = $this
            ->actingAs($user)
            ->post(route('profile.skills.update'), [
                'mastered_courses' => [$courseA->id],
                'grades' => [$courseA->id => 'A'],
                'needed_courses' => [$courseB->id],
                'day_of_week' => 'Senin',
                'start_time' => '14:00',
                'end_time' => '16:00',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.skills.edit'));

        $this->assertDatabaseHas('user_skills', [
            'user_id' => $user->id,
            'course_id' => $courseA->id,
            'type' => 'mastered',
            'grade' => 'A',
        ]);

        $this->assertDatabaseHas('user_skills', [
            'user_id' => $user->id,
            'course_id' => $courseB->id,
            'type' => 'needed',
        ]);

        $this->assertDatabaseHas('availabilities', [
            'user_id' => $user->id,
            'day_of_week' => 'Senin',
            'start_time' => '14:00',
            'end_time' => '16:00',
        ]);
    }

    public function test_duplicate_availability_slot_is_not_created(): void
    {
        $user = User::factory()->create();

        Availability::create([
            'user_id' => $user->id,
            'day_of_week' => 'Senin',
            'start_time' => '14:00',
            'end_time' => '16:00',
        ]);

        $this->actingAs($user)->post(route('profile.skills.update'), [
            'day_of_week' => 'Senin',
            'start_time' => '14:00',
            'end_time' => '16:00',
        ]);

        $this->assertSame(1, Availability::where('user_id', $user->id)->count());
    }

    public function test_user_can_delete_own_availability(): void
    {
        $user = User::factory()->create();
        $slot = Availability::create([
            'user_id' => $user->id,
            'day_of_week' => 'Selasa',
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);

        $response = $this
            ->actingAs($user)
            ->delete(route('profile.availabilities.destroy', $slot));

        $response->assertRedirect(route('profile.skills.edit'));
        $this->assertDatabaseMissing('availabilities', ['id' => $slot->id]);
    }
}
