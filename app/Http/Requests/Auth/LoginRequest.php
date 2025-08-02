<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'no_kk' => ['required', 'string'], // Ubah dari 'email'
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        if (! Auth::attempt($this->only('no_kk', 'password'), $this->boolean('remember'))) { // Gunakan 'no_kk'
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'no_kk' => trans('auth.failed'), // Ubah pesan error jika perlu
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Get the authentication's throttle key.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('no_kk')).'|'.$this->ip()); // Gunakan 'no_kk'
    }
}