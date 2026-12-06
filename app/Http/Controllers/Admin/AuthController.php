<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Shared\Support\LocaleRegistry;
use App\Domain\Users\Services\TotpService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly TotpService $totp,
    ) {}

    public function showLogin(): Response|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return Inertia::render('admin/Login', [
            'isLocalDemo' => app()->environment('local'),
        ]);
    }

    public function switchLocale(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'locale' => ['required', 'string', 'in:ar,en,fr'],
        ]);

        $locale = LocaleRegistry::normalize($data['locale']);
        $request->session()->put('locale', $locale);
        App::setLocale($locale);

        return back();
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower(trim($credentials['email']));
        $throttleKey = 'admin-login:'.sha1($email.'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->audit->recordLoginAttempt($email, false, 'rate_limited', $request);

            return back()->withErrors([
                'email' => "Too many login attempts. Please retry in {$seconds} seconds.",
            ]);
        }

        if (! Auth::attempt(['email' => $email, 'password' => $credentials['password']])) {
            RateLimiter::hit($throttleKey, 60);
            $this->audit->recordLoginAttempt($email, false, 'invalid_credentials', $request);
            $this->audit->log('auth.login_failed', null, null, null, ['email' => $email], $request);

            return back()->withErrors([
                'email' => 'Invalid administrative credentials.',
            ]);
        }

        $user = Auth::user();
        if ($user === null || ! $user->is_active) {
            Auth::logout();
            $this->audit->recordLoginAttempt($email, false, 'account_inactive', $request);

            return back()->withErrors([
                'email' => 'This administrative account is currently suspended.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        $this->audit->recordLoginAttempt($email, true, null, $request);
        $this->audit->log('auth.login_succeeded', $user, $user, null, null, $request);

        if ($user->mfa_enabled) {
            $request->session()->forget('admin_mfa_verified_user_id');

            return redirect()->route('admin.mfa.challenge');
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function showMfaChallenge(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        if ($user === null || ! $user->mfa_enabled) {
            return redirect()->route('admin.dashboard');
        }

        return Inertia::render('admin/MfaChallenge');
    }

    public function verifyMfa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32'],
        ]);

        $user = $request->user();
        $secretRecord = $user?->mfaSecret;

        if ($user === null || $secretRecord === null) {
            return redirect()->route('admin.login');
        }

        $throttleKey = 'admin-mfa:'.$user->id;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()->withErrors(['code' => 'Too many MFA verification attempts. Wait 60 seconds.']);
        }

        $secret = Crypt::decryptString($secretRecord->totp_secret_encrypted);
        $input = trim($data['code']);

        if ($this->totp->verifyCode($secret, $input)) {
            RateLimiter::clear($throttleKey);
            $request->session()->put('admin_mfa_verified_user_id', $user->id);
            $this->audit->log('auth.mfa_verified', $user, $user, null, ['method' => 'totp'], $request);

            return redirect()->intended(route('admin.dashboard'));
        }

        // Check single-use recovery codes
        $recoveryJson = $secretRecord->recovery_codes_encrypted
            ? Crypt::decryptString($secretRecord->recovery_codes_encrypted)
            : '[]';
        $recoveryCodes = json_decode($recoveryJson, true) ?: [];
        $matchIndex = array_search(strtoupper($input), $recoveryCodes, true);

        if ($matchIndex !== false) {
            unset($recoveryCodes[$matchIndex]);
            $secretRecord->update([
                'recovery_codes_encrypted' => Crypt::encryptString(json_encode(array_values($recoveryCodes))),
            ]);
            RateLimiter::clear($throttleKey);
            $request->session()->put('admin_mfa_verified_user_id', $user->id);
            $this->audit->log('auth.mfa_verified', $user, $user, null, ['method' => 'recovery_code'], $request);

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);
        $this->audit->log('auth.mfa_failed', $user, $user, null, null, $request);

        return back()->withErrors(['code' => 'Invalid authenticator or recovery code.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user !== null) {
            $this->audit->log('auth.logout', $user, $user, null, null, $request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
