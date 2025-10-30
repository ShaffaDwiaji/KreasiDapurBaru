<?php

namespace App\Livewire\Forms;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Helpers\EncryptionHelper;
use App\Models\User;

class LoginForm extends Form
{
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    #[Validate('boolean')]
    public bool $remember = false;

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
{
    $this->ensureIsNotRateLimited();

    $user = User::where('email', $this->email)->first();

    if (! $user) {
        throw ValidationException::withMessages([
            'form.email' => 'User tidak ditemukan.',
        ]);
    }

    // Enkripsi ulang password input dengan kunci = nama user
    $encrypted = EncryptionHelper::encryptPassword($this->password, $user->name);

    // Bandingkan hasil enkripsi
    if ($encrypted !== $user->password) {
        RateLimiter::hit($this->throttleKey());

        throw ValidationException::withMessages([
            'form.password' => 'Password salah.',
        ]);
    }

    RateLimiter::clear($this->throttleKey());

    // Login manual tanpa bcrypt
    Auth::login($user, $this->remember);
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'form.email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}