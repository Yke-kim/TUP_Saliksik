<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CallForProposal;
use App\Models\CallForProposals;

class CallForProposalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CallForProposals::create([
            'title' => 'TUPM Initial Call for Proposals',
            'campus_id' => 1,
            'start_date' => now()->subDays(rand(150, 151)),
            'deadline' => now()->addMonth(2),
        ]);

        CallForProposals::create([
            'title' => 'TUPT Initial Call for Proposals',
            'campus_id' => 2,
            'start_date' => now()->subDays(rand(150, 151)),
            'deadline' => now()->addMonth(2),
        ]);

        CallForProposals::create([
            'title' => 'TUPC Initial Call for Proposals',
            'campus_id' => 3,
            'start_date' => now()->subDays(rand(150, 151)),
            'deadline' => now()->addMonth(2),
        ]);

        CallForProposals::create([
            'title' => 'TUPV Initial Call for Proposals',
            'campus_id' => 4,
            'start_date' => now()->subDays(rand(150, 151)),
            'deadline' => now()->addMonth(2),
        ]);
    }
}
