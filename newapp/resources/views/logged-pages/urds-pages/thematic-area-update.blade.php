@extends('layouts.app')
@section('title', 'TUP-Saliksik')
@section('content')

<x-flash-message key="success" :show-errors="true" />
<x-back-button :href="route('call.for.proposals')"/>
{{-- Thematic Area--}}
<div class="container" style="min-height: 300px;" id="thematic-area-container">
    <div>
        <h1 class="pending-text">Thematic Areas</h1>
        <p style="text-align:center;"><strong>Note:</strong> All active Thematic Area will be present in the current Call for Proposal</p>
    </div>
    <form method="POST" action="{{ route('system-management.update') }}" class="mp-form">
        @csrf
        <input type="hidden" name="section" value="thematic_area">
        <div class="form-group">
            <label class="mp-label">Add New Themathic Area</label>
            <input type="text" id="area" name="area" class="mp-input" value="{{ old('area') }}" required>
        </div>
        <div class="mp-actions">
            <button type="submit" class="mp-action-btn">Add Thematic Area</button>
        </div>
    </form>
    <div class="card-body text-center" id="thematic-area-table">
        <table border="1" cellpadding="8" class="w-full border-collapse">
            <thead>
                <tr>
                    <th>Area</th>
                    <th>Status</th>
                    <th>Action</th></tr>
            </thead>
            <tbody id="thematic-table-body" data-paginate="true" data-rows-per-page="10">
                @foreach ($thematicAreas as $area)
                        <td>{{ $area->area }}</td>
                        <td style="color: {{ $area->active ? 'green' : 'red' }};" >
                            {{ $area->active ? 'Active' : 'Deactivated' }}
                        <td>
                            <button type="button" 
                                    class="btn {{ $area->active ? 'btn-deactivate' : 'btn-activate' }}" 
                                    onclick="document.getElementById('status-form-{{ $area->id }}').submit();">
                                {{ $area->active ? 'Deactivate' : 'Activate' }}
                            </button>
                            <form id="status-form-{{ $area->id }}" 
                                action="{{ route('system-management-toggle-update', $area->id) }}" 
                                method="POST" 
                                style="display:none;">
                                @csrf
                                <input type="hidden" name="section" value="thematic_area">
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="pagination" id="pagination"></div>
</div>

@endsection
