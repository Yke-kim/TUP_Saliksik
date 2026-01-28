@extends('layouts.app')

@section('title', 'Panelist Ratings')

@section('content')

<x-back-button :href="route('panelist.with.ratings')"/>

<div class="card border-danger d-flex justify-content-center align-items-center my-4 p-4" style="min-height: 300px;">
    <div>
        <h3 class="text-2xl font-bold mb-4 text-center text-danger" style="font-family: 'Poppins', sans-serif;">
            {{ $panelist->first_name }} {{ $panelist->middle_name }} {{ $panelist->last_name }}
        </h3>
        <p class="text-center mb-1"><strong>Expertise Area:</strong> {{ $panelist->panelistThematicAreas->pluck('area')->join(' | ') }}</p>
        <p class="text-center mb-1"><strong>Username:</strong> {{ $panelist->username }}</p>
        <p class="text-center mb-1"><strong>Campus:</strong> {{ $panelist->campus->campus_name ?? 'N/A' }}</p>
        <p class="text-center mb-4"><strong>Number of Rated Proposals ({{ date('Y') }}):</strong> {{ $ratings->count() }}</p>
    </div>

    {{-- Search + Filter --}}
    <div class="search-dropdown-logged mb-3">
        <select id="filter-year">
            <option value="">All Years</option>
            @foreach(range(date('Y'), date('Y') - 5) as $year)
                <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>
        <input type="search" id="search-bar-ratings" placeholder="Search proposals by title or proponent" class="form-control">
    </div>

    {{-- Table --}}
    <div class="card-body text-center w-100">
        <table border="1" cellpadding="8" class="w-full border-collapse">
            <thead class="table-danger">
                <tr>
                    <th>Proposal Title</th>
                    <th>Submitted by</th>
                    <th>Average Rating</th>
                    <th>Date Rated</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="table-body" data-paginate="true" data-rows-per-page="5">
                @forelse($ratings as $rating)
                    {{-- Added data attributes for the filter script to read --}}
                    <tr data-year="{{ \Illuminate\Support\Str::before($rating->updated_at, '-') }}"> 
                        <td>{{ $rating->research->title ?? 'N/A' }}</td>
                        <td>{{ $rating->research->user->first_name ?? '' }} {{ $rating->research->user->middle_name ?? '' }} {{ $rating->research->user->last_name ?? '' }}</td>
                        <td>{{ $rating->average_rating ?? 'N/A' }}</td>
                        <td>{{ \Illuminate\Support\Str::before($rating->updated_at, ' ') }}</td>
                        <td>
                            <a href="{{ route('admin.print.panelist.rating', [$rating->research->slug, $rating->slug]) }}" 
                               target="_blank"
                               class="btn btn-warning text-white px-4 rounded-pill">
                                Print Rating
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted">No rated proposals found for this year.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('components.pagination', ['id' => 'pagination'])
</div>

@endsection