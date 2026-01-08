<?php

namespace Database\Seeders;

use App\Enums\User\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach (UserRole::cases() as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $superAdmin = User::create([
            'name' => 'ارشیا',
            'phone' => '09304925878',
            'password' => Hash::make('12345678'),
            'is_banned' => false,
            'gender' => 'male',
            'province' => 'تهران',
            'city' => 'تهران',
            'birth_date' => '1990-01-01',
            'avatar' => null
        ]);

        $superAdmin->assignRole('super_admin');

        $roleUsers = [
            'content_creator' => ['09301234561', 'علی', 'رضایی'],
            'operator' => ['09301234562', 'محمد', 'کریمی'],
            'marketer' => ['09301234563', 'سارا', 'احمدی'],
            'reservation_agent' => ['09301234564', 'فاطمه', 'محمدی'],
            'supervisor' => ['09301234565', 'حسین', 'قاسمی'],
            'accountant' => ['09301234566', 'مریم', 'جعفری'],
            'instructor' => ['09301234567', 'رضا', 'اکبری'],
            'student_relations' => ['09301234568', 'نازنین', 'حسینی']
        ];

        foreach ($roleUsers as $roleName => $userData) {
            $user = User::create([
                'name' => $userData[1],
                'phone' => $userData[0],
                'password' => Hash::make('12345678'),
                'is_banned' => false,
                'gender' => in_array($userData[1], ['سارا', 'فاطمه', 'مریم', 'نازنین']) ? 'female' : 'male',
                'province' => 'تهران',
                'city' => 'تهران',
                'birth_date' => '1990-01-01',
                'avatar' => null
            ]);

            $user->assignRole($roleName);
        }

        User::create([
            'name' => 'کاربر',
            'phone' => '09301234569',
            'password' => Hash::make('12345678'),
            'is_banned' => false,
            'gender' => 'male',
            'province' => 'تهران',
            'city' => 'تهران',
            'birth_date' => '1990-01-01',
            'avatar' => null
        ]);

        User::create([
            'name' => 'کاربر',
            'phone' => '09301234570',
            'password' => Hash::make('12345678'),
            'is_banned' => true,
            'gender' => 'male',
            'province' => 'تهران',
            'city' => 'تهران',
            'birth_date' => '1990-01-01',
            'avatar' => null
        ]);
    }
}
