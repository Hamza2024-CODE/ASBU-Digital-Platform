<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Shared\Support\LocaleRegistry;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function edit(Request $request): Response
    {
        $user = $request->user();
        abort_if($user === null, 403);

        $locale = LocaleRegistry::normalize(app()->getLocale());
        $roles = $user->roles()->get(['slug', 'name_ar', 'name_en', 'name_fr'])->map(fn ($role) => [
            'slug' => $role->slug,
            'nameAr' => $role->name_ar,
            'nameEn' => $role->name_en,
            'nameFr' => $role->name_fr,
            'label' => match ($locale) {
                'en' => $role->name_en,
                'fr' => $role->name_fr,
                default => $role->name_ar,
            },
        ])->values()->all();

        return Inertia::render('admin/Profile', [
            'profile' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'jobTitleAr' => $user->job_title_ar ?? '',
                'jobTitleEn' => $user->job_title_en ?? '',
                'jobTitleFr' => $user->job_title_fr ?? '',
                'mfaEnabled' => (bool) $user->mfa_enabled,
                'lastLoginAt' => $user->last_login_at?->toDateTimeString(),
                'passwordChangedAt' => $user->password_changed_at?->toDateTimeString(),
                'roles' => $roles,
                'permissionsCount' => count($user->permissionSlugs()),
            ],
        ]);
    }

    public function updateInfo(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'job_title_ar' => ['nullable', 'string', 'max:120'],
            'job_title_en' => ['nullable', 'string', 'max:120'],
            'job_title_fr' => ['nullable', 'string', 'max:120'],
        ]);

        $old = [
            'name' => $user->name,
            'email' => $user->email,
            'job_title_ar' => $user->job_title_ar,
            'job_title_en' => $user->job_title_en,
            'job_title_fr' => $user->job_title_fr,
        ];

        $newValues = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'job_title_ar' => $validated['job_title_ar'] ?: null,
            'job_title_en' => $validated['job_title_en'] ?: null,
            'job_title_fr' => $validated['job_title_fr'] ?: null,
        ];

        $user->update($newValues);
        $this->audit->log('profile.updated', $user, $user, $old, $newValues, $request);

        return back()->with('success', $this->localizedMessage([
            'ar' => 'تم تحديث المعلومات الشخصية بنجاح.',
            'en' => 'Personal information updated successfully.',
            'fr' => 'Informations personnelles mises à jour avec succès.',
        ]));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 403);

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
            'password_changed_at' => now(),
        ]);

        $this->audit->log('profile.password_changed', $user, $user, null, ['updated_at' => now()->toDateTimeString()], $request);

        return back()->with('success', $this->localizedMessage([
            'ar' => 'تم تغيير كلمة المرور بنجاح.',
            'en' => 'Password updated successfully.',
            'fr' => 'Mot de passe modifié avec succès.',
        ]));
    }

    /**
     * @param  array<string, string>  $messages
     */
    private function localizedMessage(array $messages): string
    {
        $locale = LocaleRegistry::normalize(app()->getLocale());

        return $messages[$locale] ?? $messages['ar'];
    }
}
