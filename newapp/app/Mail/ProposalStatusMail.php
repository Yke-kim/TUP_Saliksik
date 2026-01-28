<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\{
    Research,
    SystemManagement
};

class ProposalStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $proposal;
    public $statusText;
    public $average;
    public $letterData;
    public $pdfError = false;

    /**
     * Create a new message instance.
     */
    public function __construct(Research $proposal, $statusText, $average = null, $letterData = [])
    {
        $this->proposal = $proposal;
        $this->statusText = $statusText;
        $this->average = $average;
        $this->letterData = $letterData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        // Determine the subject line based on the status
        $subject = str_contains(strtolower($this->statusText), 'approved')
            ? '🎉 Congratulations! Your Research Proposal Has Been Approved'
            : '📄 Reconsideration for Your Research Proposal';

        // Initialize the email with the markdown view
        $email = $this->subject($subject)
                      ->markdown('emails.proposal_status');

        //  Attach file only if approved
        if (str_contains(strtolower($this->statusText), 'approved')) {

            try {
                $data = [
                    'proposal' => $this->proposal,
                    'letterData' => $this->letterData,
                ];
                
                // In your Mailable's build() method:
                //$htmlContent = view('emails.congratulatory-letter', $data)->render();
                // Use the HTML to check for errors, then proceed to generate PDF
                //$pdfContent = Pdf::loadHtml($htmlContent)->output();
                // Generate the PDF content
                $pdfContent = Pdf::loadView('emails.congratulatory-letter', $data)->output();
                
                // Attach the generated PDF
                $email->attachData($pdfContent, 'Congratulatory_Letter.pdf', [
                    'mime' => 'application/pdf',
                ]);
            } catch (\Exception $e) {
                // If PDF generation fails, set the error flag to true
                $this->pdfError = true;
                // Optional: Log the error for debugging purposes
                logger()->error("PDF Generation failed for proposal #{$this->proposal->id}: " . $e->getMessage());
            }

            $contractPath = SystemManagement::where('campus_id', $this->proposal->user->campus_id)->where('purpose', 'research_contract_template')->first();
            $filePath = storage_path('app/public/'. $contractPath->file_path);
            
            if ($contractPath && $contractPath->file_path) {
                $email->attach($filePath, [
                    'as' => 'Research_Contract_Agreement.docx',
                    'mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ]);
            }
        }

        return $email;
    }
}