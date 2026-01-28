<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ThematicArea;

class ThematicAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ThematicArea::create([
            'campus_id' => 1,
            'area' => 'Environment and Climate Change Initiatives Manila',
        ]);
        ThematicArea::create([
            'campus_id' => 1,
            'area' => 'Engineering and Technology Manila',
        ]);
        ThematicArea::create([
            'campus_id' => 1,
            'area' => 'Education, Social Science, Policies, and Gender and Development Manila',
        ]);
        ThematicArea::create([
            'campus_id' => 1,
            'area' => 'Arts and Design Manila',
        ]);
        ThematicArea::create([
            'campus_id' => 1,
            'area' => 'Science and Development Manila',
            'active'=> false,
        ]);

        ThematicArea::create([
            'campus_id' => 2,
            'area' => 'Environment and Climate Change Initiatives Taguig',
        ]);
        ThematicArea::create([
            'campus_id' => 2,
            'area' => 'Engineering and Technology Taguig',
        ]);
        ThematicArea::create([
            'campus_id' => 2,
            'area' => 'Education, Social Science, Policies, and Gender and Development Taguig',
        ]);
        ThematicArea::create([
            'campus_id' => 2,
            'area' => 'Arts and Design Taguig',
        ]);
        ThematicArea::create([
            'campus_id' => 2,
            'area' => 'Science and Development Taguig',
            'active'=> false,
        ]);
    }
}
