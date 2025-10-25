@php
    $panel = filament();
    $brandName = $panel->getBrandName() ?? config('app.name', 'FCMS');
    $brandInitial = \Illuminate\Support\Str::of($brandName)->substr(0, 1)->upper();
    $registrationUrl = $panel->hasRegistration() ? $panel->getRegistrationUrl() : null;
    $isMultiFactor = filled($this->userUndertakingMultiFactorAuthentication);
@endphp

<div class="fi-flowbite-login">
    <div class="fi-flowbite-login__backdrop">
        <div class="fi-flowbite-login__surface">
            <div class="fi-flowbite-login__card">
                <div class="fi-flowbite-login__brand">
                    <div class="fi-flowbite-login__brand-icon">
                        {{ $brandInitial }}
                    </div>

                    <div>
                        <p class="fi-flowbite-login__brand-name">{{ $brandName }}</p>
                    </div>
                </div>

                <div class="fi-flowbite-login__copy">
                    <h1>{{ $isMultiFactor ? __('Confirm it’s you') : __('Welcome back') }}</h1>

                    <p>
                        {{ $isMultiFactor
                            ? __('Finish signing in by entering the verification code linked to your account.')
                            : __('Start your website in seconds.') }}

                        @if ($registrationUrl && !$isMultiFactor)
                            <span>{{ __('Don’t have an account?') }}
                                <a href="{{ $registrationUrl }}">{{ __('Sign up.') }}</a>
                            </span>
                        @endif
                    </p>
                </div>

                @if ($errors->has('oauth'))
                    <div class="fi-flowbite-login__alert">
                        {{ $errors->first('oauth') }}
                    </div>
                @endif

                @if (!$isMultiFactor)
                    <div class="fi-flowbite-login__social">
                        <a href="{{ route('oauth.google.redirect') }}" class="fi-flowbite-login__social-btn">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path
                                    d="M23.49 12.27c0-.78-.07-1.53-.2-2.27H12.01v4.32h6.46c-.28 1.5-1.15 2.77-2.46 3.62v3h3.98c2.34-2.16 3.7-5.35 3.7-8.67z"
                                    fill="#4285F4" />
                                <path
                                    d="M12.01 24c3.24 0 5.95-1.07 7.93-2.89l-3.98-3c-1.1.75-2.5 1.19-3.95 1.19-3.04 0-5.61-2.05-6.53-4.81H1.36v3.03C3.32 21.54 7.33 24 12.01 24z"
                                    fill="#34A853" />
                                <path d="M5.48 14.49a7.24 7.24 0 0 1 0-4.95V6.51H1.36a12 12 0 0 0 0 10.98l4.12-3z"
                                    fill="#FBBC05" />
                                <path
                                    d="M12.01 4.75c1.76 0 3.34.61 4.58 1.82l3.43-3.43A12 12 0 0 0 1.36 6.51l4.12 3.03c.92-2.76 3.49-4.79 6.53-4.79z"
                                    fill="#EA4335" />
                            </svg>
                            <span>{{ __('Sign in with Google') }}</span>
                        </a>
                    </div>

                    <div class="fi-flowbite-login__divider">
                        <span>{{ __('or') }}</span>
                    </div>
                @endif

                <div class="fi-flowbite-login__form">
                    {{ $this->content }}
                </div>
            </div>

            <div class="fi-flowbite-login__illustration">
                <div class="fi-flowbite-login__illustration-card">
                    <img src="{{ asset('images/login-illustration.svg') }}"
                        alt="{{ __('Creative person enjoying coffee at a desk') }}" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</div>
