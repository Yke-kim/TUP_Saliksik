<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

use App\Models\{
    ProposalStatus,
    AuditLog,
    Campuses,
    Colleges,
    ThematicArea,
    ResearcherCategories
};

class ArchiveAuditLogs extends Command
{
    protected $signature = 'audit:archive {--days=365}';

    protected $description = 'Move old audit logs to file storage and delete them from the database';

    public function handle()
    {
        $days = $this->option('days');
        $dateThreshold = \Carbon\Carbon::now()->subDays($days);

        $this->info("Archiving logs older than {$dateThreshold->toDateString()}...");

        $count = AuditLog::where('created_at', '<', $dateThreshold)->count();

        if ($count === 0) {
            $this->info("No logs found older than $days days.");
            return 0;
        }

        $filename = 'audit_archive_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $path = "archives/{$filename}";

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

        $stream = fopen('php://temp', 'r+');

        fputcsv($stream, [
            'Log ID', 
            'User Name', 
            'User Role', 
            'Campus',
            'Event/Action', 
            'Item Type', 
            'Item ID', 
            'Date & Time', 
            'Details (Changes)'
        ]);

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

        AuditLog::with('user.campus')
            ->where('created_at', '<', $dateThreshold)
            ->chunk(1000, function ($logs) use ($stream, $keyMap, $translate) {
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

                    $new = is_array($log->new_values) ? $log->new_values : json_decode($log->new_values, true) ?? [];
                    $old = is_array($log->old_values) ? $log->old_values : json_decode($log->old_values, true) ?? [];
                    if (!is_array($new)) $new = [];
                    if (!is_array($old)) $old = [];

                    $details = '';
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

                    fputcsv($stream, [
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

        rewind($stream);
        Storage::disk('local')->put($path, $stream);
        fclose($stream);

        AuditLog::where('created_at', '<', $dateThreshold)->delete();

        $this->info("Archived and deleted $count logs.");

        AuditLog::where('created_at', '<', $dateThreshold)->delete();
        $this->info("Archived and deleted $count logs.");

        $this->info("Checking for archive files older than 5 years...");

        $pruneThreshold = now()->subYears(5)->getTimestamp();

        $files = Storage::disk('local')->files('archives');
        $deletedCount = 0;

        foreach ($files as $file) {
            $lastModified = Storage::disk('local')->lastModified($file);

            if ($lastModified < $pruneThreshold) {
                Storage::disk('local')->delete($file);
                $this->info("Deleted old archive: " . basename($file));
                $deletedCount++;
            }
        }

        if ($deletedCount > 0) {
            $this->info("Cleanup complete. Deleted $deletedCount old archive file(s).");
        } else {
            $this->info("No old archive files found to delete.");
        }

        return 0;
    }
}