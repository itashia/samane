<?php

namespace Database\Seeders;

use App\Enums\User\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (UserRole::cases() as $role) {
            Role::create([
                'name' => $role->value,
                'guard_name' => 'api',
            ]);
        }
    }
}
