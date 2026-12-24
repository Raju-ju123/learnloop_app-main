<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use App\Models\Course;
use App\Models\UserSkill;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileSkillController extends Controller
{
    private const VALID_DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    private const VALID_GRADES = ['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C'];

    public function edit(Request $request)
    {
        $user = $request->user()->load(['skills', 'availabilities']);
        $courses = Course::all();
        $days = self::VALID_DAYS;
        $grades = self::VALID_GRADES;

        return view('profile.edit', compact('user', 'courses', 'days', 'grades'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'mastered_courses' => 'nullable|array',
            'mastered_courses.*' => 'integer|exists:courses,id',
            'grades' => 'nullable|array',
            'grades.*' => ['nullable', Rule::in(self::VALID_GRADES)],
            'needed_courses' => 'nullable|array',
            'needed_courses.*' => 'integer|exists:courses,id',
            'day_of_week' => ['nullable', Rule::in(self::VALID_DAYS)],
            'start_time' => 'nullable|date_format:H:i|required_with:day_of_week,end_time',
            'end_time' => 'nullable|date_format:H:i|after:start_time|required_with:day_of_week,start_time',
        ]);

        $masteredIds = array_map('intval', $validated['mastered_courses'] ?? []);
        $neededIds = array_values(array_diff(array_map('intval', $validated['needed_courses'] ?? []), $masteredIds));

        UserSkill::where('user_id', $user->id)->delete();

        foreach ($masteredIds as $courseId) {
            UserSkill::create([
                'user_id' => $user->id,
                'course_id' => $courseId,
                'type' => 'mastered',
                'grade' => $validated['grades'][$courseId] ?? null,
            ]);
        }

        foreach ($neededIds as $courseId) {
            UserSkill::create([
                'user_id' => $user->id,
                'course_id' => $courseId,
                'type' => 'needed',
            ]);
        }

        if (!empty($validated['day_of_week']) && !empty($validated['start_time']) && !empty($validated['end_time'])) {
            $alreadyExists = Availability::where('user_id', $user->id)
                ->where('day_of_week', $validated['day_of_week'])
                ->where('start_time', $validated['start_time'])
                ->where('end_time', $validated['end_time'])
                ->exists();

            if (!$alreadyExists) {
                Availability::create([
                    'user_id' => $user->id,
                    'day_of_week' => $validated['day_of_week'],
                    'start_time' => $validated['start_time'],
                    'end_time' => $validated['end_time'],
                ]);
            }
        }

        return redirect()->route('profile.skills.edit')->with('success', 'Profil keahlian & jadwal berhasil disimpan!');
    }

    public function destroyAvailability(Request $request, Availability $availability)
    {
        if ((int) $availability->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        $availability->delete();

        return redirect()->route('profile.skills.edit')->with('success', 'Slot jadwal luang dihapus.');
    }
}