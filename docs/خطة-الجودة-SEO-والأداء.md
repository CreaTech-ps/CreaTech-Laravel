# خطة شاملة: الجودة، SEO، وسرعة التشغيل — CreaTech Laravel

مراجعة كمخبر ويب لوضع معايير الجودة، تحسين محركات البحث (SEO)، وضبط الأداء.

---

## 1. تطبيق أفضل معايير الجودة

### 1.1 أدوات التحليل الثابت (Static Analysis)

| الإجراء | الوضع الحالي | التوصية |
|--------|---------------|----------|
| **Laravel Pint** | موجود في require-dev، بدون `pint.json` | إضافة `pint.json` في الجذر وربطه بـ `composer scripts`، وتشغيله قبل كل commit |
| **PHPStan** | غير مستخدم | إضافته كـ require-dev مع مستوى 5 أو 6، وإضافة `phpstan.neon` ومسح `app/` |
| **PHPUnit** | موجود مع ExampleTest فقط | كتابة اختبارات Feature للصفحات العامة (الرئيسية، أعمالنا)، واختبارات لـ `storeContact` والتحقق من الصلاحيات |

**خطوات مقترحة:**
- إنشاء `pint.json` مع قواعد PSR-12 و Laravel preset.
- إضافة `phpstan/phpstan` و `larastan/larastan`، وإنشاء `phpstan.neon` مع استثناء الـ vendor و paths التطبيق.
- إضافة سكربت في `composer.json`: `"lint": "pint --test"` و `"analyse": "phpstan analyse"`.

### 1.2 بنية الكود والممارسات

| البند | التوصية |
|-------|----------|
| **منع استدعاء Model من الـ View** | نقل منطق مثل `Setting::getByGroup('social')` وبناء روابط واتساب من `index.blade.php` و `layout.blade.php` إلى Controller أو View Composer، وتمرير المتغيرات جاهزة للعرض. |
| **Form Requests** | استخراج قواعد التحقق من `storeContact` إلى `StoreContactRequest` (Form Request) لتحسين القراءة وإعادة الاستخدام. |
| **Resource/API** | في حال وجود API لاحقاً: استخدام API Resources للاستجابات الموحدة. |
| **سياسة الصلاحيات** | التأكد من أن جميع routes الـ admin محمية بـ `auth` middleware وأن لا يوجد عرض لحساسية حسب الصلاحيات بدون تحقق. |

### 1.3 الأمان

- **CSRF**: التأكد من وجود `@csrf` في كل النماذج (تم التحقق من وجوده في المشروع).
- **XSS**: استخدام `{{ }}` و `@lang` في Blade؛ تجنب `{!! !!}` إلا للمحتوى الموثوق (مثل أيقونات الأعمال من الإدارة).
- **Mass Assignment**: التأكد من أن كل الـ Models لديها `$fillable` أو `$guarded` محددة بشكل صريح (تم التحقق من وجود fillable).
- **كشف التطوير**: التأكد من أن `APP_DEBUG=false` و `APP_ENV=production` في الإنتاج.

### 1.4 قاعدة البيانات

- استخدام **migrations** لأي تغيير على الجداول؛ عدم الاعتماد على تعديل يدوي.
- إضافة **فهارس (indexes)** للحقول المستخدمة في البحث والترتيب (مثل `is_active`, `order`, `group`, `setting_key`).
- مراجعة **seeders** لبيانات التطوير والتأكد من عدم تشغيل بيانات حساسة في الإنتاج.

### 1.5 التوثيق والإصدارات

- توثيق متطلبات التشغيل (PHP 8.1+, Laravel 10، امتدادات PHP) في README.
- توثيق أوامر التشغيل المهمة: `composer install`, `php artisan key:generate`, `php artisan migrate`, وملف `.env`.

---

## 2. ضبط وإضافة معايير SEO

### 2.1 Meta Tags أساسية (كل صفحة)

| العنصر | الوضع الحالي | الإجراء |
|--------|---------------|----------|
| **Title** | ثابت "Createch" في الـ layout | جعله ديناميكياً لكل صفحة مع اسم الموقع (مثلاً: `@yield('title', 'CreaTech')` أو من إعدادات الموقع). |
| **Description** | غير موجود | إضافة `<meta name="description" content="...">` لكل صفحة (الرئيسية، أعمالنا، اتصل بنا) من إعدادات أو قيم افتراضية. |
| **Keywords** | غير موجود | اختياري: إضافة `meta keywords` من إعدادات للموقع أو لكل صفحة. |
| **Canonical URL** | غير موجود | إضافة `<link rel="canonical" href="{{ url()->current() }}">` أو من متغير يمرر من الـ Controller. |
| **Viewport / Charset** | موجود | الإبقاء عليهما كما هما. |

### 2.2 Open Graph و Twitter Cards

إضافة في `<head>` (قيم ديناميكية من إعدادات أو افتراضية):

```html
<meta property="og:type" content="website">
<meta property="og:site_name" content="CreaTech">
<meta property="og:title" content="{{ $metaTitle ?? 'CreaTech' }}">
<meta property="og:description" content="{{ $metaDescription ?? '...' }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $metaImage ?? asset('assets/img/og-default.jpg') }}">
<meta property="og:locale" content="ar_PS">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle ?? 'CreaTech' }}">
<meta name="twitter:description" content="{{ $metaDescription ?? '...' }}">
<meta name="twitter:image" content="{{ $metaImage ?? asset('assets/img/og-default.jpg') }}">
```

- إنشاء صورة افتراضية للمشاركة (مثلاً 1200×630) وحفظها كـ `og-default.jpg` أو `.webp`.
- تخزين النصوص والصور في إعدادات الموقع (Settings) وقراءتها في Controller أو View Composer.

### 2.3 هيكل المحتوى (Semantic HTML)

- التأكد من وجود **h1 واحد** لكل صفحة (مثل "مرحباً بك في CreaTech" في الرئيسية).
- تسلسل منطقي لـ **h2 → h3** في الأقسام (خدماتنا، أعمالنا، الأسئلة، اتصل بنا).
- استخدام **عناصر دلالية**: `<main>`, `<header>`, `<footer>`, `<nav>`, `<section>` (موجود جزئياً؛ مراجعة الصفحات كاملة).

### 2.4 الصور والنصوص البديلة

- كل `<img>` يجب أن يكون لها **alt** وصفي (مثل "شعار CreaTech"، "روبوت CreaTech"، وصف لكل عمل).
- روابط التنقل والأزرار: استخدام **aria-label** حيث النص غير واضح (مثل زر الواتساب تم بالفعل).

### 2.5 Sitemap و robots.txt

| الملف | الوضع الحالي | الإجراء |
|-------|---------------|----------|
| **robots.txt** | موجود ويسمح للجميع | إضافة سطر `Sitemap: https://createch.ps/sitemap.xml` (أو نطاقك الفعلي). |
| **sitemap.xml** | غير موجود | إنشاء route يولد sitemap ديناميكياً (الرئيسية، /works، وأي صفحات ثابتة). استخدام `spatie/laravel-sitemap` أو تحضير XML يدوياً عبر Controller. |

### 2.6 بيانات منظمة (Structured Data)

إضافة **JSON-LD** في الـ layout أو الصفحة الرئيسية:

- **Organization**: اسم، رابط، شعار، روابط التواصل.
- **WebSite**: مع SearchAction إن وُجد بحث.
- **LocalBusiness** (اختياري) إن كان الموقع يمثل شركة محلية.

يمكن تخزين النصوص في الإعدادات وبناء الـ JSON-LD من الـ Blade أو من Controller.

### 2.7 لغة واتجاه

- الإبقاء على `lang="ar"` و `dir="rtl"` في الـ layout (موجود).
- إن وُجدت نسخة إنجليزية لاحقاً: إضافة **hreflang** بين النسختين.

### 2.8 صفحات لا تُفهرس

- إضافة `noindex, nofollow` لصفحات الـ admin (مثل `/admin/login`, `/admin/dashboard`) عبر meta في layout الإدارة، أو عبر توجيه في `robots.txt` (يفضل meta في الصفحة لمرونة أكبر).

---

## 3. سرعة التشغيل والأداء

### 3.1 التخزين المؤقت (Caching)

| المستوى | الوضع الحالي | التوصية |
|---------|---------------|----------|
| **Config / Route / View** | غير مفعّل بشكل افتراضي في التطوير | في الإنتاج: تشغيل `php artisan config:cache`, `route:cache`, `view:cache` بعد كل نشر. |
| **استعلامات التطبيق** | لا يوجد استخدام لـ Cache أو `remember()` | تخزين مؤقت للبيانات التي rarely تتغير: الإعدادات (Settings)، قائمة الخدمات النشطة، الأقسام والأعمال النشطة. مثلاً: `Setting::getByGroup('home')` مع `Cache::remember('settings.home', 3600, fn() => ...)`. |
| **Session** | ملف (file) | في الإنتاج مع ضغط عالي: استخدام `redis` أو `database` لـ SESSION_DRIVER إن توفرت البنية. |
| **Cache Driver** | ملف (file) من .env | في الإنتاج: استخدام `redis` أو `memcached` إن أمكن لتحسين الأداء. |

### 3.2 الأصول (Assets)

| البند | الوضع الحالي | التوصية |
|-------|---------------|----------|
| **Tailwind & Alpine** | تحميل من CDN (cdn.tailwindcss.com, unpkg, jsdelivr) | للمرونة والأداء: بناء Tailwind و Alpine عبر Vite (موجود في المشروع) وتضمينه بـ `@vite()` لتفعيل minify و cache busting. الإبقاء على CDN خياراً للتطوير السريع. |
| **Google Fonts** | تحميل من fonts.googleapis.com | استخدم `display=swap` (موجود). اختياري: استضافة الخطوط محلياً أو عبر خط واحد مع `preconnect` لـ fonts.googleapis.com و fonts.gstatic.com. |
| **الصور** | استخدام .webp في أماكن | توحيد استخدام WebP مع fallback إن لزم؛ إضافة **width/height** لتقليل CLS؛ الإبقاء على **loading="lazy"** للصور غير Above-the-fold. |
| **Scripts** | Alpine و Tailwind من CDN، وربما تكرار استدعاء Alpine | إزالة تكرار استدعاء alpine (في الـ layout يوجد استدعاءان لـ alpinejs). |

### 3.3 تحسينات إضافية

- **ضغط المخرجات**: تفعيل Gzip/Brotli على مستوى الخادم (Apache/Nginx) للمحتوى النصي والـ assets.
- **HTTP/2**: التأكد من تفعيله على السيرفر.
- **استجابة التطبيق**: تقليل استعلامات N+1 (التحقق من أن `Section::with(['works' => ...])` كافٍ ولا يوجد استعلام إضافي داخل الحلقة).
- **Queue**: نماذج التواصل (Contact) يمكن إرسال إشعار بريد أو تسجيل في سجل عبر Queue لاحقاً حتى لا تبطئ الاستجابة للمستخدم.

### 3.4 مراقبة الأداء

- استخدام **Laravel Telescope** (تطوير) لمراقبة الاستعلامات والطلبات.
- في الإنتاج: قياس وقت الاستجابة وعدد الاستعلامات بعد تفعيل الـ cache والمقارنة قبل/بعد.

---

## ملخص أولويات التنفيذ

| الأولوية | البند | الجهد التقريبي |
|----------|--------|-----------------|
| عالية | Meta (title, description, canonical) + Open Graph/Twitter | متوسط |
| عالية | إصلاح تكرار Alpine في الـ layout + إضافة أبعاد للصور المهمة | منخفض |
| عالية | Sitemap + تحديث robots.txt | منخفض |
| عالية | Cache للإعدادات والخدمات والأقسام/أعمال | متوسط |
| متوسطة | نقل منطق Settings من الـ View إلى Controller/View Composer | متوسط |
| متوسطة | Form Request لـ storeContact + اختبارات Feature | منخفض–متوسط |
| متوسطة | Pint config + PHPStan + سكربتات composer | منخفض |
| متوسطة | JSON-LD (Organization/WebSite) | منخفض |
| منخفضة | noindex لصفحات الإدارة | منخفض |
| منخفضة | بناء assets عبر Vite بدل CDN (اختياري) | متوسط |

---

تم إعداد هذه الخطة بناءً على مراجعة هيكل المشروع، الـ routes، الـ controllers، الـ views، والإعدادات الحالية. يمكن تنفيذ البنود على مراحل حسب الأولوية والوقت المتاح.
