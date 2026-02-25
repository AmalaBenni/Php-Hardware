<?php
 
namespace App\Http\Requests\Auth;
 
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
 
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
 
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }
 
    public function authenticate()
    {
        $this->ensureIsNotRateLimited();
 
        // Find user by email
        $user = User::where('email', $this->email)->first();
 
        if (!$user) {
            throw ValidationException::withMessages([
                'email' => __("This email doesn't match"),
            ]);
        }
 
        // Check password manually (since you were doing it)
        if (!password_verify($this->password, $user->password)) {
            RateLimiter::hit($this->throttleKey());
 
            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }
 
        // ✅ Allow super admin always
        if ($user->type !== 'super admin') {
 
            // ✅ If login is disabled (is_enable_login must be 1 to allow)
            // If your DB default is 0, then super admin created org will be blocked unless you set it.
            if ((int)($user->is_enable_login ?? 1) !== 1) {
                throw ValidationException::withMessages([
                    'email' => __("Login is disabled for your account."),
                ]);
            }
 
            // ✅ If account is disabled
            if ((int)($user->is_disable ?? 0) === 1) {
                throw ValidationException::withMessages([
                    'email' => __("Your account is disabled."),
                ]);
            }
        }
 
        // ✅ Now login
        if (!Auth::attempt(
            ['email' => $this->email, 'password' => $this->password],
            $this->boolean('remember')
        )) {
            RateLimiter::hit($this->throttleKey());
 
            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }
 
        RateLimiter::clear($this->throttleKey());
    }
 
    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }
 
        event(new Lockout($this));
 
        $seconds = RateLimiter::availableIn($this->throttleKey());
 
        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }
 
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('email')) . '|' . $this->ip());
    }
}