<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{
    Research,
    Panelists,
    Criterias,
    Ratings,
    CriteriaScores,
    Interpretations,
    User
};

class RatingsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔍 Starting RatingsSeeder...');

        //  Only proposals with status = 8 (ready for evaluation)
        $proposals = Research::where('proposal_status_id', 8)->get();

        foreach ($proposals as $proposal) {
            //  Get proponent (creator of the proposal)
            $proponent = User::find($proposal->users_id);
            $criterias = Criterias::where('campus_id', $proponent->campus_id)->where('active', true)->get();

            if ($proposals->isEmpty()) {
                $this->command->warn('⚠️ No proposals found with status ID = 8.');
                return;
            }

            if ($criterias->isEmpty()) {
                $this->command->warn('⚠️ No criteria found. Please seed criteria first.');
                return;
            }
            if (!$proponent || !$proponent->campus_id) {
                $this->command->warn("⚠️ Proposal ID {$proposal->id} has no valid proponent campus.");
                continue;
            }

            //  Get eligible panelists (same campus + has matching expertise)
            $panelists = Panelists::where('campus_id', $proponent->campus_id)
                ->where('active', true)
                ->whereHas('panelistThematicAreas', function ($query) use ($proposal) {
                    $query->where('thematic_area.id', $proposal->thematic_area_id);
                })
                ->get();

            if ($panelists->isEmpty()) {
                $this->command->warn("⚠️ No eligible panelists found for Proposal ID {$proposal->id} in Campus ID {$proponent->campus_id}");
                continue;
            }

            foreach ($panelists as $panelist) {
                DB::beginTransaction();

                try {
                    //  Skip if already rated
                    $existing = Ratings::where('panelist_id', $panelist->id)
                        ->where('research_id', $proposal->id)
                        ->first();

                    if ($existing) {
                        $this->command->warn("⏩ Skipping existing rating for Proposal {$proposal->id}, Panelist {$panelist->id}");
                        DB::rollBack();
                        continue;
                    }

                    //  Generate random scores (1–5)
                    $scores = [];
                    foreach ($criterias as $criteria) {
                        if ($proposal->id % 2 === 0) {
                            $scores[$criteria->id] = rand(3, 5);
                        } else {
                            $scores[$criteria->id] = rand(1, 3);
                           }
                    }

                    //  Compute average
                    $average = array_sum($scores) / count($scores);

                    //  Find interpretation
                    $interpretation = Interpretations::where('campus_id', $proponent->campus_id)
                        ->where('start_range', '<=', $average)
                        ->where('end_range', '>=', $average)
                        ->first();

                    //  Create rating record
                    $rating = Ratings::create([
                        'panelist_id'       => $panelist->id,
                        'research_id'       => $proposal->id,
                        'average_rating'    => number_format($average, 2),
                        'interpretation_id' => $interpretation ? $interpretation->id : null,
                        'comments'          => 'Seeder-generated rating.',
                    ]);

                    //  Create individual criteria scores
                    foreach ($scores as $criteriaId => $score) {
                        CriteriaScores::create([
                            'rating_id'   => $rating->id,
                            'criteria_id' => $criteriaId,
                            'score'       => $score,
                        ]);
                    }

                    DB::commit();
                    $this->command->info(" Rating created for user {$proposal->users_id} Proposal ID {$proposal->id} by Panelist ID {$panelist->id}");

                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->command->error("❌ Error for user {$proposal->users_id} Proposal {$proposal->id}, Panelist {$panelist->id}: " . $e->getMessage());
                }
            }
        }

        $this->command->info('🎯 RatingsSeeder completed — only proposals from the same campus and matching expertise were rated.');
    }
}
