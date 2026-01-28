@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

<x-flash-message key="success" :show-errors="true" />
<x-back-button :href="route('urds-dashboard')"/>

<div id="panelist_section" class="card border-danger d-flex justify-content-center align-items-center" style="min-height: 300px;">
    <div>
        <h1 class="pending-text">{{ $admin->campus->campus_name }} - Research Panelist Proposal Ratings</h1>
    </div>
    
    <div class="search-dropdown-logged mb-3 d-flex flex-wrap justify-content-between align-items-center w-100 px-3 gap-2">
        <button class="btn btn-outline-danger form-btn" id="editFormBtn">
            Edit Form Details
        </button>

        <input type="search" id="search-bar-panelist" class="form-control" placeholder="Search by name or expertise area">
    </div>

    <div class="card-body text-center table-responsive" id="research-panelist-proposal-ratings">
        <table border="1" cellpadding="8" class="w-full border-collapse" >
            <thead>
                <tr>
                    <th style="width: 10%;">Name</th>
                    <th style="width: 50% !important;">Expertise Area</th>
                    <th style="width: 5%;">Rated Proposals ({{ date('Y') }})</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="table-body" data-paginate="true" data-rows-per-page="5">
                @foreach($panelists as $panel)
                    @php
                        $expertiseString = $panel->panelistThematicAreas->pluck('area')->join('|'); 
                        $displayExpertise = $panel->panelistThematicAreas->pluck('area')->join(' | ');
                    @endphp
                    
                    <tr data-expertise="{{ strtolower($expertiseString) }}">
                        <td style="width: 10%;">{{ $panel->first_name }} {{ $panel->middle_name }} {{ $panel->last_name }}</td>
                        <td>{{ $displayExpertise }}</td>
                        <td style="width: 10%;">{{ $numberOfThisYearsRatedProposals[$panel->id] ?? 0 }}</td>
                        <td>
                            <a href="{{ route('display.panelist.ratings.for.printing', $panel->slug) }}" 
                               class="btn" id="view-rated-proposals">
                                View Rated <br>Proposals
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div id="success-popup" class="popup-overlay" data-success="{{ session('success-panelist1') ?? '' }}">
        <div class="popup-box">
            <button id="success-popup-close" class="popup-close">&times;</button>
            <p id="success-popup-content"></p>
        </div>
    </div>

    @include('components.pagination', ['id' => 'pagination'])
</div>

{{-- RESEARCH FORM SECTION (Hidden) --}}
<div id="research_form" class="form-section" style="display: none;">
    <div class="edit-details-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="edit-detail-title">Research Colloquium Form</h4>
        </div>

        <form method="POST" action="{{ route('system-management.update') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="section" value="research_form-edit">

            <div class="edit-details-form"><p>Location:</p><input type="text" name="location" class="form-control" value="{{ old('location', $systemData['location']->content ?? '') }}"></div>
            <div class="edit-details-form"><p>Telephone:</p><input type="text" name="tel_no" class="form-control" value="{{ old('tel_no', $systemData['tel_no']->content ?? '') }}"></div>
            <div class="edit-details-form"><p>Fax:</p><input type="text" name="fax_no" class="form-control" value="{{ old('fax_no', $systemData['fax_no']->content ?? '') }}"></div>
            <div class="edit-details-form"><p>Email:</p><input type="email" name="email" class="form-control" value="{{ old('email', $systemData['email']->content ?? '') }}"></div>
            <div class="edit-details-form"><p>Website:</p><input type="text" name="website" class="form-control" value="{{ old('website', $systemData['website']->content ?? '') }}"></div>
            <div class="edit-details-form"><p>Index No:</p><input type="text" name="index_no" class="form-control" value="{{ old('index_no', $systemData['index_no']->content ?? '') }}"></div>
            <div class="edit-details-form"><p>Issue No:</p><input type="text" name="issue_no" class="form-control" value="{{ old('issue_no', $systemData['issue_no']->content ?? '') }}"></div>
            <div class="edit-details-form"><p>Direction:</p><textarea name="direction" rows="5" class="form-control">{{ old('direction', $systemData['direction']->content ?? '') }}</textarea></div>
            <div class="edit-details-form"><p>Chairman of Judges:</p><input type="text" name="chairman_of_judges" class="form-control" value="{{ old('chairman_of_judges', $systemData['chairman_of_judges']->content ?? '') }}"></div>
            <div class="edit-details-form"><p>URDS Director:</p><input type="text" name="urds_director" class="form-control" value="{{ old('urds_director', $systemData['urds_director']->content ?? '') }}"></div>

            <div class="mt-4">
                <button type="submit" class="btn btn-warning px-4 rounded-pill">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@endsection