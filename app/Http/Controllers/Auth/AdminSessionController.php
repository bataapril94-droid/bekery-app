<?php

namespace App\Http\Controllers\Auth;

use App\Support\SpaPageResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminSessionController
{
    public function create(Request $request, SpaPageResponse $page): Response|RedirectResponse
    {
        if ($request->user()?->isAdmin()) {
            return redirect()->route('dashboard');
        }

        return $page->render(
            'admin-login',
            $page->formProps($request),
            'Admin login | Artisan Bakery'
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'is_admin' => true,
        ], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
