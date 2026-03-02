<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SchoolClass;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            ['name' => 'الصف الأول', 'level' => 1],
            ['name' => 'الصف الثاني', 'level' => 2],
            ['name' => 'الصف الثالث', 'level' => 3],
            ['name' => 'الصف الرابع', 'level' => 4],
            ['name' => 'الصف الخامس', 'level' => 5],
        ];

        foreach ($classes as $class) {
            SchoolClass::create($class);
        }
    }
}
