<?php

namespace Database\Seeders;

use Database\Factories\UserFactory;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        (new UserFactory)
            ->count(5)
            ->hasUserProfile()
            ->hasFavoriteMovie()
            ->hasSkills(3)
            ->create();
    }
}
