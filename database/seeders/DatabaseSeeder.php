<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SiteContentSeeder::class);

        if (User::query()->exists()) {
            return;
        }

        $email = env('ADMIN_EMAIL', 'admin@expersysone.com');
        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        User::create(['name' => 'Admin', 'email' => $email, 'password' => $password]);

        $this->command?->info("Admin account: {$email} / {$password}");
    }
}
