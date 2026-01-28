<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Models\{
    AuditLog,
    Research,
    ResearchProponent
};

class ReportController extends Controller
{
    public function exportUrdCsv($section, Request $request)
    {
        $user = Auth::user();
        $year = $request->input('year') ?? Carbon::now()->year;
        $proposalStatusFilter = $request->input('proposal_status');
        $researchStatusFilter = $request->input('research_status');
        $areaFilter = $request->input('area');
        $sexFilter = $request->input('sex');

        $readableSection = ucwords(str_replace('_', ' ', $section));

        AuditLog::create([
            'user_id'        => $user->id,
            'event'          => "Admin Downloaded {$readableSection} Report (CSV)", 
            'auditable_type' => Research::class,
            'auditable_id'   => 0,
            'user_agent'     => $request->userAgent(),
            'new_values'     => [
                'section_downloaded' => $section,
                'year' => $year instanceof \Carbon\Carbon ? $year->toDateString() : $year,
                'scope'             => 'Campus Wide',
                'format'            => 'CSV'
            ],
        ]);
        
        // Research Submissions Query
        $researchSubmissionsQuery = Research::whereYear('date_submitted', $year)
            ->whereIn('proposal_status_id', [9, 10, 11, 12, 13, 14, 15])
            ->whereHas('user', fn($q) => $q->where('campus_id', $user->campus_id));

        if ($proposalStatusFilter) {
            $researchSubmissionsQuery->where(function ($query) use ($proposalStatusFilter) {
                if ($proposalStatusFilter === 'approved') {
                    $query->whereIn('proposal_status_id', [11, 12, 13, 14, 15]);
                } elseif ($proposalStatusFilter === 'reconsidered') {
                    $query->whereIn('proposal_status_id', [9, 10]);
                }
            });
        }
        $researchSubmissions = $researchSubmissionsQuery->get();

        // Research Progress & Thematic Areas Query
        $researchProgressQuery = Research::whereYear('date_started', $year)
            ->whereIn('proposal_status_id', [11, 12, 13, 14, 15])
            ->whereHas('user', fn($q) => $q->where('campus_id', $user->campus_id));

        if ($researchStatusFilter) {
            $researchProgressQuery->where(function ($query) use ($researchStatusFilter) {
                if ($researchStatusFilter === 'ongoing') {
                    $query->whereIn('proposal_status_id', [11, 12, 13, 14]);
                } elseif ($researchStatusFilter === 'completed') {
                    $query->where('proposal_status_id', 15);
                }
            });
        }
        
        if ($areaFilter) {
            $researchProgressQuery->whereHas('thematic_area', fn($q) => $q->where('area', $areaFilter));
        }
        
        $researchProgress = $researchProgressQuery->get();
        $researchThematicAreas = $researchProgress; // Filtered data for thematic area export

        $researchersForExport = ResearchProponent::whereHas('research', function ($query) use ($user, $year) {
                $query->whereYear('date_started', $year)
                      ->whereIn('proposal_status_id', [11, 12, 13, 14, 15])
                      ->whereHas('user', fn($q) => $q->where('campus_id', $user->campus_id));
            })
            ->when($sexFilter, fn($q) => $q->where('sex', ucfirst($sexFilter)))
            ->get();
        
        switch ($section) {
            case 'research_summary':
                return $this->csvResearchSummary($researchSubmissions, $year, $request);

            case 'research_submission':
                return $this->csvResearchSubmission($researchSubmissions, $year, $request);

            case 'research_progress':
                return $this->csvResearchProgress($researchProgress, $year, $request);

            case 'research_thematic_area':
                return $this->csvResearchThematicArea($researchThematicAreas, $year, $request);

            case 'researchers':
                return $this->csvResearchers($researchersForExport, $year, $request);

            default:
                abort(404);
        }
    }

    public function exportCoordinatorCsv($section, Request $request)
    {
        $user = Auth::user();
        $year = $request->input('year') ?? Carbon::now()->year;
        $proposalStatusFilter = $request->input('proposal_status');
        $researchStatusFilter = $request->input('research_status');
        $areaFilter = $request->input('area');
        $sexFilter = $request->input('sex');

        // Research Submissions Query
        $researchSubmissionsQuery = Research::whereYear('date_submitted', $year)
            ->whereIn('proposal_status_id', [9, 10, 11, 12, 13, 14, 15])
            ->whereHas('user', fn($q) => $q->where('campus_id', $user->campus_id)
                                        ->where('college_id', $user->college_id));

        if ($proposalStatusFilter) {
            $researchSubmissionsQuery->where(function ($query) use ($proposalStatusFilter) {
                if ($proposalStatusFilter === 'approved') {
                    $query->whereIn('proposal_status_id', [11, 12, 13, 14, 15]);
                } elseif ($proposalStatusFilter === 'reconsidered') {
                    $query->whereIn('proposal_status_id', [9, 10]);
                }
            });
        }
        $researchSubmissions = $researchSubmissionsQuery->get();

        // Research Progress & Thematic Areas Query
        $researchProgressQuery = Research::whereYear('date_started', $year)
            ->whereIn('proposal_status_id', [11, 12, 13, 14, 15])
            ->whereHas('user', fn($q) => $q->where('campus_id', $user->campus_id)
                                        ->where('college_id', $user->college_id));

        if ($researchStatusFilter) {
            $researchProgressQuery->where(function ($query) use ($researchStatusFilter) {
                if ($researchStatusFilter === 'ongoing') {
                    $query->whereIn('proposal_status_id', [11, 12, 13, 14]);
                } elseif ($researchStatusFilter === 'completed') {
                    $query->where('proposal_status_id', 15);
                }
            });
        }
        
        if ($areaFilter) {
            $researchProgressQuery->whereHas('thematic_area', fn($q) => $q->where('area', $areaFilter));
        }
        
        $researchProgress = $researchProgressQuery->get();
        $researchThematicAreas = $researchProgress; // Filtered data for thematic area export

        $researchersForExport = ResearchProponent::whereHas('research', function ($query) use ($user, $year) {
                $query->whereYear('date_started', $year)
                      ->whereIn('proposal_status_id', [11, 12, 13, 14, 15])
                      ->whereHas('user', fn($q) => $q->where('campus_id', $user->campus_id)
                                                    ->where('college_id', $user->college_id));
            })
            ->when($sexFilter, fn($q) => $q->where('sex', ucfirst($sexFilter)))
            ->get();

        $readableSection = ucwords(str_replace('_', ' ', $section));

        AuditLog::create([
            'user_id'        => $user->id,
            'event'          => "Coordinator Downloaded {$readableSection} Report (CSV)",
            'auditable_type' => Research::class,
            'auditable_id'   => 0,
            'user_agent'     => $request->userAgent(),
            'new_values'     => [
                'section_downloaded' => $section,
                'year' => $year instanceof \Carbon\Carbon ? $year->toDateString() : $year,
                'scope'              => 'College Only'
            ],
        ]);
        switch ($section) {
            case 'research_summary':
                return $this->csvResearchSummary($researchSubmissions, $year, $request);

            case 'research_submission':
                return $this->csvResearchSubmission($researchSubmissions, $year, $request);

            case 'research_progress':
                return $this->csvResearchProgress($researchProgress, $year, $request);

            case 'research_thematic_area':
                return $this->csvResearchThematicArea($researchThematicAreas, $year, $request);

            case 'researchers':
                return $this->csvResearchers($researchProgress, $year, $request);

            default:
                abort(404);
        }
    }

    private function getFilterSuffix(Request $request): string
    {
        $filters = [];
        
        // Check for proposal status filter
        if ($request->filled('proposal_status')) {
            $filters[] = $request->input('proposal_status');
        }

        // Check for research status filter
        if ($request->filled('research_status')) {
            $filters[] = $request->input('research_status');
        }

        // Check for thematic area filter
        if ($request->filled('area')) {
            $filters[] = str_replace([' ', '/', '-'], '_', strtolower($request->input('area')));
        }

        // Check for sex filter
        if ($request->filled('sex')) {
            $filters[] = $request->input('sex');
        }

        if (!empty($filters)) {
            return '_filtered_' . implode('_', $filters);
        }

        return '';
    }

    private function csvResearchSummary($researchSubmissions, $year, Request $request)
    {
        $suffix = $this->getFilterSuffix($request);
        // Filename will be: research_summary_2025_filtered_...csv
        $filename = "research_summary_" . $year . $suffix . ".csv";

        $columns = ["College", "Proposed", "Ongoing", "Completed", "Reconsidered", "Approved Budget"];

        $callback = function() use ($researchSubmissions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $groups = $researchSubmissions->groupBy('user.college.college_name');

            foreach ($groups as $college => $group) {
                $approvedBudget = $group->whereIn('proposal_status_id', [11, 12, 13, 14, 15])->sum('budget');
                fputcsv($file, [
                    $college,
                    $group->count(),
                    $group->whereIn('proposal_status_id', [11,12,13,14])->count(),
                    $group->where('proposal_status_id', 15)->count(),
                    $group->whereIn('proposal_status_id', [9,10])->count(),
                    number_format($approvedBudget, 2),
                ]);
            }

            // 2. Calculate the grand totals
            $grandTotalProposed = $researchSubmissions->count();
            $grandTotalOngoing = $researchSubmissions->whereIn('proposal_status_id', [11,12,13,14])->count();
            $grandTotalCompleted = $researchSubmissions->where('proposal_status_id', 15)->count();
            $grandTotalReconsidered = $researchSubmissions->whereIn('proposal_status_id', [9,10])->count();
            $grandTotalBudget = $researchSubmissions->whereIn('proposal_status_id', [11, 12, 13, 14, 15])->sum('budget');

            // 3. Write the total row
            fputcsv($file, [
                'TOTAL', // The label for the total row
                $grandTotalProposed,
                $grandTotalOngoing,
                $grandTotalCompleted,
                $grandTotalReconsidered,
                number_format($grandTotalBudget, 2),
            ]);

            fclose($file);
        };

        return response()->streamDownload($callback, $filename);
    }

    private function csvResearchSubmission($data, $year, Request $request)
    {
        $suffix = $this->getFilterSuffix($request);
        $filename = "research_submission_" . $year . $suffix . ".csv";
        $columns = ["#", "Title", "College/Campus", "Thematic Area", "Proponents", "Status", "Date Submitted"];

        return response()->streamDownload(function() use ($data, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $counter = 0;

            foreach ($data as $r) {
                $counter++;
                if (in_array($r->proposal_status_id, [9,10])){
                    $status = 'Reconsidered';
                } elseif (in_array($r->proposal_status_id, [11, 12, 13, 14, 15])) {
                    $status = 'Approved';
                } else {
                    $status = $r->proposal_status->status_name;
                }
                $collegeCampus = ($r->user?->college?->college_name ?? 'N/A') . '/' . ($r->user?->campus?->campus_name ?? 'N/A');
                fputcsv($file, [
                    $counter,
                    $r->title,
                    $collegeCampus,
                    $r->thematic_area->area ?? 'N/A',
                    $r->proponents->pluck('name')->implode(', '),
                    $status,
                    $r->date_submitted,
                ]);
            }

            fclose($file);
        }, $filename);
    }

    private function csvResearchProgress($data, $year, Request $request)
    {
        $suffix = $this->getFilterSuffix($request);
        $filename = "research_progress_" . $year . $suffix . ".csv";
        $columns = [
            "#",
            "College/Campus", 
            "Thematic Area", 
            "Year", 
            "Proponents", 
            "Research Title", 
            "Duration", 
            "Approved Budget", 
            "Research Status",
            "Date Started",
            "Date Completed"
        ];

        return response()->streamDownload(function() use ($data, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            $counter = 0;

            foreach ($data as $r) {
                $counter++; 

                if (in_array($r->proposal_status_id, [11, 12, 13, 14])) {
                    $status = 'Ongoing';
                } elseif ($r->proposal_status_id == 15) {
                    $status = 'Completed';
                } else {
                    $status = $r->proposal_status->status_name ?? 'N/A'; 
                }

                $collegeCampus = ($r->user?->college?->college_name ?? 'N/A') . '/' . ($r->user?->campus?->campus_name ?? 'N/A');

                $thematicArea = $r->thematic_area->area ?? 'N/A';

                $year = $r->date_started ? \Carbon\Carbon::parse($r->date_started)->format('Y') : 'N/A';

                $proponents = $r->proponents->pluck('name')->implode(', ');

                $duration = $r->duration_months . ' months';

                $budget = 'PHP ' . number_format($r->budget, 2);

                fputcsv($file, [
                    $counter, 
                    $collegeCampus,
                    $thematicArea,
                    $year,
                    $proponents,
                    $r->title,
                    $duration,
                    $budget,
                    $status,
                    $r->date_started,
                    $r->date_completed ?? 'N/A',
                ]);
            }

            fclose($file);
        }, $filename);
    }

    private function csvResearchThematicArea($data, $year, Request $request)
    {
        $suffix = $this->getFilterSuffix($request);
        $filename = "research_thematic_area_" . $year . $suffix . ".csv";
        $columns = ["#", "Thematic Area", "Title", "College", "Proponents", "Approved Budget", "Duration", "Status"];

        $groupedData = $data->groupBy(function ($item) {
            return $item->thematic_area->area ?? 'N/A';
        });

        return response()->streamDownload(function() use ($groupedData, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $counter = 0;

            foreach ($groupedData as $thematicArea => $research) {

                foreach ($research as $r) {
                    $counter++;
                    if (in_array($r->proposal_status_id, [11, 12, 13, 14])) {
                        $status = 'Ongoing';
                    } elseif ($r->proposal_status_id == 15) {
                        $status = 'Completed';
                    } else {
                        $status = $r->proposal_status->status_name;
                    }
                    fputcsv($file, [
                        $counter,
                        $thematicArea,
                        $r->title,
                        $r->user->college->college_name,
                        $r->proponents->pluck('name')->implode(', '),
                        number_format($r->budget, 2),
                        $r->duration_months . ' months',
                        $status,
                    ]);
                }
            }

            fclose($file);
        }, $filename);
    }

    private function csvResearchers($data, $year, Request $request)
    {
        $suffix = $this->getFilterSuffix($request);
        $filename = "researchers_" . $year . $suffix . ".csv";
        $columns = ["#", "Name", "Sex"];

        $researchers = $data->flatMap->proponents->unique('name');

        return response()->streamDownload(function() use ($researchers, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $counter = 0;

            foreach ($researchers as $r) {
                $counter++;
                fputcsv($file, [
                    $counter,
                    $r->name,
                    $r->sex
                ]);
            }

            fclose($file);
        }, $filename);
    }

}