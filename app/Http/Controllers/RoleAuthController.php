<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class RoleAuthController extends Controller
{
    public function showPortal()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.portal');
    }
    public function loginByRole(Request $request)
    {
        $credentials =$request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'login_type' => ['required', Rule::in(['user', 'mentor'])],
        ]);
        $user = User::where('email',$credentials['email'])->first();
        if (!$user || !Hash::check($credentials['password'],$user->password)) {
            return back()->withInput($request->only('email', 'login_type'))
                ->with('error', 'Email atau password tidak sesuai.');
        }
        if ($credentials['login_type'] === 'mentor') {
            if ($user->role !== 'admin' && !($user->role === 'mentor' ||$user->is_verified_mentor)) {
                return back()->withInput($request->only('email', 'login_type'))
                    ->with('error', 'Akun ini belum didaftarkan sebagai Mentor oleh Admin Prodi.');
            }
        }
        Auth::login($user, $request->boolean('remember'));$request->session()->regenerate();
        return redirect()->route('dashboard');
    }
    public function registerUser(Request $request)
    {
        $data =$request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:50', 'unique:users,nim'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'age' => ['required', 'integer', 'min:15', 'max:60'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
        $user = User::create([
            'name' => $data['name'],
            'nim' => $data['nim'],
            'email' => $data['email'],
            'semester' => $data['semester'],
            'age' => $data['age'],
            'role' => 'student',
            'is_verified_mentor' => false,
            'mentor_status' => 'none',
            'password' => Hash::make($data['password']),
        ]);
        Auth::login($user);$request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Pendaftaran akun User berhasil! Silakan atur mata kuliah yang dibutuhkan dan jadwal luang Anda.');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();
        return redirect()->route('login');
    }
}