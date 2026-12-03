<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            LayoutSeeder::class,
            BrandingSeeder::class,
            CourseSeeder::class,
        ]);

        if (app()->isLocal()) {
            $this->call(ExampleDeckSeeder::class);
        }
    }
}
