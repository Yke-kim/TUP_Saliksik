<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SystemManagement;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Event\Telemetry\System;

class SystemManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $assets = [
            'drp_template'    => database_path('seeders/assets/DRP_template.docx'),
            'ppmp_template'        => database_path('seeders/assets/PPMP_template.xlsx'),
            'pr_template' => database_path('seeders/assets/PR_template.xlsx'),
            'research_contract' => database_path('seeders/assets/ResearchContractAgreement.docx'),
            'progress_report_template' => database_path('seeders/assets/ResearchProgressReport.docx'),
            'terminal_report_template' => database_path('seeders/assets/TerminalReportTemplate.docx'),
            'urds_esign' => database_path('seeders/assets/urds_esign.png'),
            'urec_esign' => database_path('seeders/assets/urec_esign.png'),
            'footer_pic' => database_path('seeders/assets/BagongPilipinas.png'),
        ];

        // Ensure storage folders exist
        Storage::disk('public')->deleteDirectory('templates');
        Storage::disk('public')->makeDirectory('templates');

        Storage::disk('public')->deleteDirectory('esign');
        Storage::disk('public')->makeDirectory('esign');

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'submission_note',
            'file_path' => null,
            'content' => 'Please ensure that all uploaded file must accompany an E-Signature. Rest assured that all uploaded file with e-signature will be subject to data privacy in accordance to the Republic Act No. 10173 or the Data Privacy Act of 2012. (TUP Manila)',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'evaluation_note',
            'file_path' => null,
            'content' => 'Detailed Research Proposal that contains more than or equal to 20% of AI and Similarity Check should be Returned for Revision. (TUP Manila)',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'submission_note',
            'file_path' => null,
            'content' => 'Please ensure that all uploaded file must accompany an E-Signature. Rest assured that all uploaded file with e-signature will be subject to data privacy in accordance to the Republic Act No. 10173 or the Data Privacy Act of 2012. (TUP Taguig)',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'evaluation_note',
            'file_path' => null,
            'content' => 'Detailed Research Proposal that contains more than or equal to 20% of AI and Similarity Check should be Returned for Revision. (TUP Taguig)',
            'active' => true,
        ]);

        $targetPath1 = 'templates/' . 'DRP_template_Manila.docx';
        copy($assets['drp_template'], storage_path('app/public/' . $targetPath1));
        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'drp_template',
            'file_path' => $targetPath1,
            'content' => null,
            'active' => true,
        ]);

        $targetPath2 = 'templates/' . 'PPMP_template_Manila.docx';
        copy($assets['ppmp_template'], storage_path('app/public/' . $targetPath2));
        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'ppmp_template',
            'file_path' => $targetPath2,
            'content' => null,
            'active' => true,
        ]);

        $targetPath3 = 'templates/' . 'PR_template_Manila.docx';
        copy($assets['pr_template'], storage_path('app/public/' . $targetPath3));
        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'pr_template',
            'file_path' => $targetPath3,
            'content' => null,
            'active' => true,
        ]);

        $targetPath4 = 'templates/' . 'ResearchContract_Manila.docx';
        copy($assets['research_contract'], storage_path('app/public/' . $targetPath4));
        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'research_contract_template',
            'file_path' => $targetPath4,
            'content' => null,
            'active' => true,
        ]);

        $targetPath5 = 'templates/' . 'ProgressReport_Manila.docx';
        copy($assets['progress_report_template'], storage_path('app/public/' . $targetPath5));
        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'progress_report_template',
            'file_path' => $targetPath5,
            'content' => null,
            'active' => true,
        ]);

        $targetPath6 = 'templates/' . 'TerminalReport_Manila.docx';
        copy($assets['terminal_report_template'], storage_path('app/public/' . $targetPath6));
        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'terminal_report_template',
            'file_path' => $targetPath6,
            'content' => null,
            'active' => true,
        ]);

        $targetPath1 = 'templates/' . 'DRP_template_Taguig.docx';
        copy($assets['drp_template'], storage_path('app/public/' . $targetPath1));
        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'drp_template',
            'file_path' => $targetPath1,
            'content' => null,
            'active' => true,
        ]);

        $targetPath2 = 'templates/' . 'PPMP_template_Taguig.docx';
        copy($assets['ppmp_template'], storage_path('app/public/' . $targetPath2));
        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'ppmp_template',
            'file_path' => $targetPath2,
            'content' => null,
            'active' => true,
        ]);

        $targetPath3 = 'templates/' . 'PR_template_Taguig.docx';
        copy($assets['pr_template'], storage_path('app/public/' . $targetPath3));
        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'pr_template',
            'file_path' => $targetPath3,
            'content' => null,
            'active' => true,
        ]);

        $targetPath4 = 'templates/' . 'ResearchContract_Taguig.docx';
        copy($assets['research_contract'], storage_path('app/public/' . $targetPath4));
        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'research_contract_template',
            'file_path' => $targetPath4,
            'content' => null,
            'active' => true,
        ]);

        $targetPath5 = 'templates/' . 'ProgressReport_Taguig.docx';
        copy($assets['progress_report_template'], storage_path('app/public/' . $targetPath5));
        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'progress_report_template',
            'file_path' => $targetPath5,
            'content' => null,
            'active' => true,
        ]);

        $targetPath6 = 'templates/' . 'TerminalReport_Taguig.docx';
        copy($assets['terminal_report_template'], storage_path('app/public/' . $targetPath6));
        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'terminal_report_template',
            'file_path' => $targetPath6,
            'content' => null,
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'location',
            'file_path' => null,
            'content' => 'Ayala Blvd., Ermita, Manila, 1000, Philippines',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'tel_no',
            'file_path' => null,
            'content' => '+632-5301-3001 local 711',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'fax_no',
            'file_path' => null,
            'content' => '+632-8521-4063',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'email',
            'file_path' => null,
            'content' => 'urds@tup.edu.ph',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'website',
            'file_path' => null,
            'content' => 'www.tup.edu.ph',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'index_no',
            'file_path' => null,
            'content' => 'F-URD-4.1-RRC',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'issue_no',
            'file_path' => null,
            'content' => '01',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'direction',
            'file_path' => null,
            'content' => 'Using the criteria below, kindly rate the extent of your agreement on the quality and feasibility of the proposed reseach program/project/study with 5 and 1 as the highest and lowest scores, respectively.',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'chairman_of_judges',
            'file_path' => null,
            'content' => 'Chairman TUP Manila Judge',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'date_submission',
            'file_path' => null,
            'content' => 'December 10, 2026',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'urds_director',
            'file_path' => null,
            'content' => 'TUP Manila URDS Director Juan',
            'active' => true,
        ]);

        $targetPath10 = 'esign/' . 'urds_esign1.png';
        copy($assets['urds_esign'], storage_path('app/public/' . $targetPath10));
        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'urds_esign',
            'file_path' => $targetPath10,
            'content' => null,
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'vice_pres_urec',
            'file_path' => null,
            'content' => 'TUP Manila Vice President UREC',
            'active' => true,
        ]);

        $targetPath9 = 'esign/' . 'urec_esign1.png';
        copy($assets['urec_esign'], storage_path('app/public/' . $targetPath9));
        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'urec_esign',
            'file_path' => $targetPath9,
            'content' => null,
            'active' => true,
        ]);

        $targetPath13 = 'esign/' . 'bagongpilipinas1.png';
        copy($assets['footer_pic'], storage_path('app/public/' . $targetPath13));
        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'footer_pic',
            'file_path' => $targetPath13,
            'content' => null,
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'c_index_no',
            'file_path' => null,
            'content' => 'REF-QAA-INT-SCT-R04',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'c_transaction_id',
            'file_path' => null,
            'content' => 'URD-COM-INT-HCG',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'location',
            'file_path' => null,
            'content' => 'KM14 East Service Road, Western Bicutan, Taguig City',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'tel_no',
            'file_path' => null,
            'content' => '+632-5301-3001 local 711',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'fax_no',
            'file_path' => null,
            'content' => '+632-8521-4063',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'email',
            'file_path' => null,
            'content' => 'urds@tup.edu.ph',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'website',
            'file_path' => null,
            'content' => 'www.tup.edu.ph',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'index_no',
            'file_path' => null,
            'content' => 'F-URD-4.1-RRC',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'issue_no',
            'file_path' => null,
            'content' => '01',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'direction',
            'file_path' => null,
            'content' => 'Using the criteria below, kindly rate the extent of your agreement on the quality and feasibility of the proposed reseach program/project/study with 5 and 1 as the highest and lowest scores, respectively.',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'chairman_of_judges',
            'file_path' => null,
            'content' => 'Chairman TUP Taguig Judge',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'urds_director',
            'file_path' => null,
            'content' => 'TUP Taguig URDS Director Juan',
            'active' => true,
        ]);

        $targetPath11 = 'esign/' . 'urds_esign2.png';
        copy($assets['urds_esign'], storage_path('app/public/' . $targetPath11));
        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'urds_esign',
            'file_path' => $targetPath11,
            'content' => null,
            'active' => true,
        ]);


        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'date_submission',
            'file_path' => null,
            'content' => 'December 10, 2026',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'vice_pres_urec',
            'file_path' => null,
            'content' => 'TUP Taguig Vice President UREC',
            'active' => true,
        ]);

        $targetPath8 = 'esign/' . 'urec_esign2.png';
        copy($assets['urec_esign'], storage_path('app/public/' . $targetPath8));
        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'urec_esign',
            'file_path' => $targetPath8,
            'content' => null,
            'active' => true,
        ]);

        $targetPath14 = 'esign/' . 'bagongpilipinas2.png';
        copy($assets['footer_pic'], storage_path('app/public/' . $targetPath14));
        SystemManagement::create([
            'campus_id' => 2,
            'purpose' => 'footer_pic',
            'file_path' => $targetPath14,
            'content' => null,
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'c_index_no',
            'file_path' => null,
            'content' => 'REF-QAA-INT-SCT-R04',
            'active' => true,
        ]);

        SystemManagement::create([
            'campus_id' => 1,
            'purpose' => 'c_transaction_id',
            'file_path' => null,
            'content' => 'URD-COM-INT-HCG',
            'active' => true,
        ]);
    }
}
