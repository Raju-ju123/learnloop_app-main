<?php

namespace App\Services;

use App\Models\MentorSession;
use App\Models\StudyMatch;
use App\Models\User;
use Carbon\Carbon;

class MatchingService
{
    public function findMatchOrFallback(User $student): array
    {
        $aMasteredIds = $student->masteredSkills()->pluck('course_id')->map(fn ($id) => (int) $id)->toArray();
        $aNeededIds = $student->neededSkills()->pluck('course_id')->map(fn ($id) => (int) $id)->toArray();
        $aSlots = $student->availabilities;

        if (empty($aMasteredIds) || empty($aNeededIds) || $aSlots->isEmpty()) {
            return [
                'status' => 'incomplete_profile',
                'message' => 'Lengkapi mata kuliah yang dikuasai, dibutuhkan, dan jadwal luang terlebih dahulu.',
                'match' => null,
                'fallback_sessions' => collect(),
            ];
        }

        $candidates = User::where('id', '!=', $student->id)
            ->where('role', '!=', 'admin')
            ->with(['skills', 'availabilities'])
            ->get();

        $existingActiveMatch = null;

        foreach ($candidates as $candidate) {
            $bMasteredIds = $candidate->skills->where('type', 'mastered')->pluck('course_id')->map(fn ($id) => (int) $id)->toArray();
            $bNeededIds = $candidate->skills->where('type', 'needed')->pluck('course_id')->map(fn ($id) => (int) $id)->toArray();

            $bCanTeachA = array_values(array_intersect($aNeededIds, $bMasteredIds));
            $aCanTeachB = array_values(array_intersect($bNeededIds, $aMasteredIds));

            if (empty($bCanTeachA) || empty($aCanTeachB)) {
                continue;
            }

            $overlap = $this->findScheduleOverlap($aSlots, $candidate->availabilities);
            if (!$overlap) {
                continue;
            }

            // Normalkan urutan pasangan (min_id, max_id) agar tidak tercipta baris terbalik duplikat
            [$firstId, $secondId, $firstTeaches, $secondTeaches] = $student->id < $candidate->id
                ? [$student->id, $candidate->id, $aCanTeachB[0], $bCanTeachA[0]]
                : [$candidate->id, $student->id, $bCanTeachA[0], $aCanTeachB[0]];

            $existing = StudyMatch::where('student_a_id', $firstId)
                ->where('student_b_id', $secondId)
                ->whereIn('status', ['pending', 'accepted'])
                ->first();

            // Prioritaskan mencari kandidat baru jika sudah ada match aktif dengan kandidat ini
            if ($existing) {
                $existingActiveMatch ??= $existing;
                continue;
            }

            // Jika pasangan ini sudah pernah completed, cari kandidat lain dulu
            $alreadyCompleted = StudyMatch::where('student_a_id', $firstId)
                ->where('student_b_id', $secondId)
                ->where('status', 'completed')
                ->exists();

            if ($alreadyCompleted) {
                continue;
            }

            $match = StudyMatch::create([
                'student_a_id' => $firstId,
                'student_b_id' => $secondId,
                'course_a_teaches_id' => $firstTeaches,
                'course_b_teaches_id' => $secondTeaches,
                'matched_day' => $overlap['day'],
                'matched_time_slot' => $overlap['slot'],
                'status' => 'pending',
            ]);

            return [
                'status' => 'matched',
                'message' => 'Partner belajar saling melengkapi ditemukan!',
                'match' => $match->load(['studentA', 'studentB', 'courseATeaches', 'courseBTeaches']),
                'fallback_sessions' => collect(),
            ];
        }

        if ($existingActiveMatch) {
            return [
                'status' => 'matched',
                'message' => 'Anda sudah memiliki partner belajar aktif yang cocok.',
                'match' => $existingActiveMatch->load(['studentA', 'studentB', 'courseATeaches', 'courseBTeaches']),
                'fallback_sessions' => collect(),
            ];
        }

        $fallbackSessions = MentorSession::with(['mentor', 'course', 'registrations'])
            ->withCount('registrations')
            ->whereIn('course_id', $aNeededIds)
            ->whereDate('session_date', '>=', today())
            ->get()
            ->filter(fn ($session) => $session->remainingQuota() > 0);

        return [
            'status' => 'fallback',
            'message' => 'Belum ada pasangan 1-on-1 dengan jadwal cocok. Anda diarahkan ke sesi mentor terverifikasi.',
            'match' => null,
            'fallback_sessions' => $fallbackSessions,
        ];
    }

    private function findScheduleOverlap($slotsA, $slotsB): ?array
    {
        foreach ($slotsA as $slotA) {
            foreach ($slotsB as $slotB) {
                if (strtolower($slotA->day_of_week) !== strtolower($slotB->day_of_week)) {
                    continue;
                }

                $startA = Carbon::parse($slotA->start_time);
                $endA = Carbon::parse($slotA->end_time);
                $startB = Carbon::parse($slotB->start_time);
                $endB = Carbon::parse($slotB->end_time);

                $latestStart = $startA->gt($startB) ? $startA : $startB;
                $earliestEnd = $endA->lt($endB) ? $endA : $endB;

                if ($latestStart->diffInMinutes($earliestEnd, false) >= 60) {
                    return [
                        'day' => $slotA->day_of_week,
                        'slot' => $latestStart->format('H:i') . ' - ' . $earliestEnd->format('H:i'),
                    ];
                }
            }
        }

        return null;
    }
}