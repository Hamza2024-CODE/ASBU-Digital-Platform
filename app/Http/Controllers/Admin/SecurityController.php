<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Models\LoginAttempt;
use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Users\Services\TotpService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class SecurityController extends Controller
{
    public function __construct(
        private readonly TotpService $totp,
        private readonly AuditLogger $audit,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();
        $pendingSecret = $request->session()->get('pending_mfa_secret');

        if (! is_string($pendingSecret) || $pendingSecret === '') {
            $pendingSecret = $this->totp->generateSecret();
            $request->session()->put('pending_mfa_secret', $pendingSecret);
        }

        return Inertia::render('admin/Security', [
            'mfaEnabled' => (bool) $user?->mfa_enabled,
            'pendingSecret' => $user?->mfa_enabled ? null : $pendingSecret,
            'provisioningUri' => $user?->mfa_enabled || $user === null
                ? null
                : $this->totp->provisioningUri('ASBU Digital Platform', $user->email, $pendingSecret),
            'recoveryCodesFlash' => $request->session()->get('recovery_codes'),
            'recentLoginAttempts' => LoginAttempt::query()
                ->where('email', $user?->email)
                ->orderByDesc('attempted_at')
                ->limit(10)
                ->get()
                ->map(fn (LoginAttempt $attempt) => [
                    'id' => $attempt->id,
                    'ipAddress' => $attempt->ip_address,
                    'succeeded' => $attempt->succeeded,
                    'failureReason' => $attempt->failure_reason,
                    'attemptedAt' => $attempt->attempted_at?->toDateTimeString(),
                ]),
        ]);
    }

    public function enableMfa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $user = $request->user();
        $pendingSecret = $request->session()->get('pending_mfa_secret');

        if ($user === null || ! is_string($pendingSecret) || ! $this->totp->verifyCode($pendingSecret, $data['code'])) {
            return back()->withErrors(['code' => 'Invalid 6-digit verification code.']);
        }

        $recoveryCodes = $this->totp->generateRecoveryCodes();

        $user->mfaSecret()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'totp_secret_encrypted' => Crypt::encryptString($pendingSecret),
                'recovery_codes_encrypted' => Crypt::encryptString(json_encode($recoveryCodes)),
                'confirmed_at' => now(),
            ],
        );

        $user->forceFill(['mfa_enabled' => true])->save();
        $request->session()->forget('pending_mfa_secret');
        $request->session()->put('admin_mfa_verified_user_id', $user->id);

        $this->audit->log('security.mfa_enabled', $user, $user, null, null, $request);

        return back()
            ->with('success', 'Multi-Factor Authentication (TOTP) enabled successfully.')
            ->with('recovery_codes', $recoveryCodes);
    }

    public function disableMfa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();
        if ($user === null || ! Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['password' => 'Password verification failed.']);
        }

        $user->mfaSecret()->delete();
        $user->forceFill(['mfa_enabled' => false])->save();
        $request->session()->forget('admin_mfa_verified_user_id');

        $this->audit->log('security.mfa_disabled', $user, $user, null, null, $request);

        return back()->with('success', 'MFA has been disabled.');
    }

    public function revokeOtherSessions(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();
        if ($user === null || ! Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['password' => 'Password verification failed.']);
        }

        Auth::logoutOtherDevices($data['password']);
        $this->audit->log('security.sessions_revoked', $user, $user, null, null, $request);

        return back()->with('success', 'All other active sessions were signed out.');
    }
}
