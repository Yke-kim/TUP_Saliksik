<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Files;
use App\Models\Research;

class FilesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Source sample files (you should place them inside database/seeders/assets/)
        $assets = [
            'proposal_pdf'    => database_path('seeders/assets/proposal.pdf'),
            'proposal_docx'   => database_path('seeders/assets/proposal.docx'),
            'ppmp_pdf'        => database_path('seeders/assets/ppmp.pdf'),
            'purchasereq_pdf' => database_path('seeders/assets/purchasereq.pdf'),
            'ai_check'       => database_path('seeders/assets/AI_Check.pdf'),
            'similarity_check' => database_path('seeders/assets/Similarity_Check.pdf'),
            'progress_report_pdf' => database_path('seeders/assets/progress_report.pdf'),
            'terminal_report_pdf' => database_path('seeders/assets/terminal_report.pdf'),
        ];

        // Ensure storage folders exist
        Storage::disk('public')->deleteDirectory('research_proposal');
        Storage::disk('public')->makeDirectory('research_proposal');

        Storage::disk('public')->deleteDirectory('research_proposal_word');
        Storage::disk('public')->makeDirectory('research_proposal_word');

        Storage::disk('public')->deleteDirectory('project_procurement_management_plan');
        Storage::disk('public')->makeDirectory('project_procurement_management_plan');

        Storage::disk('public')->deleteDirectory('purchase_request');
        Storage::disk('public')->makeDirectory('purchase_request');

        Storage::disk('public')->deleteDirectory('similarity_check');
        Storage::disk('public')->makeDirectory('similarity_check');

        Storage::disk('public')->deleteDirectory('ai_check');
        Storage::disk('public')->makeDirectory('ai_check');

        Storage::disk('public')->deleteDirectory('progress_report');
        Storage::disk('public')->makeDirectory('progress_report');

        Storage::disk('public')->deleteDirectory('terminal_report');
        Storage::disk('public')->makeDirectory('terminal_report');

        // Process each Research record
        Research::chunk(50, function ($researches) use ($assets) {
            foreach ($researches as $research) {

                // === Proposal (PDF) ===
                $fileName1   = (string) Str::uuid() . '.pdf';
                $targetPath1 = 'research_proposal/' . $fileName1;
                copy($assets['proposal_pdf'], storage_path('app/public/' . $targetPath1));
                Files::create([
                    'research_id'   => $research->id,
                    'purpose'       => 'research_proposal',
                    'original_name' => "proposal_{$research->id}.pdf",
                    'path'          => $targetPath1,
                ]);

                // === Proposal (DOCX) ===
                $fileName2   = (string) Str::uuid() . '.docx';
                $targetPath2 = 'research_proposal_word/' . $fileName2;
                copy($assets['proposal_docx'], storage_path('app/public/' . $targetPath2));
                Files::create([
                    'research_id'   => $research->id,
                    'purpose'       => 'research_proposal_word',
                    'original_name' => "proposal_{$research->id}.docx",
                    'path'          => $targetPath2,
                ]);

                // === PPMP (PDF) ===
                $fileName3   = (string) Str::uuid() . '.pdf';
                $targetPath3 = 'project_procurement_management_plan/' . $fileName3;
                copy($assets['ppmp_pdf'], storage_path('app/public/' . $targetPath3));
                Files::create([
                    'research_id'   => $research->id,
                    'purpose'       => 'project_procurement_management_plan',
                    'original_name' => "ppmp_{$research->id}.pdf",
                    'path'          => $targetPath3,
                ]);

                // === Purchase Request (PDF) ===
                $fileName4   = (string) Str::uuid() . '.pdf';
                $targetPath4 = 'purchase_request/' . $fileName4;
                copy($assets['purchasereq_pdf'], storage_path('app/public/' . $targetPath4));
                Files::create([
                    'research_id'   => $research->id,
                    'purpose'       => 'purchase_request',
                    'original_name' => "purchasereq_{$research->id}.pdf",
                    'path'          => $targetPath4,
                ]);

                if(in_array($research->proposal_status_id, [3, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15])){ 
                    // === Similarity Check (PDF) ===
                    $fileName5   = (string) Str::uuid() . '.pdf';
                    $targetPath5 = 'similarity_check/' . $fileName5;
                    copy($assets['similarity_check'], storage_path('app/public/' . $targetPath5));
                    Files::create([
                        'research_id'   => $research->id,
                        'purpose'       => 'similarity_check',
                        'original_name' => "similarity_check_{$research->id}.pdf",
                        'path'          => $targetPath5,
                    ]);

                    // === AI Check (PDF) ===
                    $fileName6   = (string) Str::uuid() . '.pdf';
                    $targetPath6 = 'ai_check/' . $fileName6;
                    copy($assets['ai_check'], storage_path('app/public/' . $targetPath6));
                    Files::create([
                        'research_id'   => $research->id,
                        'purpose'       => 'ai_check',
                        'original_name' => "ai_check_{$research->id}.pdf",
                        'path'          => $targetPath6,
                    ]);
                }

                if(in_array($research->proposal_status_id, [7, 8, 9, 10, 11, 12, 13, 14, 15])){
                    // Mark proposal file as verified for advanced stages
                    $proposalFiles = Files::where('research_id', $research->id)
                        ->whereIn('purpose', ['research_proposal', 'research_proposal_word', 'purchase_request', 'project_procurement_management_plan', 'similarity_check', 'ai_check'])
                        ->get();
                    foreach($proposalFiles as $proposalFile){
                        $proposalFile->verified = true;
                        $proposalFile->save();
                    }
                }

                if(in_array($research->proposal_status_id, [12, 13, 14, 15])){
                    // === Progress Report ===
                    $fileName7   = (string) Str::uuid() . '.pdf';
                    $targetPath7 = 'progress_report/' . $fileName7;
                    copy($assets['progress_report_pdf'], storage_path('app/public/' . $targetPath7));
                    Files::create([
                        'research_id'   => $research->id,
                        'purpose'       => 'progress_report',
                        'original_name' => "progress_report_{$research->id}.pdf",
                        'path'          => $targetPath7,
                    ]);
                }

                if($research->proposal_status_id === 15){
                    $proposalFiles = Files::where('research_id', $research->id)
                        ->where('purpose', 'progress_report')
                        ->get();
                    foreach($proposalFiles as $proposalFile){
                        $proposalFile->verified = true;
                        $proposalFile->save();
                    }
                    // === Terminal Report ===
                    $fileName8   = (string) Str::uuid() . '.pdf';
                    $targetPath8 = 'terminal_report/' . $fileName8;
                    copy($assets['terminal_report_pdf'], storage_path('app/public/' . $targetPath8));
                    Files::create([
                        'research_id'   => $research->id,
                        'purpose'       => 'terminal_report',
                        'original_name' => "terminal_report_{$research->id}.pdf",
                        'path'          => $targetPath8,
                        'verified'      => true,
                    ]);
                }   
            }
        });
    }
}
