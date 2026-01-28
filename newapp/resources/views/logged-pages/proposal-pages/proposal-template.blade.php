@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')


<x-back-button :href="route('proposal-tab')"/>

<div class="stepper-container">
    <div class="stepper-item active">
        <div class="step-content">
            <span class="step-title">Download File Templates</span>
        </div>
        <div class="arrow-shape"></div>
    </div>
    
    <div class="stepper-item">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Research Submission</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Coordinator Evaluation</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">URDS Evaluation</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">In Research Colloquium</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Approved/ <br> Reconsidered</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Ongoing Research</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Ongoing with Update</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Completed Research</span>
        </div>
    </div>
</div>

<div class="container" id="proposal-template-card">
    <h1 style="margin-bottom:20px;">📄 Proposal Templates</h1>
    <p>You can download the available file templates below. Please use them when submitting your research proposals.</p>

    <div style="margin-top:20px;">
        <ul style="list-style:none; padding:0;">
            <li style="margin-bottom:15px;">
                <strong>Detailed Research Proposal Template (DOCX)</strong><br>
                <a href="{{ asset('storage/' . $drpTemplate->file_path); }}" 
                   class="btn btn-primary" 
                   download="Detailed_Research_Proposal_Template.docx">
                   ⬇ Download File
                </a>
            </li>
            <li>
                <p>Save a Word and PDF file of your Detailed Research Proposal for submission.</p><br>
            </li>

            <li style="margin-bottom:15px;">
                <strong>Project Procurement Management Plan Template (Excel)</strong><br>
                <a href="{{ asset('storage/' . $ppmpTemplate->file_path); }}" 
                   class="btn btn-primary" 
                   download="Project_Procurement_Management_Plan_Template.xlsx">
                   ⬇ Download File
                </a>
            </li>
            <li>
                <p>Save a PDF file of your Project Procurement Management Plan for submission.</p><br>
            </li>

            <li style="margin-bottom:15px;">
                <strong>Purchase Request Template (Excel)</strong><br>
                <a href="{{ asset('storage/' . $prTemplate->file_path); }}" 
                   class="btn btn-primary" 
                   download="Purchase_Request_Template.xlsx">
                   ⬇ Download File
                </a>
            </li>
            <li>
                <p>Save a PDF file of your Purchase Request for submission.</p><br>
            </li>
        </ul>
    </div>
    <a href="{{ route('proposal-pages.submit-proposal') }}" class="btn btn-proceed">
        Proceed to Proposal Submission
    </a>

</div>

@endsection