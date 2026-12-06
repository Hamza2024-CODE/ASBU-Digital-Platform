<?php

namespace Database\Seeders;

use App\Domain\Users\Models\Permission;
use App\Domain\Users\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['slug' => 'articles.view', 'module' => 'news', 'name_ar' => 'عرض الأخبار', 'name_en' => 'View Articles', 'name_fr' => 'Voir les articles'],
            ['slug' => 'articles.create', 'module' => 'news', 'name_ar' => 'إنشاء الأخبار', 'name_en' => 'Create Articles', 'name_fr' => 'Créer des articles'],
            ['slug' => 'articles.edit_own', 'module' => 'news', 'name_ar' => 'تعديل مسوداته', 'name_en' => 'Edit Own Drafts', 'name_fr' => 'Modifier ses brouillons'],
            ['slug' => 'articles.edit_any', 'module' => 'news', 'name_ar' => 'تعديل جميع الأخبار', 'name_en' => 'Edit Any Article', 'name_fr' => 'Modifier tout article'],
            ['slug' => 'articles.review', 'module' => 'editorial', 'name_ar' => 'مراجعة الأخبار والترجمة', 'name_en' => 'Review & Request Changes', 'name_fr' => 'Réviser les articles'],
            ['slug' => 'articles.approve', 'module' => 'editorial', 'name_ar' => 'اعتماد الأخبار والحقوق', 'name_en' => 'Approve Articles & Clearance', 'name_fr' => 'Approuver et valider les droits'],
            ['slug' => 'articles.publish', 'module' => 'editorial', 'name_ar' => 'نشر وجدولة الأخبار', 'name_en' => 'Publish & Schedule Articles', 'name_fr' => 'Publier et planifier'],
            ['slug' => 'articles.archive', 'module' => 'editorial', 'name_ar' => 'أرشفة الأخبار', 'name_en' => 'Archive Articles', 'name_fr' => 'Archiver les articles'],
            ['slug' => 'media.view', 'module' => 'media', 'name_ar' => 'عرض مكتبة الوسائط', 'name_en' => 'View Media Library', 'name_fr' => 'Voir la médiathèque'],
            ['slug' => 'media.upload', 'module' => 'media', 'name_ar' => 'رفع الوسائط', 'name_en' => 'Upload Media', 'name_fr' => 'Téléverser des médias'],
            ['slug' => 'media.clear_rights', 'module' => 'media', 'name_ar' => 'تأكيد خلو الحقوق', 'name_en' => 'Confirm Public Rights Clearance', 'name_fr' => 'Valider les droits publics'],
            ['slug' => 'media.delete', 'module' => 'media', 'name_ar' => 'حذف الوسائط', 'name_en' => 'Delete Media', 'name_fr' => 'Supprimer des médias'],
            ['slug' => 'pages.manage', 'module' => 'pages', 'name_ar' => 'إدارة الصفحات المؤسسية', 'name_en' => 'Manage Institutional Pages', 'name_fr' => 'Gérer les pages'],
            ['slug' => 'partners.manage', 'module' => 'cooperation', 'name_ar' => 'إدارة الشراكات وخريطة التعاون', 'name_en' => 'Manage Partners & Map', 'name_fr' => 'Gérer les partenaires'],
            ['slug' => 'indicators.manage', 'module' => 'indicators', 'name_ar' => 'إدارة المؤشرات والإحصائيات', 'name_en' => 'Manage KPIs & Indicators', 'name_fr' => 'Gérer les indicateurs'],
            ['slug' => 'events.manage', 'module' => 'events', 'name_ar' => 'إدارة الفعاليات والرزنامة', 'name_en' => 'Manage Events & Calendar', 'name_fr' => 'Gérer les événements'],
            ['slug' => 'publications.manage', 'module' => 'publications', 'name_ar' => 'إدارة التقارير والمنشورات', 'name_en' => 'Manage Publications', 'name_fr' => 'Gérer les publications'],
            ['slug' => 'inquiries.manage', 'module' => 'inquiries', 'name_ar' => 'إدارة المراسلات', 'name_en' => 'Manage Contact Inquiries', 'name_fr' => 'Gérer les demandes'],
            ['slug' => 'users.manage', 'module' => 'users', 'name_ar' => 'إدارة المستخدمين', 'name_en' => 'Manage Users', 'name_fr' => 'Gérer les utilisateurs'],
            ['slug' => 'roles.manage', 'module' => 'users', 'name_ar' => 'إدارة الأدوار', 'name_en' => 'Manage Roles', 'name_fr' => 'Gérer les rôles'],
            ['slug' => 'audit.view', 'module' => 'audit', 'name_ar' => 'عرض سجل التدقيق', 'name_en' => 'View Audit Logs', 'name_fr' => 'Voir les journaux d’audit'],
            ['slug' => 'settings.manage', 'module' => 'settings', 'name_ar' => 'إدارة الإعدادات التقنية', 'name_en' => 'Manage Technical Settings', 'name_fr' => 'Gérer les paramètres'],
            ['slug' => 'theme.manage', 'module' => 'theme', 'name_ar' => 'إدارة المظهر والهوية', 'name_en' => 'Manage Theme & Identity', 'name_fr' => 'Gérer l’apparence et identité'],
            ['slug' => 'menus.manage', 'module' => 'menus', 'name_ar' => 'إدارة القوائم والتنقل', 'name_en' => 'Manage Menus & Navigation', 'name_fr' => 'Gérer les menus'],
            ['slug' => 'translations.manage', 'module' => 'translations', 'name_ar' => 'إدارة اللغات والترجمات', 'name_en' => 'Manage Languages & Translations', 'name_fr' => 'Gérer les traductions'],
            ['slug' => 'backups.manage', 'module' => 'backups', 'name_ar' => 'إدارة النسخ الاحتياطي', 'name_en' => 'Manage Backups & Restore', 'name_fr' => 'Gérer les sauvegardes'],
            ['slug' => 'chatbot.manage', 'module' => 'chatbot', 'name_ar' => 'إدارة الشات بوت والمساعد الآلي', 'name_en' => 'Manage Chatbot & Assistant', 'name_fr' => 'Gérer le Chatbot'],
        ];

        $permIds = [];
        foreach ($permissions as $perm) {
            $model = Permission::query()->updateOrCreate(['slug' => $perm['slug']], $perm);
            $permIds[$perm['slug']] = $model->id;
        }

        $roles = [
            [
                'slug' => 'super_admin',
                'name_ar' => 'مدير النظام الأعلى',
                'name_en' => 'Super Administrator',
                'name_fr' => 'Super Administrateur',
                'description' => 'Full platform, security, editorial, and infrastructure governance.',
                'permissions' => array_keys($permIds),
            ],
            [
                'slug' => 'center_director',
                'name_ar' => 'مدير المركز',
                'name_en' => 'Center Director',
                'name_fr' => 'Directeur du Centre',
                'description' => 'Final institutional approval, publication oversight, and audit review.',
                'permissions' => ['articles.view', 'articles.approve', 'articles.publish', 'media.view', 'media.clear_rights', 'indicators.manage', 'partners.manage', 'audit.view'],
            ],
            [
                'slug' => 'editorial_manager',
                'name_ar' => 'مدير التحرير',
                'name_en' => 'Editorial Manager',
                'name_fr' => 'Directeur éditorial',
                'description' => 'End-to-end editorial management, scheduling, archiving, and pages.',
                'permissions' => ['articles.view', 'articles.create', 'articles.edit_own', 'articles.edit_any', 'articles.review', 'articles.approve', 'articles.publish', 'articles.archive', 'media.view', 'media.upload', 'media.clear_rights', 'pages.manage', 'menus.manage', 'translations.manage', 'events.manage', 'publications.manage', 'indicators.manage', 'partners.manage', 'inquiries.manage', 'chatbot.manage', 'audit.view'],
            ],
            [
                'slug' => 'chief_editor',
                'name_ar' => 'رئيس التحرير',
                'name_en' => 'Chief Editor',
                'name_fr' => 'Rédacteur en chef',
                'description' => 'Reviews drafts, verifies translations, approves and publishes authorized items.',
                'permissions' => ['articles.view', 'articles.create', 'articles.edit_own', 'articles.edit_any', 'articles.review', 'articles.approve', 'articles.publish', 'media.view', 'media.upload', 'events.manage', 'chatbot.manage'],
            ],
            [
                'slug' => 'content_reviewer',
                'name_ar' => 'مدقق ومراجع المحتوى',
                'name_en' => 'Content Reviewer',
                'name_fr' => 'Réviseur de contenu',
                'description' => 'Audits AR/EN/FR translations and verifies public content compliance.',
                'permissions' => ['articles.view', 'articles.review', 'media.view', 'publications.manage'],
            ],
            [
                'slug' => 'journalist',
                'name_ar' => 'صحفي / محرر',
                'name_en' => 'Journalist',
                'name_fr' => 'Journaliste',
                'description' => 'Creates drafts, attaches cleared media, and submits for review.',
                'permissions' => ['articles.view', 'articles.create', 'articles.edit_own', 'media.view', 'media.upload'],
            ],
            [
                'slug' => 'media_manager',
                'name_ar' => 'مسؤول الوسائط والحقوق',
                'name_en' => 'Media Manager',
                'name_fr' => 'Responsable médias & droits',
                'description' => 'Maintains cleared photo galleries, video/audio, PDF archive, and rights flags.',
                'permissions' => ['media.view', 'media.upload', 'media.clear_rights', 'media.delete', 'publications.manage'],
            ],
            [
                'slug' => 'technical_admin',
                'name_ar' => 'المسؤول التقني',
                'name_en' => 'Technical Administrator',
                'name_fr' => 'Administrateur technique',
                'description' => 'Platform settings, SEO, user accounts, security sessions, and audit logs.',
                'permissions' => ['articles.view', 'media.view', 'pages.manage', 'menus.manage', 'theme.manage', 'translations.manage', 'backups.manage', 'users.manage', 'roles.manage', 'audit.view', 'settings.manage', 'inquiries.manage', 'chatbot.manage'],
            ],
        ];

        $roleModels = [];
        foreach ($roles as $roleData) {
            $role = Role::query()->updateOrCreate(
                ['slug' => $roleData['slug']],
                [
                    'name_ar' => $roleData['name_ar'],
                    'name_en' => $roleData['name_en'],
                    'name_fr' => $roleData['name_fr'],
                    'description' => $roleData['description'],
                    'is_system' => true,
                ],
            );

            $role->permissions()->sync(array_map(fn (string $slug) => $permIds[$slug], $roleData['permissions']));
            $roleModels[$roleData['slug']] = $role;
        }

        $fallbackPassword = app()->environment('testing')
            ? 'AsbuAdmin#2026!'
            : (string) (env('ASBU_DEV_SEED_PASSWORD') ?: Str::random(24));

        $seedUsers = [
            [
                'email' => 'admin@asbucenter.local',
                'name' => 'ASBU Super Admin',
                'password' => env('ASBU_ADMIN_PASSWORD') ?: $fallbackPassword,
                'job_title_ar' => 'مدير النظام الأعلى',
                'job_title_en' => 'Super Administrator',
                'job_title_fr' => 'Super Administrateur',
                'role' => 'super_admin',
            ],
            [
                'email' => 'editor@asbucenter.local',
                'name' => 'Chief Editor (Demo)',
                'password' => env('ASBU_EDITOR_PASSWORD') ?: $fallbackPassword,
                'job_title_ar' => 'رئيس التحرير',
                'job_title_en' => 'Chief Editor',
                'job_title_fr' => 'Rédacteur en chef',
                'role' => 'chief_editor',
            ],
            [
                'email' => 'journalist@asbucenter.local',
                'name' => 'Newsroom Journalist (Demo)',
                'password' => env('ASBU_JOURNALIST_PASSWORD') ?: $fallbackPassword,
                'job_title_ar' => 'صحفي محرر',
                'job_title_en' => 'Journalist',
                'job_title_fr' => 'Journaliste',
                'role' => 'journalist',
            ],
        ];

        foreach ($seedUsers as $userData) {
            $user = User::query()->updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                    'job_title_ar' => $userData['job_title_ar'],
                    'job_title_en' => $userData['job_title_en'],
                    'job_title_fr' => $userData['job_title_fr'],
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'password_changed_at' => now(),
                ],
            );
            $user->roles()->sync([$roleModels[$userData['role']]->id]);
        }
    }
}
