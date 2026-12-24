<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.portal');
    }
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        $user = Auth::user();
        $loginType = $request->input('login_type');
        if ($loginType === 'mentor' && !in_array($user->role, ['mentor', 'admin'])) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akun ini bukan akun Mentor. Silakan login melalui tab Login User.',
            ])->onlyInput('email');
        }
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.index', absolute: false));
        }
        return redirect()->intended(route('dashboard', absolute: false));
    }
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
