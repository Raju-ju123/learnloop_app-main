<?php

namespace App\Http\Controllers;

use App\Models\MatchMessage;
use App\Models\StudyMatch;
use App\Services\MatchingService;
use Illuminate\Http\Request;

class MatchingController extends Controller
{
    public function index()
    {
        return view('matching.index', ['result' => null]);
    }

    public function find(Request $request, MatchingService $matchingService)
    {
        $result = $matchingService->findMatchOrFallback($request->user());
        return view('matching.index', compact('result'));
    }

    public function accept(Request $request, StudyMatch $match)
    {
        $userId = (int) $request->user()->id;

        if (!in_array($userId, [(int) $match->student_a_id, (int) $match->student_b_id], true)) {
            abort(403, 'Anda bukan peserta dari match ini.');
        }

        if ($match->status !== 'pending') {
            return back()->with('error', 'Match hanya bisa diterima jika statusnya masih PENDING.');
        }

        $match->update(['status' => 'accepted']);

        return redirect()->route('dashboard')->with('success', 'Sesi belajar 1-on-1 dikonfirmasi!');
    }

    public function complete(Request $request, StudyMatch $match)
    {
        $userId = (int) $request->user()->id;

        if (!in_array($userId, [(int) $match->student_a_id, (int) $match->student_b_id], true)) {
            abort(403, 'Anda bukan peserta dari match ini.');
        }

        if ($match->status !== 'accepted') {
            return back()->with('error', 'Match harus berstatus ACCEPTED sebelum ditandai selesai.');
        }

        $match->update(['status' => 'completed']);

        return back()->with('success', 'Sesi selesai! Silakan isi feedback anonim.');
    }

    public function sendMessage(Request $request, StudyMatch $match)
    {
        $userId = (int) $request->user()->id;

        if (!in_array($userId, [(int) $match->student_a_id, (int) $match->student_b_id])) {
            abort(403, 'Anda tidak memiliki akses ke ruang obrolan ini.');
        }

        if ($match->status !== 'accepted') {
            return back()->with('error', 'Obrolan hanya tersedia saat status match berstatus ACCEPTED.');
        }

        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        MatchMessage::create([
            'match_id' => $match->id,
            'sender_id' => $userId,
            'message' => trim($validated['message']),
        ]);

        return back()->with('success', 'Pesan terkirim ke partner belajar.');
    }
}