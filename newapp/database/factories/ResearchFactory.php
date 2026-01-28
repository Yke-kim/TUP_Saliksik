<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;
use Illuminate\Support\Arr; // Added for array selection
use Illuminate\Support\Str; // Added for random strings

use App\Models\{
    ResearcherCategories,
    User,
    Research,
    ThematicArea,
    ProposalStatus
};

class ResearchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Safely get a status ID or default to 1 if table is empty
        $statusModel = ProposalStatus::inRandomOrder()->first();
        $status = $statusModel ? $statusModel->id : 1;

        // Safely get a user or create a basic fallback if none exist
        $user = User::where('user_role', 'faculty')
                ->where('is_user_verified', true)
                ->inRandomOrder()
                ->first();
        
        // Fallback logic in case no faculty user exists yet
        $userId = $user ? $user->id : 1; 
        $campusId = $user ? $user->campus_id : 1;

        // Replace fake()->dateTimeBetween(...) with standard Carbon subtraction
        // Randomly go back between 3 to 5 months (90 to 150 days)
        $dateSubmitted = !in_array($status, [1, 2])
                ? now()->subDays(rand(90, 150))
                : null;

        // Get Thematic Area safely
        $thematicArea = ThematicArea::where('campus_id', $campusId)
            ->where('active', true)
            ->inRandomOrder()
            ->first();
        $thematicAreaId = $thematicArea ? $thematicArea->id : 1;

        return [
            'users_id' => $userId,
            // Replace fake()->sentence(10)
            'title' => 'Research Project: ' . Str::random(10) . ' Analysis',
            // Replace fake()->realText(500)
            'description' => 'This is a generated research description for testing purposes. ' . Str::random(100),
            'thematic_area_id' => $thematicAreaId,
            'proposal_status_id' => $status,
            // Replace fake()->numberBetween
            'budget' => rand(10000, 100000),
            'date_submitted' => $dateSubmitted,
            'duration_months' => in_array($status, [11, 12, 13, 14, 15])
                ? rand(12, 24)
                : null,
            'date_started' => ($dateSubmitted && in_array($status, [11, 12, 13, 14, 15]))
                ? Carbon::parse($dateSubmitted)
                    ->addDays(rand(5, 10))
                    ->format('Y-m-d')
                : null,

            'date_completed' => $status === 15
                ? now()->subDays(rand(1, 90))->format('Y-m-d')
                : null,
            'contract_submitted' => in_array($status, [12, 13, 14, 15]) ? true : false,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Research $research) {
            // Get researcher categories safely
            $projectLeaderCategory = ResearcherCategories::where('category', 'Project Leader')->first();
            $associateCategory = ResearcherCategories::where('category', 'Associate Researcher')->first();
            
            // Fallback IDs if table is empty
            $leaderCatId = $projectLeaderCategory ? $projectLeaderCategory->id : 1;
            $assocCatId = $associateCategory ? $associateCategory->id : 2;

            $user = $research->user; 

            // 1️⃣ Always assign submitting user as Project Leader
            if ($user) {
                $research->proponents()->create([
                    'users_id' => $user->id,
                    'name' => "{$user->first_name} {$user->middle_name} {$user->last_name}",
                    'sex' => "{$user->sex}",
                    'researcher_category_id' => $leaderCatId,
                ]);
            }

            // 2️⃣ Add a mix of real and fake Associate Researchers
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
                        'researcher_category_id' => $assocCatId,
                    ]);
                }
            }

            // 3️⃣ Add manual fake associates using Arr::random instead of Faker
            $research->proponents()->create([
                'users_id' => null,
                // Replace fake()->name()
                'name' => 'External Researcher ' . Str::random(3),
                // Replace fake()->randomElement()
                'sex' => Arr::random(['Male', 'Female']),
                'researcher_category_id' => $assocCatId,
            ]);

            $research->proponents()->create([
                'users_id' => null,
                'name' => 'External Researcher ' . Str::random(3),
                'sex' => Arr::random(['Male', 'Female']),
                'researcher_category_id' => $assocCatId,
            ]);
        });
    }
}