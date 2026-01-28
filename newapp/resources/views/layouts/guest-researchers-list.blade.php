@extends('layouts.app')

@section('title', 'Verified Researchers')

@section('content')

<x-back-button :href="route('home')"/>

<div class="card border-danger d-flex justify-content-center align-items-center" style="min-height: 300px;">
    <div class="card-header bg-danger text-white">
        <h3 class="mb-0">Verified Researchers (Faculty)</h3>
    </div>

    {{-- SEARCH + FILTER --}}
    <form action="{{ url()->current() }}" method="GET" class="guest-search-bar-and-filter-form mb-3">
        <div id ="landingsearch" class="search-dropdown-logged">

            {{-- Search input with button --}}
            <div class="un1-search-bar">
                <select id="filter-campus" name="campus" class="form-select" onchange="this.form.submit()">
                    <option value="" selected>All Campuses</option>
                    @foreach($allCampuses as $campus)
                        <option value="{{ $campus }}" {{ request('campus') == $campus ? 'selected' : '' }}>
                            {{ $campus }}
                        </option>
                    @endforeach
                </select>

                <input type="search" id="search-bar-guest" name="search" 
                       placeholder="Search names here" 
                       value="{{ request('search') }}" >

                <button type="submit">
                    <i class="bi-search"></i>
                </button>

            </div>    
        </div>
    </form>

    <div>
        @if($researchers->isEmpty())
            <p class="text-center text-muted mt-3">No verified researchers found.</p>
        @else
            @foreach($researchers as $user)
                <a href="{{ route('researcher.account.view', ['researcherSlug' => $user->slug]) }}">
                    <div class="research-list">
                        <p><strong>Researcher Name:</strong> {{ $user->first_name }} {{ $user->middle_name }} {{ $user->last_name }} {{ $user->suffix }}</p>
                        <p><strong>Campus:</strong> {{ $user->campus?->campus_name ?? 'N/A' }}</p>
                        <p><strong>College/Department:</strong> {{ $user->college?->college_name ?? 'N/A' }}</p>
                    </div>
                </a>
            @endforeach

            {{-- Pagination Buttons --}}
            <div class="guest-pagination">
                {{-- {{ $researchers->links('pagination::bootstrap-4') }} --}}
                {{ $researchers->links() }}
            </div>
        @endif
    </div>

@endsection