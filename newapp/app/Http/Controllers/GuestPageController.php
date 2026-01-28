<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\{
    AnnouncementImages,
    Campuses,
    Colleges,
    Research,
    User,
    ThematicArea
};


class GuestPageController extends Controller
{
    // ... (Keep home, about, helpAndInfo, login, register methods as is) ...
    public function home()
    {
        $announcementImages = AnnouncementImages::all();
        $recentlyCompleted = Research::where('proposal_status_id', 15)
                                        ->with('user.campus', 'proponents') 
                                        ->latest()
                                        ->take(5)
                                        ->get();

        return view('layouts.welcome', compact('announcementImages', 'recentlyCompleted'));
    }

    public function about()
    {
        return view('layouts.about');
    }

    public function helpAndInfo()
    {
        return view('layouts.help-and-info');
    }

    public function privacyPolicy()
    {
        return view('layouts.data-privacy');
    }

    public function login()
    {
        return view('login-register.login');
    }

    public function register()
    {
        $campuses = Campuses::select('id', 'campus_name')
            ->where('active', true)
            ->orderBy('id')
            ->get();

        $colleges = Colleges::select('id', 'college_name', 'campus_id')
            ->where('active', true)
            ->orderBy('college_name')
            ->get();

        return view('login-register.register', compact('campuses', 'colleges'));
    }

    public function listResearchers(Request $request)
    {
        $query = User::where('user_role', 'faculty')
                    ->where('is_user_verified', true)
                    ->with(['campus', 'college'])
                    ->orderBy('first_name')
                    ->orderBy('id', 'asc');

        if ($request->filled('search')) {
            $searchTerm = '%' . strtolower($request->input('search')) . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->whereRaw('LOWER(first_name) LIKE ?', [$searchTerm])
                ->orWhereRaw('LOWER(middle_name) LIKE ?', [$searchTerm])
                ->orWhereRaw('LOWER(last_name) LIKE ?', [$searchTerm])
                ->orWhereRaw('LOWER(suffix) LIKE ?', [$searchTerm]);
            });
        }

        if ($request->filled('campus')) {
            $query->whereHas('campus', function($q) use ($request) {
                $q->where('campus_name', $request->input('campus'));
            });
        }

        $researchers = $query->paginate(10)->withQueryString();

        $allCampuses = User::where('user_role', 'faculty')
                            ->where('is_user_verified', true)
                            ->with('campus')
                            ->get()
                            ->pluck('campus.campus_name')
                            ->unique()
                            ->filter()
                            ->values();

        return view('layouts.guest-researchers-list', compact('researchers', 'allCampuses'));
    }

    public function viewResearcherAccount(Request $request, $researcherSlug)
    {
        $user = User::where('slug', $researcherSlug)->firstOrFail();
        
        $validStatusIds = [11, 12, 13, 14, 15];
        $query = Research::where('users_id', $user->id)->whereIn('proposal_status_id', $validStatusIds);

        if ($request->filled('search')) {
            $searchTerm = '%' . strtolower($request->input('search')) . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->whereRaw('LOWER(title) LIKE ?', [$searchTerm])
                ->orWhereHas('proponents', function($q) use ($searchTerm) {
                    $q->whereRaw('LOWER(name) LIKE ?', [$searchTerm]);
                })
                ->orWhereHas('thematic_area', function($q) use ($searchTerm) {
                    $q->whereRaw('LOWER(area) LIKE ?', [$searchTerm]);
                })
                ->orWhereHas('user.campus', function($q) use ($searchTerm) {
                    $q->whereRaw('LOWER(campus_name) LIKE ?', [$searchTerm]); 
                })
                ->orWhereHas('proposal_status', function($q) use ($searchTerm) {
                    $q->whereRaw('LOWER(status_name) LIKE ?', [$searchTerm]);
                });
            });
            $title = 'Search Results';
        }
        
        $researches = $query->with(['user.campus', 'thematic_area', 'proposal_status'])
                            ->orderBy('date_submitted', 'desc')
                            ->orderBy('id', 'desc')
                            ->paginate(10)
                            ->withQueryString(); 
                            
        $source = 'researcher';
        
        return view('layouts.guest-researcher-account', compact('user', 'researches', 'source'));
    }

    public function listAllResearch(Request $request)
    {
        // 1. Get Filter Options
        $allAreas = ThematicArea::select('area')
                                ->distinct()
                                ->whereNotNull('area')
                                ->orderBy('area')
                                ->pluck('area');

        // 2. Base Query
        $validStatusIds = [11, 12, 13, 14, 15];
        $query = Research::whereIn('proposal_status_id', $validStatusIds);
        
        $title = 'All Ongoing & Completed Research';
        $source = 'all'; // Default source

        // 3. Handle Route-Based Filtering (Ongoing vs Completed)
        if ($request->routeIs('research.ongoing')) {
            $query->whereIn('proposal_status_id', [11, 12, 13, 14]);
            $title = 'Ongoing Research';
            $source = 'ongoing';
        } elseif ($request->routeIs('research.completed')) {
            $query->where('proposal_status_id', 15);
            $title = 'Completed Research';
            $source = 'completed';
        }

        // 4. Handle Dropdown Filter (Thematic Area)
        if ($request->filled('area')) {
            $query->whereHas('thematic_area', function($q) use ($request) {
                $q->where('area', $request->input('area'));
            });
        }
        
        // 5. Handle Search Bar
        if ($request->filled('search')) {
            $searchTerm = '%' . strtolower($request->input('search')) . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->whereRaw('LOWER(title) LIKE ?', [$searchTerm])
                ->orWhereHas('proponents', function($q) use ($searchTerm) {
                    $q->whereRaw('LOWER(name) LIKE ?', [$searchTerm]);
                })
                ->orWhereHas('thematic_area', function($q) use ($searchTerm) {
                    $q->whereRaw('LOWER(area) LIKE ?', [$searchTerm]);
                })
                ->orWhereHas('user.campus', function($q) use ($searchTerm) {
                    $q->whereRaw('LOWER(campus_name) LIKE ?', [$searchTerm]); 
                })
                ->orWhereHas('proposal_status', function($q) use ($searchTerm) {
                    $q->whereRaw('LOWER(status_name) LIKE ?', [$searchTerm]);
                });
            });
            $title = 'Search Results: ' . $request->input('search');
        }

        // 6. Pagination
        $researches = $query->with('user.campus', 'thematic_area', 'proposal_status')
                            ->orderBy('date_submitted', 'desc')
                            ->orderBy('research.id', 'desc') 
                            ->simplePaginate(10)
                            ->withQueryString(); 

        return view('layouts.guest-research-list', 
            compact('researches', 'title', 'source', 'allAreas'))
            ->with('searchTerm', $request->input('search'))
            ->with('selectedArea', $request->input('area'));
    }

    public function publicView($researchSlug)
    {
        $publiclyViewableStatuses = [11, 12, 13, 14, 15];

        $research = Research::with([
            'user.campus', 
            'thematic_area', 
            'proponents.category'
        ])->where('slug', $researchSlug)->firstOrFail();

        if (!in_array($research->proposal_status_id, $publiclyViewableStatuses)) {
            abort(404, 'Research not found or not publicly visible.');
        }

        return view('layouts.public-view', [
            'research' => $research,
        ]);
    }
}