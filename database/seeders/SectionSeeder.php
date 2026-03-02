<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\SchoolClass;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = SchoolClass::all();
        
        foreach ($classes as $class) {
            // إنشاء 5 شعب لكل صف (من 1 إلى 5)
            for ($i = 1; $i <= 5; $i++) {
                Section::create([
                    'name' => (string)$i,
                    'class_id' => $class->id,
                ]);
            }
        }
    }
}
