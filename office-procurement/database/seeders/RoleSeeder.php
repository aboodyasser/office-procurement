<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء الأدوار
        $admin = Role::create(['name' => 'admin']);
        $supplier = Role::create(['name' => 'supplier']);
        $organization = Role::create(['name' => 'organization']);

        // إنشاء مستخدم تجريبي للمورد
        $user = User::create([
            'name' => 'Supplier User',
            'email' => 'supplier@test.com',
            'password' => bcrypt('password'),
        ]);

        // ربط المورد بدوره
        $user->assignRole('supplier');
    }
}
