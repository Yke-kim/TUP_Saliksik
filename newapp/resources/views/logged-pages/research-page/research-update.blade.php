@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

<x-flash-message key="success" :show-errors="true" />
<x-flash-message key="error" :show-errors="false" />

<x-back-button :href="route('faculty.view.research', $research)"/>

<div class="mp-page-container">

   {{-- TAB BUTTONS --}}
    <section class="mp-card mp-selector" style="margin-top: 50px">
        <h2 id="selector-title" class="mp-section-title">Select Update Type</h2>

        <div id="formButtons" class="mp-button-grid" role="tablist" aria-label="Management sections">
            
            {{-- Button 1: PPMP/PR --}}
            <button 
                class="mp-btn mp-btn-ghost" 
                onclick="switchSection('ppmp-pr')"
                id="btn-ppmp-pr">
              🔄 Update PPMP / PR File   
            </button>

            {{-- Button 2: Progress Report --}}
            <button 
                class="mp-btn mp-btn-ghost" 
                onclick="switchSection('progress')"
                id="btn-progress">
              📝 Add Progress Report
            </button>

            {{-- Button 3: Terminal Report --}}
            <button 
                class="mp-btn mp-btn-ghost" 
                onclick="switchSection('terminal')"
                id="btn-terminal">
              📤 Submit Terminal Report
            </button>
        <div/> 
        
    </section>

    {{-- CONTENT AREA  --}}
    <div id="update-section-container" class="update-section-container">
        <!-- default view -->
        <div class="text-center text-muted p-5">
            <p>Select an option above to continue.</p>
        </div>

</div>

{{-- Template 1: PPMP / PR --}}
<template id="content-ppmp-pr">
    <div class="mp-card mp-form-section">
        <h3 class="mp-form-title text-red">Update PPMP or PR File</h3>
        <form action="{{ route('submit.research.update', $research) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="section" value="ppmp.pr">

            {{-- Input 1: PPMP --}}
            <div class="mb-3">
                <label class="fw-bold1">Upload Project Procurement Management Plan (PDF)</label>
                <div class="ru-file-upload-box">
                    <label for="ppmp_file" class="ru-choose-btn">Choose File</label>
                    <span class="ru-file-name">No file chosen</span>
                    <input type="file" id="ppmp_file" name="ppmp_file" class="ru-file-input-hidden" accept=".pdf" onchange="updateFileName(this)">
                </div>
            </div>

            {{-- Input 2: Purchase Request --}}
            <div class="mb-3">
                <label class="fw-bold1">Upload Purchase Request (PDF)</label>
                <div class="ru-file-upload-box">
                    <label for="pr_file" class="ru-choose-btn">Choose File</label>
                    <span class="ru-file-name">No file chosen</span>
                    <input type="file" id="pr_file" name="pr_file" class="ru-file-input-hidden" accept=".pdf" onchange="updateFileName(this)">
                </div>
            </div>

            <p class="proposal-box1 mt-4">
                <strong style="color: #c41f3b;">Note:</strong> {{ $submissionNote->content ?? '...' }}
            </p>

            <div class="proceed-check">
                <input type="checkbox" id="check-ppmp" class="proceed-checkbox">
                <label for="check-ppmp" class="span-proceed">I acknowledge the Data Privacy statement and agree to proceed.</label>
            </div>

            <button type="submit" class="btn-submit-action" disabled>Submit Update</button>
        </form>
    </div>
</template>

{{-- Template 2: Progress Report --}}
<template id="content-progress">
    <div class="mp-card mp-form-section">
        <h3 class="mp-form-title text-red">Add Progress Report</h3>
        <form action="{{ route('submit.research.update', $research) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="section" value="progress.report">

            <div class="mb-3">
                <label class="fw-bold1">Upload Progress Report (PDF)</label>
                <div class="ru-file-upload-box">
                    <label for="progress_file" class="ru-choose-btn">Choose File</label>
                    <span class="ru-file-name">No file chosen</span>
                    <input type="file" id="progress_file" name="progress_file" class="ru-file-input-hidden" accept=".pdf" required onchange="updateFileName(this)">
                </div>
            </div>

            <p class="proposal-box1 mt-4">
                <strong style="color: #c41f3b;">Note:</strong> {{ $submissionNote->content ?? '...' }}
            </p>

            <div class="proceed-check">
                <input type="checkbox" id="check-progress" class="proceed-checkbox">
                <label for="check-progress" class="span-proceed">I acknowledge the Data Privacy statement and agree to proceed.</label>
            </div>

            <button type="submit" class="btn-submit-action" disabled>Submit Progress Report</button>
        </form>
    </div>
</template>

{{-- Template 3: Terminal Report --}}
<template id="content-terminal">
    <div class="mp-card mp-form-section">
        <h3 class="mp-form-title text-red">Submit Terminal Report</h3>
        <form action="{{ route('submit.research.update', $research) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="section" value="terminal.report">

            <div class="mb-3">
                <label class="fw-bold1">Upload Terminal Report (PDF)</label>
                <div class="ru-file-upload-box">
                    <label for="terminal_file" class="ru-choose-btn">Choose File</label>
                    <span class="ru-file-name">No file chosen</span>
                    <input type="file" id="terminal_file" name="terminal_file" class="ru-file-input-hidden" accept=".pdf" required onchange="updateFileName(this)">
                </div>
            </div>

            <p class="proposal-box1 mt-4">
                <strong style="color: #c41f3b;">Note:</strong> {{ $submissionNote->content ?? '...' }}
            </p>

            <div class="proceed-check">
                <input type="checkbox" id="check-terminal" class="proceed-checkbox">
                <label for="check-terminal" class="span-proceed">I acknowledge the Data Privacy statement and agree to proceed.</label>
            </div>

            <button type="submit" class="btn-submit-action" disabled>Submit Terminal Report</button>
        </form>
    </div>
</template>
@endsection


