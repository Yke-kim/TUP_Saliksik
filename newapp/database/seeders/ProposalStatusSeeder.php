<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProposalStatus;

class ProposalStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProposalStatus::create([
            'status_name' => 'Terminated'
        ]);

        ProposalStatus::create([
            'status_name' => 'Draft'
        ]);

        ProposalStatus::create([
            'status_name' => 'For Revision'
        ]);

        ProposalStatus::create([
            'status_name' => 'For Evaluation'
        ]);

        ProposalStatus::create([
            'status_name' => 'For Re-Evaluation'
        ]);

        ProposalStatus::create([
            'status_name' => 'For Approval'
        ]);

        ProposalStatus::create([
            'status_name' => 'For Research Colloquium'
        ]);

        ProposalStatus::create([
            'status_name' => 'Rated'
        ]);

        ProposalStatus::create([
            'status_name' => 'Rated and Returned, For Revision'
        ]);

        ProposalStatus::create([
            'status_name' => 'Recondsidered'
        ]);

        ProposalStatus::create([
            'status_name' => 'Ongoing'
        ]);

        ProposalStatus::create([
            'status_name' => 'Ongoing with Update, For Revision'
        ]);

        ProposalStatus::create([
            'status_name' => 'Ongoing with Update, For Evaluation'
        ]);

        ProposalStatus::create([
            'status_name' => 'Ongoing with Update, For Approval'
        ]);

        ProposalStatus::create([
            'status_name' => 'Completed'
        ]);
    }
}
