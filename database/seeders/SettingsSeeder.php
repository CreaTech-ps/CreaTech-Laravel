<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\Service;
use App\Models\Work;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample FAQ data
        $faqs = [
            [
                'question' => 'كيف أنشأ اعلان احترافي على الموقع؟',
                'answer' => 'هذا نص تجريبي لاختبار شكل و حجم النصوص و طريقة عرضها في هذا المكان و حجم و لون الخط حيث يتم التحكم في هذا النص وامكانية تغييرة في اي وقت عن طريق ادارة الموقع.'
            ],
            [
                'question' => 'كيف أحصل على أفضل سعر؟',
                'answer' => 'يمكنك التواصل معنا عبر نموذج التواصل أو البريد الإلكتروني للحصول على أفضل العروض والأسعار المناسبة لاحتياجاتك.'
            ],
            [
                'question' => 'ما هي مدة تنفيذ المشروع؟',
                'answer' => 'مدة التنفيذ تعتمد على حجم المشروع وتعقيده. عادة ما تستغرق المشاريع الصغيرة من أسبوعين إلى شهر، بينما المشاريع الكبيرة قد تستغرق عدة أشهر.'
            ]
        ];

        Setting::setValue('faq_items', json_encode($faqs, JSON_UNESCAPED_UNICODE), 'json', 'faq');

        // Sample Services
        Service::create([
            'title' => 'البرمجة',
            'description' => 'نقدم حلول برمجية حديثة تناسب احتياجاتك',
            'icon' => 'assets/img/brush.svg',
            'order' => 1,
            'is_active' => true,
        ]);

        Service::create([
            'title' => 'التصميم',
            'description' => 'تصميمات احترافية وعصرية تناسب علامتك التجارية',
            'icon' => 'assets/img/settings.svg',
            'order' => 2,
            'is_active' => true,
        ]);

        Service::create([
            'title' => 'التسويق الرقمي',
            'description' => 'حملات تسويقية فعالة لزيادة المبيعات',
            'icon' => 'assets/img/play.svg',
            'order' => 3,
            'is_active' => true,
        ]);

        Service::create([
            'title' => 'الاستشارات',
            'description' => 'استشارات تقنية متخصصة لمساعدتك في اتخاذ القرارات الصحيحة',
            'icon' => 'assets/img/drone.svg',
            'order' => 4,
            'is_active' => true,
        ]);

        // Sample Works
        Work::create([
            'title' => 'مشروع التطبيق الذكي',
            'description' => 'تطوير نظام متكامل لإدارة الخدمات البرمجية.',
            'image' => 'assets/images/work1.jpg',
            'icon' => '<i class="fa-solid fa-code"></i>',
            'order' => 1,
            'is_active' => true,
        ]);

        Work::create([
            'title' => 'تصميم واجهات UI/UX',
            'description' => 'تجربة مستخدم حديثة تتوافق مع معايير آبل.',
            'image' => 'assets/images/work2.jpg',
            'icon' => '<i class="fa-solid fa-layer-group"></i>',
            'order' => 2,
            'is_active' => true,
        ]);

        Work::create([
            'title' => 'تحليل البيانات',
            'description' => 'بناء لوحات تحكم ذكية لاتخاذ القرارات.',
            'image' => 'assets/images/work3.jpg',
            'icon' => '<i class="fa-solid fa-chart-line"></i>',
            'order' => 3,
            'is_active' => true,
        ]);

        Work::create([
            'title' => 'التسويق الرقمي',
            'description' => 'إدارة حملات إعلانية احترافية واسعة النطاق.',
            'image' => 'assets/images/work4.jpg',
            'icon' => '<i class="fa-solid fa-bullhorn"></i>',
            'order' => 4,
            'is_active' => true,
        ]);
    }
}
