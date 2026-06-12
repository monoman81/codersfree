<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Storage::deleteDirectory('courses');
        Storage::makeDirectory('courses/images');

        User::factory()->create([
            'name' => 'Carlos Ponce',
            'email' => 'crpn81@yahoo.com.mx',
            'password' => bcrypt('12345678'),
        ]);
        $this->call([
            CategorySeeder::class,
            LevelSeeder::class,
            PriceSeeder::class,
            CourseSeeder::class,
            PermissionSeeder::class,
            RoleSeeder::class
        ]);

    }
}
