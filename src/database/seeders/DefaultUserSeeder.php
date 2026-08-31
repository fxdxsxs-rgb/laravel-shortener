<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DefaultUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'test@test.com';
        $password = 'password';

        if (!User::where('email', $email)->exists()) {
            User::create([
                'name' => 'test',
                'email' => $email,
                'password' => Hash::make($password),
            ]);
        }
    }
}
