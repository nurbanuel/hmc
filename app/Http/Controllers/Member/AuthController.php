<?php

namespace App\Http\Controllers\Member;

use App\Enums\MemberStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\MemberRegisterForm;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('site.member.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $member = Member::where('email', mb_strtolower($credentials['email']))->first();
        if (! $member || ! Hash::check($credentials['password'], $member->password)) {
            return back()->withErrors(['email' => __('auth.failed')])->onlyInput('email');
        }

        $blocked = match ($member->status) {
            MemberStatus::Pending => 'Üyelik başvurunuz henüz onaylanmadı. Onaylandığında giriş yapabilirsiniz.',
            MemberStatus::Passive => 'Hesabınız pasif durumda. Lütfen bizimle iletişime geçin.',
            MemberStatus::Active => null,
        };
        if ($blocked) {
            return back()->with('error', $blocked)->onlyInput('email');
        }

        Auth::guard('member')->login($member, $request->boolean('remember'));
        $request->session()->regenerate();
        $member->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('member.dashboard'));
    }

    public function showRegister(): View
    {
        return view('site.member.register');
    }

    public function register(MemberRegisterForm $request): RedirectResponse
    {
        Member::create($request->payload() + ['status' => MemberStatus::Pending]);

        return to_route('member.login')
            ->with('success', 'Başvurunuz alındı. Hesabınız onaylandığında giriş yapabileceksiniz.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('member')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
