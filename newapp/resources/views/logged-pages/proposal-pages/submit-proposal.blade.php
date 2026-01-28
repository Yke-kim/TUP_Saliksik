@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')
    @php
        $projectLeaderCategory = $categories->firstWhere('category', 'Project Leader');
        $associateCategory = $categories->firstWhere('category', 'Associate Researcher');

        // State Detection
        $isEdit = isset($proposal) && !isset($existingProposal);
        $isDuplicate = isset($existingProposal);
        
        // Title: Priority -> Old Input, then Duplicate object, then Edit object
        $titleValue = old('title', $existingProposal->title ?? $proposal->title ?? '');
        
        // Other fields: ONLY carry over if we are EDITING a draft.
        $descValue = old('description', $isEdit ? $proposal->description : '');
        $budgetValue = old('budget', $isEdit ? $proposal->budget : '');
        $durationValue = old('duration_months', $isEdit ? $proposal->duration_months : '');
        $thematicValue = old('thematic_area_id', $isEdit ? $proposal->thematic_area_id : '');

        $displayProponents = collect();
        if ($isDuplicate) {
            $displayProponents = $existingProposal->proponents;
        } elseif ($isEdit) {
            $displayProponents = $proposal->proponents;
        }

        if ($isEdit) {
            $formAction = route('proposals.update', $proposal->slug);
        } elseif ($isDuplicate) {
            $formAction = route('proposal.submit', ['slug' => $existingProposal->slug]);
        } else {
            $formAction = route('proposal.submit');
        }
    @endphp
    
    <x-flash-message key="success" :show-errors="true" />
    <x-flash-message key="error" :show-errors="false" />

    @if(isset($proposal) && $proposal->proposal_status_id === 2)
        <x-back-button :href="route('list.of.drafts', ['view' => 'drafts'])"/>
    @elseif(isset($proposal) && $proposal->proposal_status_id === 3)
        <x-back-button :href="route('proposal.revisions', ['view' => 'forRevision'])"/>
    @elseif(isset($existingProposal) && $existingProposal->proposal_status_id === 10)
        <x-back-button :href="route('proposal.reconsidered', ['view' => 'reconsidered'])"/>
    @else
        <x-back-button :href="route('proposal-tab')" />
    @endif

<div class="stepper-container">
    <div class="stepper-item completed">
        <div class="step-content">
            <span class="step-title">Download File Templates</span>
        </div>
        <div class="arrow-shape"></div>
    </div>
    
    <div class="stepper-item active">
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


    <div class="wrapper-proposal-submission">
        @if($isEdit)
            <h1 class="proposal-text">Edit Proposal Submission</h1>
        @elseif($isDuplicate)
            <h1 class="proposal-text">Proposal Submission based on Reconsidered Proposal</h1>
        @else
            <h1 class="proposal-text">Proposal Submission</h1>
        @endif
        <p id="error-message"></p>

        <form id="form-proposal" 
            action="{{ $formAction }}" 
            method="POST" 
            class="proposal-form" 
            enctype="multipart/form-data">
            @csrf

            <div>
                <p class="proposal-box1"><span> <strong style="color: #c41f3b;">Note:</strong> {{ $submissionNote->content }}</span></p>
            </div>

            @if(!auth()->user()->is_user_verified)
                <p class="proposal-box1"><span> <strong style="color: #c41f3b;">Note:</strong> Accounts for Pending Verification cannot submit proposals.</span></p>
            @endif
            
            @if($isEdit)
                @method('PUT')
            @endif
            <datalist id="faculty-list">
                @foreach($facultyUsers as $user)
                    <option 
                        value="{{ trim($user->first_name.' '.$user->middle_name.' '.$user->last_name) }}" 
                        data-sex="{{ $user->sex }}">
                    </option>
                @endforeach
            </datalist>
            <div class="proposal-box">
                <p class="proposal-p">Title: </p>
                <textarea name="title" required>{{ $titleValue }}</textarea>
            </div>
            <div class="proposal-box">
                <p class="proposal-p">Proponent/s:</p>
                <div id="proponents-wrapper">
                    @if($displayProponents->isNotEmpty())
                        @foreach($displayProponents as $index => $proponent)
                            <div class="proponent-group">
                                <input type="text" 
                                    name="research_proponents[]" 
                                    placeholder="Proponent Name" 
                                    required 
                                    value="{{ old('research_proponents.'.$index, $proponent->name) }}" 
                                    list="faculty-list">

                                <select name="researcher_category_ids[]" class="researcher-category" required {{ $proponent->researcher_category_id === 1 ? 'disabled data-locked=1' : '' }}>
                                    <option value="" hidden selected>Select Researcher Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" 
                                            {{ (old('researcher_category_ids.'.$index, $proponent->researcher_category_id ?? '') == $category->id) ? 'selected' : '' }}>
                                            {{ $category->category }}
                                        </option>
                                    @endforeach
                                </select>
                                
                                @if($proponent->researcher_category_id === 1)
                                    <input type="hidden" name="researcher_category_ids[]"  value="{{ $proponent->researcher_category_id ?? ''}}">
                                @endif

                                <select name="researcher_sex[]" class="researcher-sex" required {{ $proponent->users_id !== null ? 'disabled data-locked=1' : '' }}>
                                    <option value="" hidden>Select Sex</option>
                                    <option value="Male" {{ (old('researcher_sex.'.$index, $proponent->sex ?? '') == 'Male') ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ (old('researcher_sex.'.$index, $proponent->sex ?? '') == 'Female') ? 'selected' : '' }}>Female</option>
                                </select>

                                @if($proponent->users_id !== null)
                                    <input type="hidden" name="researcher_sex[]" value="{{ $proponent->sex ?? '' }}">
                                @endif

                                <button type="button" class="add-proponent">+</button>
                                <button type="button" class="remove-proponent">-</button>
                            </div>
                        @endforeach
                    @else
                        
                        @php
                            $firstProponent = auth()->user()->first_name . ' ' . auth()->user()->middle_name . ' ' . auth()->user()->last_name;
                            $firstSex = auth()->user()->sex;
                        @endphp

                        {{-- First proponent (locked sex, hidden input) --}}
                        <div class="proponent-group">
                            <input type="text" name="research_proponents[]" placeholder="Proponent Name" required 
                                value="{{ old('research_proponents.0', $firstProponent) }}" list="faculty-list">

                            <select class="researcher-category" disabled>
                                <option value="" hidden selected>Select Researcher Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ $projectLeaderCategoryId == $category->id ? 'selected' : '' }}>
                                        {{ $category->category }}
                                    </option>
                                @endforeach
                            </select>
                            {{-- Hidden input to submit sex --}}
                            <input type="hidden" name="researcher_category_ids[]"  value="{{ $projectLeaderCategoryId }}">

                            {{-- Disabled sex select --}}
                            <select class="researcher-sex" disabled>
                                <option value="" hidden>Select Sex</option>
                                <option value="Male" {{ $firstSex == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $firstSex == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>

                            {{-- Hidden input to submit sex --}}
                            <input type="hidden" name="researcher_sex[]" value="{{ $firstSex }}">

                            <button type="button" class="remove-proponent" style="display:none;">-</button>
                            <button type="button" class="add-proponent">+</button>
                        </div>
                    @endif
                </div>

            </div>
            <div class="proposal-box">
                <p class="proposal-p">Thematic Area:</p>
                <select id="thematic-area" name="thematic_area_id" required>
                    <option value="" hidden>
                        -- Select Thematic Area --
                    </option>
                    @foreach ($thematicAreas as $area)
                        <option value="{{ $area->id }}" 
                            {{ $thematicValue == $area->id ? 'selected' : '' }}>
                            {{ $area->area }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="proposal-box">
                <p class="proposal-p">Description:</p>
                <textarea placeholder="Enter your research description here..." name="description" required>{{ $descValue }}</textarea>
                
            </div>
            <div class="proposal-box">
                <p class="proposal-p">Proposed Budget:</p>
                <input 
                        type="text" 
                        name="budget" 
                        id="budget" 
                        value="{{ $budgetValue }}" 
                        required 
                        placeholder="Enter amount"
                >
            </div>

            <div class="proposal-box">
                <p class="proposal-p">Duration (in Months):</p>
                <input 
                    type="text"
                    name="duration_months"
                    id="duration_months"
                    value="{{ $durationValue }}"
                    required
                    placeholder="Enter number of months"
                    maxlength="2"
                    pattern="^[1-9][0-9]?$"
                    title="Please enter a valid duration (1–99 months)"
                >
            </div>

                @php
                    if (isset($proposal)) {
                        $file1 = $proposal->files->firstWhere('purpose', 'research_proposal');
                        $file1b = $proposal->files->firstWhere('purpose', 'research_proposal_word');
                        $file2 = $proposal->files->firstWhere('purpose', 'project_procurement_management_plan');
                        $file3 = $proposal->files->firstWhere('purpose', 'purchase_request');
                    } else {
                        $file1 = $file1b = $file2 = $file3 = null;
                    }
                @endphp

                <div class="file-upload-grid">
                    <div class="proposal-file-box">
                        <p class="proposal-p">Upload Detailed Research Proposal PDF File:</p>
                        @if($file1)
                            <div class="current-file-box">
                                <p>
                                    Current File:
                                    <a href="{{ route('files.download', $file1->slug) }}" target="_blank">
                                        {{ $file1->original_name }}
                                    </a>
                                </p>
                            </div>
                        @endif
                        <div class="proposal-file-box-input">
                            <input type="file" name="file1" id="file1" accept=".pdf" {{ ($isEdit && $file1) ? '' : 'required' }}>
                        </div>
                    </div>

                    <div class="proposal-file-box">
                        <p class="proposal-p">Upload Detailed Research Proposal Word File:</p>
                        @if($file1b)
                            <div class="current-file-box">
                                <p>
                                    Current File:
                                    <a href="{{ route('files.download', $file1b->slug) }}" target="_blank">
                                        {{ $file1b->original_name }}
                                    </a>
                                </p>
                            </div>
                        @endif
                        <div class="proposal-file-box-input">
                            <input type="file" name="file1b" id="file1b" accept=".doc,.docx" {{ ($isEdit && $file1b) ? '' : 'required' }}>
                        </div>
                    </div>

                    <div class="proposal-file-box">
                        <p class="proposal-p">Upload Project Procurement Management Plan PDF File:</p>
                        @if($file2)
                            <div class="current-file-box">
                                <p>
                                    Current File:
                                    <a href="{{ route('files.download', $file2->slug) }}" target="_blank">
                                        {{ $file2->original_name }}
                                    </a>
                                </p>
                            </div>
                        @endif
                        <div class="proposal-file-box-input">
                            <input type="file" name="file2" id="file2" accept=".pdf" {{ ($isEdit && $file2) ? '' : 'required' }}>
                        </div>
                    </div>

                    <div class="proposal-file-box">
                        <p class="proposal-p">Upload Purchase Request PDF File:</p>
                        @if($file3)
                            <div class="current-file-box">
                                <p>
                                    Current File:
                                    <a href="{{ route('files.download', $file3->slug) }}" target="_blank">
                                        {{ $file3->original_name }}
                                    </a>
                                </p>
                            </div>
                        @endif
                        <div class="proposal-file-box-input">
                            <input type="file" name="file3" id="file3" accept=".pdf" {{ ($isEdit && $file3) ? '' : 'required' }}>
                        </div>
                    </div>
                </div>

                @if($callForProposalStatus === 'open' && auth()->user()->is_user_verified)
                    <div class="proceed-check">
                        <input type="checkbox" id="proceed-checkbox" required>
                        <span class="span-proceed">I acknowledge the Data Privacy statement and agree to proceed.</span>
                    </div>
                @endif

                <button id="draft-btn" type="submit" name="action" value="draft" formnovalidate>SAVE AS DRAFT</button>

                @if($callForProposalStatus === 'open' && auth()->user()->is_user_verified)
                    <button id="submit-btn" type="submit" name="action" value="submit" disabled>SUBMIT</button>
                @endif
            </div>
        </form>

        <template id="proponent-template">
            <div class="proponent-group">
                <input type="text" name="research_proponents[]" placeholder="Proponent Name" required list="faculty-list" value="">
                <select name="researcher_category_ids[]" class="researcher-category" required>
                    <option value="" hidden>Select Researcher Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $associateCategory->id == $category->id ? 'selected' : '' }}>  
                            {{ $category->category }}
                        </option>
                    @endforeach
                </select>
                <select name="researcher_sex[]" class="researcher-sex" required>
                    <option value="" hidden>Select Sex</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <button type="button" class="remove-proponent">-</button>
                <button type="button" class="add-proponent">+</button>
            </div>
        </template>

        <div id="error-popup" class="popup-overlay">
            <div class="popup-box">
                <button id="error-popup-close" class="popup-close">&times;</button>
                <p id="error-popup-content"></p>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    window.PROJECT_LEADER_ID = @json($projectLeaderCategory->id ?? null);
    window.ASSOCIATE_RESEARCHER_ID = @json($associateCategoryId ?? null);
    window.FACULTY_USERS = @json($facultyUsers->map(function($user) {
        return [
            'name' => trim($user->first_name.' '.$user->middle_name.' '.$user->last_name),
            'sex' => $user->sex,
        ];
    }));
</script>
@endpush