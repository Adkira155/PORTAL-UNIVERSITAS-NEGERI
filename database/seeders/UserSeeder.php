<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Administrator',
                'email' => env('ADMIN_EMAIL'),
                'password' => env('ADMIN_PASSWORD'),
                'role' => 'admin',
            ],
            [
                'name' => 'Editor Konten',
                'email' => env('EDITOR_EMAIL'),
                'password' => env('EDITOR_PASSWORD'),
                'role' => 'editor',
            ],
        ];

        foreach ($accounts as $account) {
            if (blank($account['email']) || blank($account['password'])) {
                throw new RuntimeException('Kredensial seeder belum diatur di .env (ADMIN_EMAIL, ADMIN_PASSWORD, EDITOR_EMAIL, EDITOR_PASSWORD).');
            }

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
