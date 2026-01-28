<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use PHPUnit\Event\Telemetry\System;

class DatabaseSeeder extends Seeder
{
    // /**
    //  * Seed the application's database.
    //  */
    // public function run(): void
    // {
    //     // User::factory(10)->create();

    //     User::factory()->create([
    //         'name' => 'sample',
    //         'email' => 'email@email.com',
    //         'password' => 'pass',
    //     ]);
    // }
    //admin acc

    
    public function run(): void
    {
        $this->call(SystemManagementSeeder::class);
        $this->call(CollegesSeeder::class);
        $this->call(ProposalStatusSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(ResearcherCategoriesSeeder::class);
        $this->call(ThematicAreaSeeder::class);
        $this->call(CallForProposalSeeder::class);
        $this->call(ResearchSeeder::class);
        $this->call(FilesSeeder::class);
        $this->call(PanelistSeeder::class);
        $this->call(PanelistThematicAreaSeeder::class);
        $this->call(RatingsSeeder::class);
    }
}
