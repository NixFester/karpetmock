<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@karpetmarhaba.com'],
            [
                'name' => 'Admin Marhaba Karpet',
                'password' => Hash::make('marhaba2026'),
            ]
        );

        $this->call([
            SettingSeeder::class,
            CatalogSeeder::class,
            InstagramPostSeeder::class,
            SampleOrderSeeder::class,
        ]);
    }
}
