<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
class StudentProfileController extends Controller
{
    public function show()
    {
        return view('student.profile-show', ['user' => auth()->user()]);
    }
    public function edit()
    {
        return view('student.profile-edit', ['user' => auth()->user()]);
    }
    public function update(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'prodi'    => 'nullable|string|max:255',
            'semester' => 'nullable|integer|min:1|max:14',
            'keahlian' => 'nullable|string|max:500',
        ]);
        foreach ($data as $col => $val) {
            if (Schema::hasColumn('users', $col)) {
                $user->{$col} = $val;
            }
        }
        $user->save();
        return redirect()->route('student.profile.show')->with('success', 'Profil berhasil diperbarui.');
    }
}