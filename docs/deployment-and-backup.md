# دليل التشغيل والنشر والنسخ الاحتياطي — ASBU Digital Platform

## 1. متطلبات بيئة الإنتاج
- **PHP:** `8.4-FPM` مع الإضافات: `bcmath`, `ctype`, `curl`, `dom`, `exif`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `redis`, `xml`, `zip`.
- **Database:** `MySQL 8.4 LTS` (`utf8mb4` / `utf8mb4_0900_ai_ci`).
- **Cache & Queues:** `Redis` + `Supervisor` لتشغيل `php artisan queue:work redis --tries=3` و`Cron` كل دقيقة لـ `php artisan schedule:run` (ينشر المقالات المجدولة آلياً).
- **Web Server:** `Nginx` خلف شهادة `TLS 1.3` وتفعيل رؤوس الأمان `HSTS`, `X-Content-Type-Options`, `X-Frame-Options`, `CSP`.

## 2. خطوات النشر النظيف
```sh
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 3. النسخ الاحتياطي المشفر واختبار الاستعادة
1. **النسخ اليومي لقاعدة البيانات:**
   ```sh
   mysqldump --single-transaction --routines --triggers asbu_digital_prod | gzip | openssl enc -aes-256-cbc -pbkdf2 -out backup-$(date +%F).sql.gz.enc
   ```
2. **مزامنة الوسائط:** مزامنة `storage/app/public/media` و`storage/app/private/media` نحو S3/Object Storage مشفر.
3. **اختبار الاستعادة الشهري:** فك التشفير واستيراد النسخة في قاعدة اختبار معزولة والتحقق من `php artisan migrate:status` وسلامة المقالات والوسائط.
