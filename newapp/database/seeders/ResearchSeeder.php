<?php

namespace Database\Seeders;

use App\Models\Research;
use App\Models\User;
use App\Models\ResearcherCategories;
use App\Models\ThematicArea;
use App\Models\ProposalStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;

class ResearchSeeder extends Seeder
{
    public function run(): void
    {
        // Manually create 100 records without using the Factory
        for ($i = 0; $i < 100; $i++) {
            
            // 1. Prepare Data
            $validStatusIds = [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15];
            $statusModel = ProposalStatus::whereIn('id', $validStatusIds)
                            ->inRandomOrder()
                            ->first();
            $status = $statusModel ? $statusModel->id : 2;
            
            $user = User::where('user_role', 'faculty')->where('is_user_verified', true)->inRandomOrder()->first();
            if (!$user) continue; // Skip if no user found

            $thematicArea = ThematicArea::where('campus_id', $user->campus_id)->where('active', true)->inRandomOrder()->first();
            $thematicAreaId = $thematicArea ? $thematicArea->id : 1;

            $dateSubmitted = in_array($status, [3,4,5,6,7,8,9,10,11]) ? now()->subDays(rand(90, 150)) : (in_array($status, [12,13,14,15]) ? now()->subMonths(rand(6,12)) : null);

            // 2. Create Research Record
            $research = Research::create([
                'users_id' => $user->id,
                'title' => 'Manual Research: ' . Str::random(10),
                'description' => 'Manual description ' . Str::random(50),
                'thematic_area_id' => $thematicAreaId,
                'proposal_status_id' => $status,
                'budget' => rand(10000, 100000),
                'date_submitted' => $dateSubmitted,
                'duration_months' => in_array($status, $validStatusIds) ? rand(12, 24) : null,
                'date_started' => ($dateSubmitted && $status === 15) ? now()->subMonths(rand(12, 24)) : (($dateSubmitted && in_array($status, [11, 12, 13, 14])) ? \Carbon\Carbon::parse($dateSubmitted)->addDays(rand(5, 10)) : null),
                'date_completed' => $status === 15 ? now()->subMonths(rand(1, 12)) : null,
                'contract_submitted' => in_array($status, [12, 13, 14, 15]) ? true : false,
                'created_at' => ($dateSubmitted && $status === 15) ? now()->subMonths(rand(12, 24)) : (($dateSubmitted && in_array($status, [11, 12, 13, 14])) ? \Carbon\Carbon::parse($dateSubmitted)->subMonths(rand(1, 12)) : now()),
            ]);

            // 3. Manually Attach Proponents (Replicating Factory Logic)
            $projCat = ResearcherCategories::where('category', 'Project Leader')->first();
            $assocCat = ResearcherCategories::where('category', 'Associate Researcher')->first();
            
            // Add Leader
            $research->proponents()->create([
                'users_id' => $user->id,
                'name' => "{$user->first_name} {$user->middle_name} {$user->last_name}",
                'sex' => "{$user->sex}",
                'researcher_category_id' => $projCat ? $projCat->id : 1,
            ]);

            $associateCount = rand(2, 7); 

            if ($user) {
                $realAssociates = User::where('user_role', 'faculty')
                    ->where('is_user_verified', true)
                    ->where('campus_id', $user->campus_id)
                    ->where('college_id', $user->college_id)
                    ->where('id', '!=', $user->id)
                    ->inRandomOrder()
                    ->limit($associateCount - 1)
                    ->get();

                foreach ($realAssociates as $associateUser) {
                    $research->proponents()->create([
                        'users_id' => $associateUser->id,
                        'name' => "{$associateUser->first_name} {$associateUser->middle_name} {$associateUser->last_name}",
                        'sex' => "{$associateUser->sex}",
                        'researcher_category_id' => $assocCat ? $assocCat->id : 2,
                    ]);
                }
            }


            // Add Random Associate
            $research->proponents()->create([
                'users_id' => null,
                'name' => 'External ' . Str::random(5),
                'sex' => Arr::random(['Male', 'Female']),
                'researcher_category_id' => $assocCat ? $assocCat->id : 2,
            ]);
        }
    }
}