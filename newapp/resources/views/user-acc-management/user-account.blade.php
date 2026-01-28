@extends('layouts.app')

@section('title', 'Researcher Account')

@section('content')

@if($admin->user_role === 'admin')
    <x-back-button :href="route('urds.users.management')"/>
@elseif($admin->user_role === 'coordinator')
    <x-back-button :href="route('coordinator.users.management')"/>
@endif

@php
  // --- DATA PREPARATION ---
  $progressGroups = $researches->map(function ($item) {
      $id = $item->proposal_status_id;
      if (in_array($id, [11, 12, 13, 14])) return ['label' => 'Ongoing'];
      if ($id === 15) return ['label' => 'Completed'];
      return ['label' => $item->proposal_status->status_name ?? 'Unknown'];
  })->groupBy('label')->map(fn($group) => $group->count());

  $progressLabelsUser = $progressGroups->keys();
  $progressCountsUser = $progressGroups->values();
@endphp

    <div class="urds-split-row">
        {{-- PROFILE CARD --}}
        <div class="card urds-half-card" id="card-profile" style="position: relative;">
            <h3 class="card-title" style="text-align: left; margin-top: -5px;">Profile</h3>
            
            <div class="profile-section" id="urds-profile-section">
                <div class="profile-pic-wrapper" id="urds-users-view-account">
                    @if($user->profile_photo)
                        <img id="profile-preview" src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Picture" class="profile-pic">
                    @else
                        <i class="bi bi-person-circle profile-placeholder"></i>
                    @endif
                </div>
                
                <div class="profile-info" id="urds-profile-info">
                    <div class="full-name-and-campus-info-profile">
                        <p class="full-name-profile">
                            {{ $user->first_name }} {{ $user->last_name }} 
                            {!! $user->is_user_verified ? '<i class="bi bi-patch-check-fill text-success"></i>' : '<span class="pending-verification">Pending</span>' !!}
                        </p>
                        <p>{{ $user->campus->campus_name ?? " " }} · {{ $user->college->college_name ?? " " }}</p>
                    </div>

                    <div class="other-profile-info split-columns">
                        <div class="profile-col">
                            <div class="info-group">
                                <span class="info-label">Email:</span> <span class="info-value">{{ $user->email }}</span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Role:</span> <span class="info-value">{{ ucfirst($user->user_role) }}</span>
                            </div>
                        </div>

                        <div class="profile-col">
                            <div class="info-group">
                                <span class="info-label">Sex:</span> <span class="info-value">{{ $user->sex }}</span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Status:</span>
                                <span class="info-value {{ $user->active ? 'status-active' : 'status-inactive' }}">
                                    {{ $user->active ? 'Active' : 'Deactivated' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($admin->user_role === 'admin')
                        <div class="deactivate-account-button" id="urds-deactivate-account-button">
                            <button type="button" 
                                    onclick="openStatusModal('{{ $user->active ? 'deactivate' : 'activate' }}')"
                                    class="btn {{ $user->active ? 'btn-danger' : 'btn-success' }}"
                                    style="margin-top: 10px;">
                                @if($user->active)
                                    <i class="bi bi-person-x-fill"></i> Deactivate Account
                                @else
                                    <i class="bi bi-person-check-fill"></i> Activate Account
                                @endif
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- CHART CARD --}}
        @if($user->user_role === 'faculty')
            <div class="card urds-half-card">
                <h3 class="card-title">Research Progress</h3>
                @if ($researches->isEmpty())
                    <p class="text-muted">Nothing to summarize.</p>
                @else
                    <div class="chart-row">
                        <div class="chart-container-circle">
                            <canvas id="researchProgressReportUser"></canvas>
                        </div>
                        <div class="chart-count-box">
                            @foreach($progressLabelsUser as $idx => $label)
                                <p><strong>{{ $label }}:</strong> {{ $progressCountsUser[$idx] }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <br>

    @if($user->user_role === 'faculty')
        <div class="card">
            <h3 class="card-title">{{ $user->first_name }} Research Summary</h3>
            <div class="search-dropdown-logged mb-3">
                <input type="search" id="search-bar-logged" placeholder="Search proposals by title or keyword">
                <i class="bi-search"></i>

                <select id="filter-year" class="ml-2">
                    <option value="" selected>Filter by Year Started</option>
                    @php $years = $researches
                        ->pluck('date_started')
                        ->filter()
                        ->map(function ($dateString) {
                            return \Carbon\Carbon::parse($dateString)->format('Y');
                        })
                        ->unique()
                        ->sortDesc(); 
                    @endphp
                    @foreach($years as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
                <select id="filter-status" class="ml-2">
                    <option value="" selected>Filter by Research Status</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            @if ($researches->isEmpty())
                <p class="text-muted">Nothing to summarize.</p>
            @else
                <div class="card-body text-center table-responsive" id="research-summary-table">
                    <table class="table table-bordered w-full border-collapse text-center">
                        <thead>
                        <tr>
                            <th>Reference No</th>
                            <th>Research Title</th>
                            <th>Proponent(s)</th>
                            <th>Duration</th>
                            <th>Approved Budget</th>
                            <th>Research Status</th>
                            <th>Date Started</th>
                            <th>Date Completed</th>
                        </tr>
                        </thead>
                        <tbody id="table-body" data-rows-per-page="5">
                        @foreach($researches as $submission)
                            @php
                                $status = strtolower($submission->proposal_status->status_name ?? '');
                                $thematic = strtolower($submission->thematic_area?->area ?? '');
                                // Normalize specific strings for data attributes to ensure JS matches correctly
                            @endphp
                            <tr data-research-status="{{ $status }}" data-thematic="{{ $thematic }}"
                                data-year="{{ $submission->date_started ? \Carbon\Carbon::parse($submission->date_started)->format('Y') : '' }}">
                            <td> RP-{{ str_pad($submission->id, 5, '0', STR_PAD_LEFT) }}-{{ $submission->created_at->format('y') }} </td>
                            <td>{{ $submission->title }}</td>
                            <td>
                                @foreach($submission->proponents as $proponent)
                                {{ $proponent->name }}@if(!$loop->last), @endif
                                @endforeach
                            </td>
                            <td>{{ $submission->duration_months }} months</td>
                            <td>PHP {{ number_format($submission->budget, 2) }}</td>
                            <td>
                                @if(in_array($submission->proposal_status_id, [11, 12, 13, 14]))
                                Ongoing
                                @elseif($submission->proposal_status_id === 15)
                                Completed 
                                @else
                                {{ $submission->proposal_status->status_name }}
                                @endif
                            </td>
                            <td>{{ $submission->date_started }}</td>
                            <td>{{ $submission->date_completed ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="pagination" id="pagination"></div>
            @endif
        </div>
    @endif

    {{-- HIDDEN FORM --}}
    <form id="status-form" action="{{ route('user-management-status-update', $user->id) }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="section" value="status">
        <input type="hidden" name="remarks" id="hidden_remarks">
    </form>

    {{-- MODAL --}}
    <div style="display: none;" tabindex="-1" aria-hidden="true" style="z-index: 10000;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle" style="color: black;">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="color: black;">
                    <p id="modalMessage">Are you sure you want to change this account's status?</p>
                    <div class="form-group mt-3">
                        <label for="modal_remarks" class="form-label"><strong>Add Remarks (Required):</strong></label>
                        <br>
                        <textarea class="form-control" id="modal_remarks" rows="3" placeholder="Enter reason..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="statusConfirmBtn" class="btn btn-primary" onclick="submitStatusForm()">Confirm & Save</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    window.PROGRESS_LABELS_USER = @json($progressLabelsUser);
    window.PROGRESS_COUNTS_USER = @json($progressCountsUser);
</script>

<script>
    function openStatusModal(actionType) {
        const isDeactivate = actionType === 'deactivate';
        
        Swal.fire({
            title: isDeactivate ? 'Deactivate Account?' : 'Activate Account?',
            text: isDeactivate 
                ? "The user will lose access immediately." 
                : "The user will regain access.",
            icon: isDeactivate ? 'warning' : 'question',
            input: 'textarea', // Creates the remarks box automatically
            inputLabel: 'Remarks (Required)',
            inputPlaceholder: 'Enter reason here...',
            showCancelButton: true,
            confirmButtonColor: isDeactivate ? '#d33' : '#198754', // Red or Green
            confirmButtonText: isDeactivate ? 'Yes, Deactivate' : 'Yes, Activate',
            inputValidator: (value) => {
                if (!value) {
                    return 'You need to write remarks!';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Fill the hidden form and submit
                document.getElementById('hidden_remarks').value = result.value;
                document.getElementById('status-form').submit();
            }
        });
    }

    function submitStatusForm() {
        const remarks = document.getElementById('modal_remarks').value;

        if(remarks.trim() === "") {
            alert("Please enter remarks before proceeding.");
            return;
        }

        document.getElementById('hidden_remarks').value = remarks;
        document.getElementById('status-form').submit();
    }
</script>
@endpush