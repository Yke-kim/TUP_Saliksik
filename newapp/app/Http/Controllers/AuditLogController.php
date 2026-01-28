<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;

use Illuminate\Support\Facades\{
    Auth,
    Response,
    Storage
};

use App\Models\{
    ProposalStatus,
    Campuses,
    Colleges,
    ThematicArea,
    ResearcherCategories
};

class AuditLogController extends Controller
{
    public function export()
    {
        if (Auth::user()->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $fileName = "audit_logs_" . date('Y-m-d_H-i') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'Log ID', 
            'User Name', 
            'User Role', 
            'Campus',
            'Event/Action', 
            'Item Type', 
            'Item ID',
            'Date & Time', 
            'Details (Changes)'
        ];

        $statusMap   = ProposalStatus::pluck('status_name', 'id')->toArray();
        $campusMap   = Campuses::pluck('campus_name', 'id')->toArray();
        $collegeMap  = Colleges::pluck('college_name', 'id')->toArray();
        $themeMap    = ThematicArea::pluck('area', 'id')->toArray();
        $catMap      = ResearcherCategories::pluck('category', 'id')->toArray();

        $keyMap = [
            'proposal_status_id' => 'Status',
            'campus_id'          => 'Campus',
            'college_id'         => 'College',
            'thematic_area_id'   => 'Thematic Area',
            'users_id'           => 'User ID',
            'budget'             => 'Budget',
            'title'              => 'Title',
            'description'        => 'Description',
            'remarks'            => 'Remarks',
            'active'             => 'Active Status',
            'contract_submitted' => 'Contract Submitted',
        ];

        $callback = function() use ($columns, $statusMap, $campusMap, $collegeMap, $themeMap, $catMap, $keyMap) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            AuditLog::with('user.campus')
                ->orderBy('created_at', 'desc')
                ->chunk(1000, function($logs) use ($file, $statusMap, $campusMap, $collegeMap, $themeMap, $catMap, $keyMap) {
                    foreach ($logs as $log) {
                        $userName   = 'System/Guest';
                        $userRole   = 'N/A';
                        $campusName = 'N/A';

                        if ($log->user) {
                            $userName   = $log->user->first_name . ' ' . $log->user->last_name;
                            $userRole   = ucfirst($log->user->user_role);
                            $campusName = $log->user->campus->campus_name ?? 'N/A';
                        }
                        elseif ($log->auditable_type === 'App\Models\Panelists') {
                            $panelist = \App\Models\Panelists::with('campus')->find($log->auditable_id);
                            if ($panelist) {
                                $userName   = "Panelist: " . $panelist->first_name . ' ' . $panelist->last_name;
                                $userRole   = 'Panelist';
                                $campusName = $panelist->campus->campus_name ?? 'N/A';
                            }
                        }
                        elseif ($log->auditable_type === 'App\Models\Ratings') {
                            $rating = \App\Models\Ratings::with('panelists.campus')->find($log->auditable_id);
                            if ($rating && $rating->panelists) {
                                $userName   = "Panelist: " . $rating->panelists->first_name . ' ' . $rating->panelists->last_name;
                                $userRole   = 'Panelist';
                                $campusName = $rating->panelists->campus->campus_name ?? 'N/A';
                            }
                        }
                        $details = '';
                        $new = is_array($log->new_values) ? $log->new_values : json_decode($log->new_values, true) ?? [];
                        $old = is_array($log->old_values) ? $log->old_values : json_decode($log->old_values, true) ?? [];
                        $translate = function($key, $val) use ($statusMap, $campusMap, $collegeMap, $themeMap, $catMap) {
                            if ($val === null || $val === '') return 'N/A';
                            if ($key === 'proposal_status_id') return $statusMap[$val] ?? $val;
                            if ($key === 'campus_id')          return $campusMap[$val] ?? $val;
                            if ($key === 'college_id')         return $collegeMap[$val] ?? $val;
                            if ($key === 'thematic_area_id')   return $themeMap[$val] ?? $val;
                            
                            if ($key === 'active')             return $val ? 'Active' : 'Inactive';
                            if ($key === 'contract_submitted') return $val ? 'Yes' : 'No';

                            if (is_array($val)) return json_encode($val, JSON_UNESCAPED_SLASHES);

                            return $val;
                        };

                        $contextKeys = ['research_title', 'panelist_name', 'panelist_username', 'remarks', 'score', 'description'];

                        if (!empty($old)) {
                            foreach($new as $key => $val) {
                                if ($key === 'updated_at' || $key === 'created_at') continue;
                                
                                $label = $keyMap[$key] ?? ucwords(str_replace('_', ' ', $key));
                                $originalVal = $old[$key] ?? 'N/A';
    
                                if (in_array($key, $contextKeys) && $originalVal === 'N/A') {
                                    $val = $translate($key, $val);
                                    $details .= "[$label: $val] ";
                                    continue; 
                                }
    
                                if ($originalVal !== $val) {
                                    $original = $translate($key, $originalVal);
                                    $updated  = $translate($key, $val);
                                    $details .= "[$label: $original -> $updated] "; 
                                }
                            }
                        } else {
                            foreach($new as $key => $val) {
                                $label = $keyMap[$key] ?? ucwords(str_replace('_', ' ', $key));
                                $val   = $translate($key, $val);
                                $details .= "[$label: $val] ";
                            }
                        }

                        fputcsv($file, [
                            $log->id,
                            $userName,  
                            $userRole,
                            $campusName,
                            $log->event,
                            class_basename($log->auditable_type ?? 'N/A'),
                            $log->auditable_id ?? 'N/A',
                            $log->created_at->format('Y-m-d H:i:s'),
                            $details
                        ]);
                    }
                });

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function listArchives()
    {
        if (Auth::user()->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $files = Storage::disk('local')->files('archives');

        rsort($files);

        $archives = [];
        foreach ($files as $filePath) {
            $archives[] = [
                'filename' => basename($filePath),
                'size'     => $this->formatBytes(Storage::disk('local')->size($filePath)),
                'date'     => date('F d, Y H:i', Storage::disk('local')->lastModified($filePath)),
            ];
        }

        return view('logged-pages.urds-pages.audit-archives', compact('archives'));
    }

    public function downloadArchive($filename)
    {
        if (Auth::user()->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $filename = basename($filename); 
        $path = 'archives/' . $filename;

        $path = storage_path('app/private/' . $path);
        if (!file_exists($path)) abort(404, 'File not found.');
        
        return response()->download($path);
    }

    private function formatBytes($bytes, $precision = 2) { 
        $units = ['B', 'KB', 'MB', 'GB', 'TB']; 
        $bytes = max($bytes, 0); 
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024)); 
        $pow = min($pow, count($units) - 1); 
        $bytes /= pow(1024, $pow); 
        return round($bytes, $precision) . ' ' . $units[$pow]; 
    }
}