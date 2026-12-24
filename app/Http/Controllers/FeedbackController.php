<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\MentorSession;
use App\Models\SessionRegistration;
use App\Models\StudyMatch;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'target_type' => 'required|in:match,session',
            'target_id' => 'required|integer|min:1',
            'recipient_user_id' => 'required|integer|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $senderId = $request->user()->id;
        $recipientId = (int) $validated['recipient_user_id'];

        if ($senderId === $recipientId) {
            return back()->with('error', 'Anda tidak bisa memberi feedback kepada diri sendiri.');
        }

        if ($validated['target_type'] === 'match') {
            $match = StudyMatch::findOrFail($validated['target_id']);
            $participants = [(int) $match->student_a_id, (int) $match->student_b_id];

            if (!in_array($senderId, $participants) || !in_array($recipientId, $participants)) {
                abort(403, 'Peserta match tidak valid.');
            }

            if ($match->status !== 'completed') {
                return back()->with('error', 'Feedback match hanya bisa dikirim setelah sesi berstatus COMPLETED.');
            }
        } else {
            $session = MentorSession::findOrFail($validated['target_id']);

            if ((int) $session->mentor_id !== $recipientId) {
                return back()->with('error', 'Penerima feedback sesi harus mentor sesi tersebut.');
            }

            $isCheckedIn = SessionRegistration::where('session_id', $session->id)
                ->where('student_id', $senderId)
                ->where('checked_in', true)
                ->exists();

            if (!$isCheckedIn) {
                return back()->with('error', 'Feedback sesi hanya bisa dikirim setelah Anda melakukan check-in kehadiran.');
            }
        }

        $alreadySent = Feedback::where('target_type', $validated['target_type'])
            ->where('target_id', $validated['target_id'])
            ->where('sender_id', $senderId)
            ->exists();

        if ($alreadySent) {
            return back()->with('error', 'Anda sudah pernah mengirim feedback untuk sesi/match ini.');
        }

        Feedback::create([
            'target_type' => $validated['target_type'],
            'target_id' => $validated['target_id'],
            'recipient_user_id' => $recipientId,
            'sender_id' => $senderId,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih! Rating masuk ke mentor dan komentar tersimpan anonim khusus Kaprodi/Admin.');
    }
}