<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\{
    Auth,
    Hash
};

use App\Models\{
    AuditLog,
    Criterias,
    CriteriaScores,
    Files,
    Interpretations,
    Panelist,
    PanelistThematicArea,
    Panelists,
    RatingLegend,
    Ratings,
    Remarks,
    Research,
    SystemManagement
};


class PanelistController extends Controller
{

public function showLoginForm()
    {
        $campusId = 1; 

        $background = SystemManagement::where('campus_id', $campusId)
                                      ->where('purpose', 'panelistlog_background')
                                      ->where('active', true)
                                      ->first();
        
       
        $backgroundUrl = $background ? asset('storage/' . $background->file_path) : null;
        
     
        return view('logged-pages.panelist-pages.panelist-login', [
            'backgroundUrl' => $backgroundUrl
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $panelist = Panelists::where('username', $request->username)->first();

        if ($panelist && !$panelist->active) {
            AuditLog::create([
                'user_id'        => null,
                'event'          => 'Panelist Failed Login (Inactive Account)',
                'auditable_type' => Panelists::class,
                'auditable_id'   => $panelist->id,
                'user_agent'     => $request->userAgent(),
            ]);

            return back()->withErrors([
                'username' => 'This account is inactive.',
            ]);
        }

        if ($panelist && Hash::check($request->password, $panelist->password)) {
            Auth::guard('panelist')->login($panelist);
            $request->session()->regenerate();

            AuditLog::create([
                'user_id'        => null,
                'event'          => 'Panelist Logged In',
                'auditable_type' => Panelists::class,
                'auditable_id'   => $panelist->id,
                'user_agent'     => $request->userAgent(),
                'new_values'     => ['username' => $panelist->username]
            ]);

            return redirect()->route('panelist-dashboard');
        }

        AuditLog::create([
            'user_id'        => null,
            'event'          => 'Panelist Failed Login Attempt',
            'auditable_type' => Panelists::class,
            'auditable_id'   => 0, // ID unknown or non-existent
            'old_values'     => ['username_attempted' => $request->username],
            'user_agent'     => $request->userAgent(),
        ]);
  
        return back()->withErrors([
            'username' => 'Invalid username or password.',
        ]);
    }

    public function logout(Request $request)
    {
        $panelist = Auth::guard('panelist')->user();

        if ($panelist) {
            AuditLog::create([
                'user_id'        => null,
                'event'          => 'Panelist Logged Out',
                'auditable_type' => Panelists::class,
                'auditable_id'   => $panelist->id,
                'user_agent'     => $request->userAgent(),
            ]);
        }

        Auth::guard('panelist')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('panelist.login');
    }

    public function panelistDashboard() 
    {
        $panelist = Auth::guard('panelist')->user();  
        $panelistThematicAreaIds = $panelist->panelistThematicAreas->pluck('id')->toArray();
        $panelistCampus = $panelist->campus_id;
        $proposalForResearchColloquium = Research::where('proposal_status_id', 7)
            ->whereIn('thematic_area_id', $panelistThematicAreaIds)
            ->whereDoesntHave('ratings', function ($query) use ($panelist) {
                $query->where('panelist_id', $panelist->id);
            })
            ->whereHas('user', function ($query) use ($panelistCampus) {
                $query->where('campus_id', $panelistCampus);
            })
            ->with(['user', 'proponents', 'thematic_area'])
            ->orderBy('updated_at', 'desc')
            ->get();
        $ratedProposals = Research::whereIn('proposal_status_id', [7, 8])
            ->whereIn('thematic_area_id', $panelistThematicAreaIds)
            ->whereHas('ratings', function ($query) use ($panelist) {
                $query->where('panelist_id', $panelist->id);
            })
            ->whereHas('user', function ($query) use ($panelistCampus) {
                $query->where('campus_id', $panelistCampus);
            })
            ->with(['user', 'proponents', 'thematic_area'])
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('logged-pages.panelist-pages.panelist-dashboard', compact('panelist', 'proposalForResearchColloquium', 'ratedProposals'));
    }

    public function panelistRating($slug)
    {
        $panelist = Auth::guard('panelist')->user();  
        $proposal = Research::with(['user', 'proponents', 'thematic_area'])->where('slug', $slug)->firstOrFail();
        if (!in_array($proposal->proposal_status_id, [7,8]) || $proposal->user->campus_id !== $panelist->campus_id || !$panelist->panelistThematicAreas->pluck('id')->contains($proposal->thematic_area_id)) {
            abort (403, 'Unauthorized access to this proposal.');
        }
        $proposalFile = Files::where('research_id', $proposal->id)->where('purpose', 'research_proposal')->first();
        if (!$proposalFile) {
            return redirect()->route('panelist-dashboard')->with('error', 'Research Proposal file not found.');
        }
        $ratingLegends = RatingLegend::where('campus_id', $panelist->campus_id)
                        ->where('active', true)
                        ->orderByDesc('score')
                        ->get(['score', 'description']);
        $criterias = Criterias::select('id', 'criteria')
                        ->where('campus_id', $panelist->campus_id)
                        ->where('active', true)
                        ->orderBy('id')->get();
        $interpretations = Interpretations::where('campus_id', $panelist->campus_id)
                        ->where('active', true)->get();

        $purposes = [
            'location',
            'tel_no',
            'fax_no',
            'email',
            'website',
            'index_no',
            'issue_no',
            'direction',
        ];

        $systemData = SystemManagement::where('campus_id', $panelist->campus_id)
            ->where('active', true)
            ->whereIn('purpose', $purposes)
            ->get()
            ->keyBy('purpose');

        $existingRating = Ratings::where('panelist_id', Auth::guard('panelist')->id())
            ->where('research_id', $proposal->id)
            ->first();

        $existingScores = [];
        if ($existingRating) {
            $existingScores = CriteriaScores::where('rating_id', $existingRating->id)
                ->pluck('score', 'criteria_id')
                ->toArray();
        }


        return view('logged-pages.panelist-pages.panelist-rating', compact('panelist', 'proposal', 'proposalFile', 'ratingLegends', 'systemData', 'criterias', 'interpretations', 'existingRating', 'existingScores'));
    }

    public function viewFilePanelist($slug)
    {
        $file = Files::where('slug', $slug)->firstOrFail();
        $path = storage_path('app/public/' . $file->path);
        if (!file_exists($path)) {
            abort(404, 'File not found.');
        }

        return response()->file($path);
    }

    public function submitRating(Request $request, $id)
    {
        $panelist = Auth::guard('panelist')->user();  
        $proposal = Research::with('user')->findOrFail($id);

        $existing = Ratings::where('panelist_id', $panelist->id)
            ->where('research_id', $proposal->id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already submitted a rating for this proposal.');
        }

        $validated = $request->validate([
            'scores'   => 'required|array|min:1',
            'scores.*' => 'required|integer|min:1|max:5',
            'comment'  => 'nullable|string',
        ], [
            'scores.required'   => 'You must rate all criteria.',
            'scores.*.required' => 'Each criterion must have a rating.',
            'scores.*.integer'  => 'Ratings must be a number between 1 and 5.',
            'scores.*.min'      => 'Ratings cannot be less than 1.',
            'scores.*.max'      => 'Ratings cannot be more than 5.',
        ]);

        // Calculate average rating
        $scores = $validated['scores'];
        $average = array_sum($scores) / count($scores);

        // Find the correct interpretation based on average
        $interpretation = Interpretations::where('start_range', '<=', $average)
            ->where('end_range', '>=', $average)
            ->first();

        // Save rating in Ratings table
        $rating = Ratings::create([
            'panelist_id'     => $panelist->id,
            'research_id'     => $proposal->id,
            'average_rating'  => number_format($average, 2),
            'interpretation_id' => $interpretation ? $interpretation->id : null,
            'comments'        => $validated['comment'] ?? null,
        ]);

        AuditLog::create([
            'user_id'        => null, 
            'event'          => 'Panelist Submitted Rating',
            'auditable_type' => Ratings::class,
            'auditable_id'   => $rating->id,
            'user_agent'     => $request->userAgent(),
            'new_values'     => [
            'research_title' => $proposal->title,
            'score'          => number_format($average, 2),
            'remarks'        => $validated['comment'] ?? 'N/A'
            ],
        ]);

        // Save individual criteria scores
        foreach ($scores as $criteriaId => $score) {
            CriteriaScores::create([
                'rating_id'   => $rating->id,
                'criteria_id' => $criteriaId, // make sure $index matches criteria ID in view
                'score'       => $score,
            ]);
        }
        
        // Count active panelists assigned to this expertise area (many-to-many)
        $totalPanelists = Panelists::where('active', true)
            ->where('campus_id', $proposal->user->campus_id)
            ->whereHas('panelistThematicAreas', function ($query) use ($proposal) {
                $query->where('panelist_thematic_area_id', $proposal->thematic_area_id);
            })
            ->count();

        // Count how many panelists have submitted a rating for this proposal
        $totalRatings = Ratings::where('research_id', $proposal->id)->count();

        // If all assigned panelists have submitted their ratings, update proposal status to 8
        if ($totalRatings >= $totalPanelists && $totalPanelists > 0) {
            $proposal->proposal_status_id = 8;
            $proposal->save();

            $proposalRemark = Remarks::where('research_id', $proposal->id)->first();
            if ($proposalRemark) {
                $proposalRemark->delete();
            }
        }

        return redirect()
            ->route('panelist-dashboard')->with('success', 'Rating submitted successfully!');
    }

    public function updateRating(Request $request, $id)
    {
        $panelist = Auth::guard('panelist')->user();  
        $proposal = Research::findOrFail($id);

        //  Find existing rating
        $rating = Ratings::where('panelist_id', $panelist->id)
            ->where('research_id', $proposal->id)
            ->firstOrFail();

        $oldValues = [
            'score'    => $rating->average_rating,
            'comments' => $rating->comments,
            'version' => $rating->version
        ];

        //  Validate form data
        $validated = $request->validate([
            'scores'   => 'required|array|min:1',
            'scores.*' => 'required|integer|min:1|max:5',
            'comment'  => 'nullable|string',
        ]);

        //  Calculate new average
        $scores = $validated['scores'];
        $average = array_sum($scores) / count($scores);

        //  Find interpretation
        $interpretation = Interpretations::where('start_range', '<=', $average)
            ->where('end_range', '>=', $average)
            ->first();
        
        $ratingversion = $rating->version + 1;

        //  Update the rating record
        $rating->update([
            'average_rating'    => number_format($average, 2),
            'interpretation_id' => $interpretation ? $interpretation->id : null,
            'comments'          => $validated['comment'] ?? null,
            'version'          => $ratingversion,
        ]);

        AuditLog::create([
            'user_id'        => null, 
            'event'          => 'Panelist Updated Rating',
            'auditable_type' => Ratings::class,
            'auditable_id'   => $rating->id,
            'user_agent'     => $request->userAgent(),
            'old_values'     => $oldValues,
            'new_values'     => [
            'research_title' => $proposal->title,
            'score'          => number_format($average, 2),
            'comments'       => $validated['comment'] ?? 'N/A',
            'version'        => $ratingversion
            ],
        ]);

        //  Update criteria scores
        foreach ($scores as $criteriaId => $score) {
            CriteriaScores::updateOrCreate(
                [
                    'rating_id'   => $rating->id,
                    'criteria_id' => $criteriaId,
                ],
                [
                    'score' => $score,
                ]
            );
        }

        return redirect()
            ->route('panelist-dashboard')
            ->with('success', 'Rating updated successfully!');
    }


}
