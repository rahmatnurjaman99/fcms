<?php

namespace App\Http\Controllers;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleOAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            report($exception);

            return redirect(
                Filament::getCurrentPanel()?->getLoginUrl() ?? Filament::getDefaultPanel()->getLoginUrl()
            )->withErrors([
                'oauth' => __('Unable to authenticate with Google. Please try again.'),
            ]);
        }

        $user = User::query()->firstOrNew(['email' => $googleUser->getEmail()]);

        $user->fill([
            'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: $googleUser->getEmail(),
            'avatar' => $googleUser->getAvatar(),
            'provider' => 'google',
            'provider_id' => $googleUser->getId(),
            'last_login_at' => now(),
        ]);

        if (! $user->exists) {
            $user->password = Str::random(32);
            $user->status = 'active';
        }

        if (blank($user->email_verified_at)) {
            $user->email_verified_at = now();
        }

        $user->save();

        Auth::login($user, remember: true);

        return redirect()->intended(
            Filament::getCurrentPanel()?->getUrl() ?? Filament::getDefaultPanel()->getUrl()
        );
    }
}
