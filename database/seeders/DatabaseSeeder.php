<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Technology;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        $admin->name = 'Admin Portofolio';
        $admin->password = Hash::make('password');
        $admin->forceFill(['role' => 'admin'])->save();

        $user = User::firstOrNew(['email' => 'user@example.com']);
        $user->name = 'User Pengunjung';
        $user->password = Hash::make('password123');
        $user->forceFill(['role' => 'user'])->save();

        foreach (['Web Development', 'Mobile App', 'UI/UX Design'] as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        foreach (['Laravel', 'PHP', 'MySQL', 'JavaScript', 'Tailwind CSS', 'Docker'] as $name) {
            Technology::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $this->call([
            ProjectTableSeeder::class,
        ]);
    }
}
