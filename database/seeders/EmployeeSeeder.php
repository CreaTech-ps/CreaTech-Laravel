<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use Illuminate\Support\Str;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Real employees from work plan
        $employees = [
            // قسم المطبخ (متابعة)
            ['name' => 'محمود الديري', 'department' => 'المطبخ', 'position' => 'مشرف'],
            ['name' => 'تامر عليان', 'department' => 'المطبخ', 'position' => 'مشرف'],
            
            // تسبيك و تحريك
            ['name' => 'محمد القايض', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'عبد عزالدين', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'محمد الترامسي', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'نور دبابش', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'محمود حرارة', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'زكريا الحج احمد', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'جهاد ابو حصيرة', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'محمود اليازجي', 'department' => 'المطبخ', 'position' => 'طباخ'],
            
            // شيالين
            ['name' => 'احمد عيسى', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'حسن الجوجو', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'طارق السراج', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'ابراهيم مهنا', 'department' => 'المطبخ', 'position' => 'عامل'],
            
            // بهار لحمة
            ['name' => 'محمد ابو الكاس', 'department' => 'المطبخ', 'position' => 'طباخ'],
            
            // مزليق
            ['name' => 'عبد البياري', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'يوسف مريش', 'department' => 'المطبخ', 'position' => 'عامل'],
            
            // توزيع لحمة
            ['name' => 'عبدالله جادالله', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'فاروق الهباش', 'department' => 'المطبخ', 'position' => 'عامل'],
            
            // عيار بهار+مرقة
            ['name' => 'عبد الحناوي', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'احمد الدنف', 'department' => 'المطبخ', 'position' => 'طباخ'],
            
            // عيار طبيخ
            ['name' => 'احمد الجملة', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'رامي قنبور', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'مصطفى سليم', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'عدي حميد', 'department' => 'المطبخ', 'position' => 'طباخ'],
            
            // شيالين مرقة
            ['name' => 'شحده جحا', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'سعيد قنديل', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'محمد زقوت', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'سمير العمري', 'department' => 'المطبخ', 'position' => 'عامل'],
            
            // قسم صناع الجمال داخل المطبخ
            ['name' => 'محمد ابو لبن', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'احمد المحتسب', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'محمود جودة', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'عبدالله المدهون', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'مهيب دغمش', 'department' => 'المطبخ', 'position' => 'طباخ'],
            ['name' => 'عبد سالم', 'department' => 'المطبخ', 'position' => 'طباخ'],
            
            // الجلي
            ['name' => 'رائد صبيح', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'ايمن ديب', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'محمد حمادة', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'عطية الزعانين', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'اجواد الحسني', 'department' => 'المطبخ', 'position' => 'عامل'],
            
            // قسم التحضير
            ['name' => 'محمد الغلايني', 'department' => 'المطبخ', 'position' => 'مشرف'],
            ['name' => 'شادي الحناوي', 'department' => 'المطبخ', 'position' => 'مشرف'],
            ['name' => 'احمد جودة', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'محمد حرارة', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'هيثم البسيوني', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'مهدي حلس', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'عمرو يونس', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'احمد الهندي', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'بلال ابو العمرين', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'حسام الجوجو', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'محمد علوان', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'موسى نعيم', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'محمد الجديلي', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'محمد عيسى', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'مومن شمالي', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'عبد الكحلوت', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'رمزي عطالله', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'طارق الزناتي', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'محمد الهندي', 'department' => 'المطبخ', 'position' => 'عامل'],
            ['name' => 'مصطفى الحنجوري', 'department' => 'المطبخ', 'position' => 'عامل'],
            
            // متابعة المخازن
            ['name' => 'احمد عبدو', 'department' => 'المخازن', 'position' => 'مشرف'],
            
            // اجازات (يتم إضافتهم لكن غير نشطين)
            ['name' => 'نوح قاعود', 'department' => 'المطبخ', 'position' => 'عامل', 'is_active' => false],
            ['name' => 'محمد الترك', 'department' => 'المطبخ', 'position' => 'عامل', 'is_active' => false],
            ['name' => 'عبد كحيل', 'department' => 'المطبخ', 'position' => 'عامل', 'is_active' => false],
            ['name' => 'حسام الزنط', 'department' => 'المطبخ', 'position' => 'عامل', 'is_active' => false],
            ['name' => 'عايش المصري', 'department' => 'المطبخ', 'position' => 'عامل', 'is_active' => false],
        ];

        // Create employees
        foreach ($employees as $index => $employee) {
            Employee::create([
                'name' => $employee['name'],
                'employee_number' => 'EMP' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'department' => $employee['department'],
                'position' => $employee['position'],
                'is_active' => $employee['is_active'] ?? true,
            ]);
        }
    }
}

