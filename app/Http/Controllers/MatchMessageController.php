<?php
namespace App\Http\Controllers;
use App\Models\MatchMessage;
use App\Models\StudyMatch;
use Illuminate\Http\Request;
class MatchMessageController extends Controller
{
    public function store(Request $request, StudyMatch $studyMatch)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);
        MatchMessage::create([
            'match_id' => $studyMatch->id,
            'sender_id' => $request->user()->id,
            'message' => $data['message'],
        ]);
        return back()->with('success', 'Pesan diskusi terkirim.');
    }
}