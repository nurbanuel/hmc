<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberProfileForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('site.member.profile', ['member' => $request->user('member')]);
    }

    public function update(MemberProfileForm $request): RedirectResponse
    {
        $request->user('member')->update($request->validated());

        return to_route('member.profile')->with('success', 'Bilgileriniz güncellendi.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:member'],
            'password' => ['required', 'confirmed', Password::min(8)->max(72)],
        ]);

        $request->user('member')->update(['password' => $validated['password']]);

        return to_route('member.profile')->with('success', 'Şifreniz değiştirildi.');
    }
}
