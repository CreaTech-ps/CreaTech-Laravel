<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء مستخدم admin افتراضي
        User::updateOrCreate(
            ['email' => 'admin@createch.com'],
            [
                'name' => 'مدير النظام',
                'password' => 'admin123456',
                'is_admin' => true,
            ]
        );

        $this->command->info('تم إنشاء مستخدم admin بنجاح!');
        $this->command->info('البريد الإلكتروني: admin@createch.com');
        $this->command->info('كلمة المرور: admin123456');
    }
}
