# دليل التحكم في محتوى الموقع

تم إنشاء نظام إدارة محتوى ديناميكي للموقع باستخدام Laravel. يمكنك الآن التحكم في جميع محتويات الموقع من قاعدة البيانات.

## الجداول المُنشأة

### 1. جدول Settings (الإعدادات)
يستخدم لتخزين المحتوى الديناميكي باستخدام نظام key-value:

**الحقول:**
- `key`: المفتاح (مثل: `home_title`, `banner_text`, إلخ)
- `value`: القيمة (النص أو JSON)
- `type`: نوع البيانات (`text`, `json`, `image`)
- `group`: المجموعة (`home`, `services`, `gallery`, `banner`, `faq`)

**مثال على الاستخدام:**
```php
use App\Models\Setting;

// الحصول على قيمة
$title = Setting::getValue('home_title', 'القيمة الافتراضية');

// تعيين قيمة
Setting::setValue('home_title', 'عنوان الصفحة الرئيسية', 'text', 'home');

// الحصول على جميع إعدادات مجموعة معينة
$homeSettings = Setting::getByGroup('home');
```

### 2. جدول Services (الخدمات)
يحتوي على الخدمات المعروضة في الموقع:

**الحقول:**
- `title`: عنوان الخدمة
- `description`: وصف الخدمة
- `icon`: مسار الأيقونة (يمكن أن يكون مسار صورة أو كود HTML)
- `image`: مسار الصورة (اختياري)
- `order`: ترتيب العرض
- `is_active`: تفعيل/إلغاء تفعيل الخدمة

**مثال:**
```php
use App\Models\Service;

// إنشاء خدمة جديدة
Service::create([
    'title' => 'البرمجة',
    'description' => 'نقدم حلول برمجية حديثة',
    'icon' => 'assets/img/brush.svg',
    'order' => 1,
    'is_active' => true,
]);

// الحصول على الخدمات النشطة
$services = Service::getActive();
```

### 3. جدول Works (الأعمال/المعرض)
يحتوي على أعمال الشركة المعروضة في المعرض:

**الحقول:**
- `title`: عنوان العمل
- `description`: وصف العمل
- `image`: مسار الصورة
- `icon`: الأيقونة (يمكن أن يكون كود HTML مثل `<i class="fa-solid fa-code"></i>`)
- `order`: ترتيب العرض
- `is_active`: تفعيل/إلغاء تفعيل العمل

**مثال:**
```php
use App\Models\Work;

// إنشاء عمل جديد
Work::create([
    'title' => 'مشروع التطبيق الذكي',
    'description' => 'تطوير نظام متكامل',
    'image' => 'assets/images/work1.jpg',
    'icon' => '<i class="fa-solid fa-code"></i>',
    'order' => 1,
    'is_active' => true,
]);
```

### 4. جدول ContactRequests (طلبات التواصل)
يحتوي على طلبات التواصل القادمة من نموذج التواصل:

**الحقول:**
- `name`: اسم المرسل
- `email`: البريد الإلكتروني
- `phone`: رقم الهاتف
- `subject`: الموضوع (يتم تخزين اسم الشركة هنا)
- `message`: نص الرسالة
- `status`: الحالة (`new`, `read`, `replied`, `closed`)
- `read_at`: تاريخ القراءة

**مثال:**
```php
use App\Models\ContactRequest;

// الحصول على الطلبات غير المقروءة
$unreadCount = ContactRequest::getUnreadCount();

// الحصول على جميع الطلبات
$requests = ContactRequest::orderBy('created_at', 'desc')->get();

// تحديد طلب كمقروء
$request->markAsRead();
```

## كيفية إضافة البيانات الأولية

قم بتشغيل الـ Seeder لإضافة بيانات تجريبية:

```bash
php artisan db:seed --class=SettingsSeeder
```

أو قم بتشغيل جميع الـ Seeders:

```bash
php artisan db:seed
```

## إدارة FAQ (الأسئلة الشائعة)

يتم تخزين الأسئلة الشائعة كـ JSON في جدول Settings:

```php
use App\Models\Setting;

$faqs = [
    [
        'question' => 'السؤال الأول؟',
        'answer' => 'الإجابة على السؤال الأول'
    ],
    [
        'question' => 'السؤال الثاني؟',
        'answer' => 'الإجابة على السؤال الثاني'
    ]
];

Setting::setValue('faq_items', json_encode($faqs, JSON_UNESCAPED_UNICODE), 'json', 'faq');
```

## تشغيل الـ Migrations

قم بتشغيل الـ migrations لإنشاء الجداول:

```bash
php artisan migrate
```

## ملاحظات مهمة

1. **الأيقونات في Services و Works:**
   - يمكن أن تكون مسار صورة: `assets/img/icon.svg`
   - أو كود HTML: `<i class="fa-solid fa-code"></i>`
   - النظام يكتشف تلقائياً نوع الأيقونة

2. **الصور:**
   - تأكد من رفع الصور إلى المجلدات المناسبة
   - استخدم `asset()` في Blade لعرض الصور بشكل صحيح

3. **نموذج التواصل:**
   - يتم إرسال البيانات عبر AJAX
   - يتم حفظها تلقائياً في جدول `contact_requests`
   - يمكنك إنشاء لوحة تحكم لعرض وإدارة الطلبات

## الخطوات التالية المقترحة

1. إنشاء لوحة تحكم (Admin Panel) لإدارة:
   - الإعدادات (Settings)
   - الخدمات (Services)
   - الأعمال (Works)
   - طلبات التواصل (Contact Requests)
   - الأسئلة الشائعة (FAQ)

2. إضافة نظام تحميل الصور لإدارة الصور والأيقونات

3. إضافة نظام المصادقة للوحة التحكم

4. إضافة إشعارات عند وصول طلبات تواصل جديدة

