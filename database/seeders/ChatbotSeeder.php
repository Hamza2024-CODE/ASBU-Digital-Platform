<?php

namespace Database\Seeders;

use App\Domain\Chatbot\Models\ChatbotQaItem;
use App\Domain\Users\Models\Permission;
use App\Domain\Users\Models\Role;
use Illuminate\Database\Seeder;

class ChatbotSeeder extends Seeder
{
    public function run(): void
    {
        $perm = Permission::query()->updateOrCreate(
            ['slug' => 'chatbot.manage'],
            [
                'module' => 'chatbot',
                'name_ar' => 'إدارة الشات بوت والمساعد الآلي',
                'name_en' => 'Manage Chatbot & Assistant',
                'name_fr' => 'Gérer le Chatbot',
            ],
        );

        Role::query()
            ->whereIn('slug', ['super_admin', 'editorial_manager', 'chief_editor', 'technical_admin'])
            ->each(function (Role $role) use ($perm): void {
                $role->permissions()->syncWithoutDetaching([$perm->id]);
            });

        $items = [
            [
                'category' => 'technical',
                'keywords_ar' => 'مينوس,MENOS,سحابة,Cloud,ASBU Cloud,DTV,تبادل فضائي,بث',
                'keywords_en' => 'menos,cloud,asbu cloud,dtv,satellite,exchange,broadcast,noc',
                'keywords_fr' => 'menos,cloud,asbu cloud,dtv,satellite,échange,diffusion',
                'question_ar' => 'ما هي منظومات MENOS و ASBU Cloud و DTV؟',
                'question_en' => 'What are MENOS, ASBU Cloud, and DTV systems?',
                'question_fr' => 'Que sont les systèmes MENOS, ASBU Cloud et DTV ?',
                'answer_ar' => 'تشكّل منظومات MENOS+ وASBU Cloud وDTV العمود الفقري للتبادل الإخباري والبرامجي عبر الساتل والشبكات السحابية على مدار الساعة (24/7) لربط الهيئات الإذاعية والتلفزيونية العربية والشركاء الدوليين.',
                'answer_en' => 'MENOS+, ASBU Cloud, and DTV form the 24/7 satellite and cloud IP backbone enabling real-time TV and radio news/program exchanges across Arab and international member broadcasters.',
                'answer_fr' => 'MENOS+, ASBU Cloud et DTV constituent l’infrastructure satellitaire et cloud 24/7 assurant les échanges d’actualités et de programmes entre organismes membres.',
                'action_label_ar' => 'استكشاف المنظومات التقنية',
                'action_label_en' => 'Explore Technical Systems',
                'action_label_fr' => 'Explorer les systèmes',
                'action_url' => '/technical-services',
                'sort_order' => 1,
            ],
            [
                'category' => 'exchange',
                'keywords_ar' => 'تبادل إخباري,أخبار,تغطية,رياضية,يومي,أخبار يومية',
                'keywords_en' => 'news exchange,daily news,feeds,sports,live,news',
                'keywords_fr' => 'échange d’informations,actualités,sport,direct',
                'question_ar' => 'كيف تعمل منظومة التبادل الإخباري العربي؟',
                'question_en' => 'How does the Arab News Exchange work?',
                'question_fr' => 'Comment fonctionne l’Échange d’Informations Arabes ?',
                'answer_ar' => 'يتولى المركز تنسيق التبادلات الإخبارية اليومية والعاجلة والرياضية بين أكثر من 14 ألف مادة سنوياً عبر قاعة العمليات المركزية (NOC) بالجزائر على مدار الساعة.',
                'answer_en' => 'The Center coordinates over 14,000 annual news, breaking, and sports feeds across Arab broadcasters and partner unions through our 24/7 Network Operations Center in Algiers.',
                'answer_fr' => 'Le Centre coordonne plus de 14 000 sujets d’actualité et sportifs par an via son centre opérationnel (NOC) 24/7 basé à Alger.',
                'action_label_ar' => 'قسم التبادل الإخباري',
                'action_label_en' => 'News Exchange Hub',
                'action_label_fr' => 'Échange d’Informations',
                'action_url' => '/news-exchange',
                'sort_order' => 2,
            ],
            [
                'category' => 'events',
                'keywords_ar' => 'فعاليات,اجتماع,ندوة,رزنامة,مؤتمر,نشاط',
                'keywords_en' => 'events,calendar,meeting,seminar,conference,summit',
                'keywords_fr' => 'événements,calendrier,réunion,séminaire,conférence',
                'question_ar' => 'أين أجد جدول الفعاليات والاجتماعات القادمة؟',
                'question_en' => 'Where can I view upcoming events and meetings?',
                'question_fr' => 'Où consulter le calendrier des événements et réunions ?',
                'answer_ar' => 'يمكنك استعراض الرزنامة الإعلامية للفعاليات القادمة والأنشطة السابقة والصور المؤسسية من صفحة الفعاليات والمعرض المؤسسي المحدثة مباشرة من الإدارة.',
                'answer_en' => 'You can browse the full schedule of upcoming coordinators meetings, training webinars, and archived institutional galleries on the Media Calendar & Events page.',
                'answer_fr' => 'Vous pouvez consulter le programme complet des réunions, séminaires et archives photos sur la page Calendrier & Événements.',
                'action_label_ar' => 'فتح رزنامة الفعاليات',
                'action_label_en' => 'Open Events Calendar',
                'action_label_fr' => 'Voir les événements',
                'action_url' => '/events',
                'sort_order' => 3,
            ],
            [
                'category' => 'publications',
                'keywords_ar' => 'تقارير,منشورات,وثائق,PDF,توصيات,ميثاق,دراسة',
                'keywords_en' => 'publications,reports,pdf,documents,charter,recommendations,archive',
                'keywords_fr' => 'publications,rapports,pdf,documents,charte,recommandations',
                'question_ar' => 'كيف يمكن تحميل التقارير والمنشورات الرسمية (PDF)؟',
                'question_en' => 'How do I download official ASBU reports and PDFs?',
                'question_fr' => 'Comment télécharger les rapports et publications PDF ?',
                'answer_ar' => 'جميع التقارير الهندسية، توصيات المنسقين، ومواثيق التبادل المصرح بنشرها متاحة للعرض والتحميل المباشر بصيغة PDF في قسم التقارير والمنشورات.',
                'answer_en' => 'All publicly cleared engineering recommendations, coordinators reports, and exchange charters are available for instant PDF download inside the Publications Archive.',
                'answer_fr' => 'Tous les rapports techniques, recommandations et chartes autorisés sont téléchargeables en PDF dans l’archive des publications.',
                'action_label_ar' => 'تصفح الأرشيف والمنشورات',
                'action_label_en' => 'Browse Publications',
                'action_label_fr' => 'Explorer les publications',
                'action_url' => '/publications',
                'sort_order' => 4,
            ],
            [
                'category' => 'general',
                'keywords_ar' => 'عنوان,اتصال,تواصل,هاتف,بريد,موقع,الجزائر,بوشاوي',
                'keywords_en' => 'contact,address,phone,email,algiers,bouchaoui,location',
                'keywords_fr' => 'contact,adresse,téléphone,email,alger,bouchaoui',
                'question_ar' => 'ما هي بيانات الاتصال الرسمية ومقر المركز؟',
                'question_en' => 'How can we contact ASBU Center headquarters?',
                'question_fr' => 'Comment contacter le siège du Centre ASBU ?',
                'answer_ar' => 'يقع مقر المركز العربي لتبادل الأخبار والبرامج بمركز بوشاوي – مؤسسة البث الجزائري (TDA)، الجزائر. البريد الرسمي: dir@asbucenter.dz — الهاتف: (+213) 20 27 81 16.',
                'answer_en' => 'Headquarters: Bouchaoui Center, TDA Algeria, Algiers. Official email: dir@asbucenter.dz — Phone: (+213) 20 27 81 16.',
                'answer_fr' => 'Siège : Centre de Bouchaoui, TDA Algérie, Alger. E-mail : dir@asbucenter.dz — Tél : (+213) 20 27 81 16.',
                'action_label_ar' => 'صفحة الاتصال والمراسلة',
                'action_label_en' => 'Contact Page',
                'action_label_fr' => 'Page Contact',
                'action_url' => '/contact',
                'sort_order' => 5,
            ],
        ];

        foreach ($items as $item) {
            ChatbotQaItem::query()->updateOrCreate(
                ['question_en' => $item['question_en']],
                array_merge($item, ['is_active' => true]),
            );
        }
    }
}
