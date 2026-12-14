<?php

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Models\User;
use App\Support\SpaPageResponse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Fortify::loginView(fn (Request $request) => app(SpaPageResponse::class)->render(
            'login',
            app(SpaPageResponse::class)->formProps($request),
            'Customer sign in | Artisan Bakery'
        ));
        Fortify::requestPasswordResetLinkView(fn (Request $request) => app(SpaPageResponse::class)->render(
            'forgot-password',
            app(SpaPageResponse::class)->formProps($request),
            'Forgot password | Artisan Bakery'
        ));
        Fortify::resetPasswordView(fn (Request $request) => app(SpaPageResponse::class)->render(
            'reset-password',
            [
                ...app(SpaPageResponse::class)->formProps($request),
                'resetToken' => $request->route('token'),
                'email' => $request->query('email'),
            ],
            'Reset password | Artisan Bakery'
        ));
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::query()
                ->where('email', Str::lower((string) $request->input('email')))
                ->first();

            if (! $user || $user->isAdmin() || ! Hash::check((string) $request->input('password'), $user->password)) {
                return null;
            }

            return $user;
        });

        RateLimiter::for('login', function (Request $request) {
            $key = Str::transliterate(
                Str::lower((string) $request->input(Fortify::username())).'|'.$request->ip()
            );

            return Limit::perMinute(5)->by($key);
        });
    }
}
