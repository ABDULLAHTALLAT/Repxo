<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'مدير النظام', 'role' => 'admin', 'active' => true, 'password' => 'admin123',
        ]);
        User::updateOrCreate(['username' => 'reception'], [
            'name' => 'موظف الاستقبال', 'role' => 'staff', 'active' => true, 'password' => 'reception123',
        ]);
    }
}
