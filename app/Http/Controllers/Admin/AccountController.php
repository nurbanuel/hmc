<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.account', ['admin' => $request->user('admin')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $admin = $request->user('admin');
        $request->merge(['email' => mb_strtolower((string) $request->input('email'))]);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('admins')->ignore($admin)],
            'current_password' => ['required', 'current_password:admin'],
            'password' => ['nullable', 'confirmed', Password::min(8)->max(72)],
        ]);

        $admin->fill(['name' => $validated['name'], 'email' => $validated['email']]);
        if ($validated['password']) {
            $admin->password = $validated['password'];
        }
        $admin->save();

        return to_route('admin.account.edit')->with('success', 'Hesap bilgileriniz güncellendi.');
    }
}
