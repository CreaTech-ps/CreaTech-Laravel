<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            'الرياضيات',
            'اللغة العربية',
            'اللغة الانجليزية',
            'الاجتماعيات',
            'التربية البدنية',
            'العلوم',
            'الحاسوب',
            'التربية الاسلامية',
            'القرآن',
            'الموسيقى',
            'التربية الفنية',
        ];

        foreach ($subjects as $subject) {
            Subject::create(['name' => $subject]);
        }
    }
}
