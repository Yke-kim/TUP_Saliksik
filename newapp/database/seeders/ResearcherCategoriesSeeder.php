<?php

namespace Database\Seeders;

use App\Models\Research;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ResearcherCategories;

class ResearcherCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ResearcherCategories::create([
            'category' => 'Project Leader',
        ]);
        ResearcherCategories::create([
            'category' => 'Associate Researcher',
        ]);
    }
}
