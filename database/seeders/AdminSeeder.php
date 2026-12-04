<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => config('seeding.admin.email')],
            [
                'name' => 'Admin',
                'password' => Hash::make(config('seeding.admin.password')),
                'role' => 'admin',
            ]
        );

        // التأكد أن الحساب له صلاحيات Admin
        if ($admin->role !== 'admin') {
            $admin->forceFill(['role' => 'admin'])->save();
        }
    }
}
