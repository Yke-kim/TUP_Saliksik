@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

<x-flash-message key="success" :show-errors="true" />
<x-flash-message key="error" :show-errors="false" />


<div class="wrapper" id="wrapper-add-panelist">
    <h2 style="margin: 30px 10px;">
        {{ isset($panelist) ? 'Edit Research Panelist Account' : '' }}
    </h2>

    <p id="error-message"></p>

    <form 
        id="form-add-panelist" 
        action="{{ isset($panelist) ? route('update.panelist', $panelist->slug) : route('store.panelist') }}" 
        method="POST">
        @csrf
        @if(isset($panelist))
            @method('PUT')
        @endif

        <!-- NAME INPUTS -->
        <div>
            <label for="firstname-input"><i class="bi bi-person-fill"></i></label>
            <input 
                type="text" 
                name="first_name" 
                id="firstname-input" 
                value="{{ old('first_name', $panelist->first_name ?? '') }}" 
                placeholder="First Name"
                required
            >
            <input 
                type="text" 
                name="middle_name" 
                id="middlename-input" 
                value="{{ old('middle_name', $panelist->middle_name ?? '') }}" 
                placeholder="Middle Name (optional)"
            >
            <input 
                type="text" 
                name="last_name" 
                id="lastname-input" 
                value="{{ old('last_name', $panelist->last_name ?? '') }}" 
                placeholder="Last Name"
                required
            >
        </div>

        <!-- CAMPUS -->
        <div>
            <label for="campus_id"><i class="bi bi-building"></i></label>
            <input 
                type="hidden" 
                name="campus_id" 
                id="campus_id" 
                value="{{ $campus->id }}"
            >
            <input 
                type="text" 
                value="{{ $campus->campus_name }}" 
                readonly
            >
            <br><br>
        </div>


        <!-- AREA OF EXPERTISE -->
        <div class="expertise-title">
            <strong>Select Expertise Area</strong>
        </div>
        <div class="expertise-wrapper">
            <div class="expertise-list">
                @foreach($panelistThematicAreas as $panelistThematicArea)
                    <div class="checkbox-item">
                        <input 
                            type="checkbox" 
                            class="custom-checkbox"
                            name="panelist_thematic_area_ids[]" 
                            value="{{ $panelistThematicArea->id }}"
                            @if(isset($panelist) && $panelist->panelistThematicAreas->pluck('id')->contains($panelistThematicArea->id)) checked @endif
                        >
                        <span>{!! implode('<br>', array_map(fn($chunk) => implode(' ', $chunk), array_chunk(explode(' ', $panelistThematicArea->area), 10))) !!}</span>
                    </div>
                @endforeach
            </div>
        </div>



        <!-- USERNAME -->
        <div style="display: flex; align-items: center;">
            <label for="username"><i class="bi bi-envelope-fill"></i></label>
            <input 
                type="text" 
                name="username" 
                id="username" 
                value="{{ old('username', $panelist->username ?? '') }}" 
                placeholder="Generated Username" 
                readonly
            >
            @if(isset($panelist))
                <button type="button" id="refresh-credentials" class="btn btn-secondary btn-sm" style="margin-left: 10px;">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
            @endif
        </div>

        <!-- PASSWORD -->
        <div>
            <label for="password"><i class="bi bi-lock-fill"></i></label>
            <input 
                type="text" 
                name="password" 
                id="password" 
                placeholder="Generated Password" 
                readonly
                value="{{ old('password', isset($panelist) ? Crypt::decryptString($panelist->encrypted_password) : '') }}"
            >
        </div>

        <!-- BUTTONS -->
        <div class="add-panelist-buttons">
            <button 
                type="button" 
                class="cancel-button" 
                id="cancel-add-panelist"
                onclick="window.location.href='{{ route('list.panelist') }}'">
                Cancel
            </button>
            <button id="register-button" class="update-create-button" type="submit">
                {{ isset($panelist) ? 'UPDATE' : 'CREATE' }}
            </button>
        </div> 
    </form>
</div>

@endsection