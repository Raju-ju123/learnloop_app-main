<?php
namespace App\Http\Controllers;
class MentorProfileViewController extends Controller
{
    public function show()
    {
        return view('mentor.profile-show', ['user' => auth()->user()]);
    }
}