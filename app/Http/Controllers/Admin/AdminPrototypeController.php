<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class AdminPrototypeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/PrototypeDashboard', [
            'roles' => [
                ['slug' => 'super_admin', 'labelAr' => 'مدير النظام الأعلى', 'labelEn' => 'Super Administrator', 'scope' => 'Full platform, security & infrastructure control'],
                ['slug' => 'center_director', 'labelAr' => 'مدير المركز', 'labelEn' => 'Center Director', 'scope' => 'Final institutional approval, publication oversight & audit visibility'],
                ['slug' => 'editorial_manager', 'labelAr' => 'مدير التحرير', 'labelEn' => 'Editorial Manager', 'scope' => 'Full newsroom management, scheduling & archiving'],
                ['slug' => 'chief_editor', 'labelAr' => 'رئيس التحرير', 'labelEn' => 'Chief Editor', 'scope' => 'Editorial review, revisions & pre-publish approval'],
                ['slug' => 'content_reviewer', 'labelAr' => 'مدقق ومراجع المحتوى', 'labelEn' => 'Content Reviewer', 'scope' => 'Trilingual verification (AR/EN/FR) & rights clearance review'],
                ['slug' => 'journalist', 'labelAr' => 'صحفي / محرر', 'labelEn' => 'Journalist', 'scope' => 'Draft creation, media attachment & review submission'],
                ['slug' => 'media_manager', 'labelAr' => 'مسؤول الوسائط والحقوق', 'labelEn' => 'Media Manager', 'scope' => 'Cleared galleries, video/PDF library & EXIF/rights validation'],
                ['slug' => 'technical_admin', 'labelAr' => 'المسؤول التقني', 'labelEn' => 'Technical Administrator', 'scope' => 'Menus, SEO, backups, Redis/queues & security logs'],
            ],
            'workflowStages' => [
                ['key' => 'draft', 'ar' => 'مسودة', 'en' => 'Draft', 'fr' => 'Brouillon'],
                ['key' => 'in_review', 'ar' => 'قيد المراجعة', 'en' => 'In Review', 'fr' => 'En révision'],
                ['key' => 'approved', 'ar' => 'معتمد مع تأكيد الحقوق', 'en' => 'Approved & Cleared', 'fr' => 'Approuvé & Autorisé'],
                ['key' => 'scheduled', 'ar' => 'مجدول للنشر', 'en' => 'Scheduled', 'fr' => 'Planifié'],
                ['key' => 'published', 'ar' => 'منشور للجمهور', 'en' => 'Published', 'fr' => 'Publié'],
            ],
            'contentMatrix' => [
                ['entity' => 'Institutional News & Activities', 'ar' => true, 'en' => true, 'fr' => true, 'rightsGate' => 'cleared_public'],
                ['entity' => 'Center Overview (1980 / Algiers 1987)', 'ar' => true, 'en' => true, 'fr' => true, 'rightsGate' => 'cleared_public'],
                ['entity' => 'ASBU Cloud & MENOS Service Specs', 'ar' => true, 'en' => true, 'fr' => true, 'rightsGate' => 'cleared_public'],
                ['entity' => 'Member Exchanged News/Program Feeds', 'ar' => false, 'en' => false, 'fr' => false, 'rightsGate' => 'member_restricted (Excluded Phase 1)'],
            ],
        ]);
    }
}
