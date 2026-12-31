<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_DEFAULT_EMAIL', 'admin@univ-nusantara.ac.id')],
            [
                'name' => 'Admin LPHKI',
                'password' => Hash::make((string) env('ADMIN_DEFAULT_PASSWORD', 'password')),
            ]
        );

        $this->call([
            InnovationSeeder::class,
        ]);
    }
}
