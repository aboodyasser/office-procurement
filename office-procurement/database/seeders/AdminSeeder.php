<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. التأكد من وجود أدوار النظام
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'supplier']);
        Role::firstOrCreate(['name' => 'user']);

        // 2. إنشاء حسابك كأدمن
        $admin = User::firstOrCreate(
            ['email' => 'a409122074@gmail.com'], // استبدله بإيميلك الحقيقي
            [
                'name' => 'Admin System',
                'password' => Hash::make('password123'), // غيّر كلمة المرور
            ]
        );

        // 3. ربط الحساب بدور الأدمن
        $admin->assignRole($adminRole);
    }
}
