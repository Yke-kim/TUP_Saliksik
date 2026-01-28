@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

<x-flash-message key="success" :show-errors="true" />
<x-back-button :href="route('urds-dashboard')"/>

<div class="card border-danger d-flex justify-content-center align-items-center" style="min-height: 300px;">
    <div>
        <h1 class="pending-text">Research Panelist for {{ $admin->campus->campus_name }}</h1>
        <p id="panelist-reminder"><strong>Reminder:</strong> Deactivate Panelist Account that will not be used for the Current Research Colloquium. All Active Panelist Account will be included in the print list.</p>
        <div class="w-100 text-center mt-3">
            <button type="button" onclick="confirmPrintPanelistList()" class="btn btn-success rounded-pill px-4">
                <i class="bi bi-printer"></i> PRINT LIST
            </button>
        </div>
        <form id="print-panelist-form" action="{{ route('panelists.print') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="password" id="print-password-input">
    </form>
    </div>
    
    <div class="search-dropdown-logged mb-3 d-flex flex-wrap justify-content-between align-items-center w-100 px-3 gap-2">
        <button type="button" class="btn btn-danger" id="panelist-create-button">
            <a href="{{ route('add.panelist') }}" class="text-white" style="color: white">Create New Research Panelist</a>
        </button>

        <input type="search" id="search-bar-panelist" class="form-control w-100" placeholder="Search by name or username">

        <select id="filter-year" class="form-select">
            <option value="" selected>Filter by Year</option>
            @php $years = $panelists->pluck('updated_at')->map->format('Y')->unique()->sortDesc(); @endphp
            @foreach($years as $year)
                <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>

        <select id="filter-status" class="form-select w-auto">
            <option value="" selected>Filter by Status</option>
            <option value="active">Active</option>
            <option value="deactivated">Deactivated</option>
        </select>
    </div>

    <div class="card-body text-center table-responsive" id="panelist-accounts-table">
        <table border="1" cellpadding="8" class="w-full border-collapse">
            <thead>
                <tr>
                    <th style="width: 10%;">Name</th>
                    <th style="width: 20%;">Area of Expertise</th>
                    <th>Username</th>
                    <th>For Year</th>
                    <th>Status</th>
                    <th style="width: 20%;">Action</th>
                </tr>
            </thead>
            {{-- Data attributes used by panelist-filter-pagination.js --}}
            <tbody id="table-body" data-paginate="true" data-rows-per-page="5">
            @foreach($panelists as $panel)
                <tr data-status="{{ $panel->active ? 'active' : 'deactivated' }}" 
                    data-year="{{ $panel->updated_at->format('Y') }}">
                    <td>{{ $panel->first_name }} {{ $panel->middle_name }} {{ $panel->last_name }}</td>
                    <td>{{ $panel->panelistThematicAreas->pluck('area')->join(' | ') }}</td>
                    <td>{{ $panel->username }}</td>
                    <td>{{ $panel->updated_at->format('Y') }}</td>
                    <td style="color: {{ $panel->active ? 'green' : 'red' }};" >
                        {{ $panel->active ? 'Active' : 'Deactivated' }}
                    </td>
                    <td>
                        <button type="button" 
                                class="btn {{ $panel->active ? 'btn-deactivate' : 'btn-activate' }} px-4 rounded-pill" 
                                onclick="document.getElementById('status-form-{{ $panel->id }}').submit();">
                            {{ $panel->active ? 'Deactivate' : 'Activate' }}
                        </button>

                        <form id="status-form-{{ $panel->id }}" 
                            action="{{ route('panelist.toggleStatus', $panel->id) }}" 
                            method="POST" 
                            style="display:none;">
                            @csrf
                            <input type="hidden" name="section" value="panelist">
                        </form>
                         <a href="{{ route('edit.panelist', $panel->slug)}}" class="btn btn-warning text-white px-4 rounded-pill" id="edit-button">Edit</a>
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

    @include('components.pagination', ['id' => 'pagination', 'rowsPerPage' => 5])
</div>
@endsection

@push('scripts')
<script>
        function confirmPrintPanelistList() {
            Swal.fire({
                title: 'Security Check',
                text: "This file contains sensitive credentials. Please enter your password to proceed.",
                input: 'password',
                inputAttributes: {
                    autocapitalize: 'off',
                    placeholder: 'Enter Admin Password'
                },
                showCancelButton: true,
                confirmButtonText: 'Verify & Print',
                confirmButtonColor: '#198754',
                showLoaderOnConfirm: true,
                preConfirm: (password) => {
                    if (!password) {
                        Swal.showValidationMessage('Password is required');
                    }
                    return password;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const passwordInput = document.getElementById('print-password-input');
                    const form = document.getElementById('print-panelist-form');
                    
                    if (passwordInput && form) {
                        passwordInput.value = result.value;
                        form.submit();
                    } else {
                        console.error('Form or input not found!');
                    }
                }
            });
        }
    </script>
@endpush