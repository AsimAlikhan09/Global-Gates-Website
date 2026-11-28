<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@globalgates.test'],
            [
                'name' => 'Global Gates Owner',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ],
        );
    }
}
