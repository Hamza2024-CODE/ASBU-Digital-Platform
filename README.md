# ASBU Digital Platform

البوابة الرقمية الرسمية ونظام إدارة المحتوى الإخباري والمؤسسي للمركز العربي لتبادل الأخبار والبرامج (**تابع لاتحاد إذاعات الدول العربية — ASBU**).

## الرؤية والمرجعية المؤسسية

- إبراز هوية المركز العربي لتبادل الأخبار والبرامج باعتباره مركزاً متخصصاً **تابعاً لاتحاد إذاعات الدول العربية (ASBU)** في جميع الصفحات.
- تجربة مؤسسية حديثة مستوحاة من أفضل ممارسات الاتحادات الإعلامية الدولية (**EBU**، **ABU**، **AUB/UAR**).
- دعم اللغات الثلاث الرسمية في الإصدار الأول: **العربية (RTL)**، **الإنجليزية (LTR)**، و**الفرنسية (LTR)**، مع الوضعين النهاري والليلي.
- **ضابط حقوق المحتوى:** يقتصر النشر العام في المرحلة الأولى على الأخبار والمعلومات والأنشطة والتقارير والمواد المصرح بنشرها دون بث المواد المتبادلة المحمية بحقوق الهيئات الأعضاء.

## التقنيات المعتمدة (Technology Stack)

- **Backend:** PHP 8.3+ / Laravel 13 (Modular Monolith)
- **Frontend:** Vue 3 + TypeScript + Inertia.js + Tailwind CSS
- **Database:** MySQL 8.4 LTS (`utf8mb4` + Full-Text Search)
- **Cache & Queues:** Redis + Laravel Queues
- **Media & Storage:** Laravel Filesystem (`local` protected / `S3` + CDN)
- **PWA:** Web App Manifest + Workbox Service Worker + Web Push (VAPID)

## الوثائق والملفات

- الوثيقة الهندسية الشاملة ومخطط قاعدة البيانات (`ERD`) ومصفوفة الصلاحيات: [`docs/architecture.md`](docs/architecture.md)
- الشعارات الرسمية: [`logo-ar.png`](logo-ar.png) و [`logo-eg.png`](logo-eg.png)
