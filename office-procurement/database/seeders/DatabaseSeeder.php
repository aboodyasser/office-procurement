<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إنشاء دور المدير
        $adminRole = Role::create(['name' => 'admin']);

        // 2. إنشاء المستخدم المدير
        $user = User::create([
            'name' => 'System Admin',
            'email' => 'admin@platform.com',
            'password' => Hash::make('password123'),
        ]);

        // 3. إعطاء الدور للمستخدم
        $user->assignRole($adminRole);
    }
}
