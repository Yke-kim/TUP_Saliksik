@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="rp-page-container">

  <x-flash-message key="success" :show-errors="true" />

  @php
    // --- DATA PREPARATION ---

    // variable for pagination options
    $paginationOptions = [10, 20, 30, 40, 50, 60, 70, 80, 90, 100];
    $defaultRows = 10;
    $activeSection = request('section', 'research_summary');

    $groupedProposals = $researchSubmissions->map(function ($item) {
        $id = $item->proposal_status_id;
        if (in_array($id, [9, 10])) return ['label' => 'Reconsidered'];
        if (in_array($id, [11, 12, 13, 14, 15])) return ['label' => 'Approved'];
        return ['label' => $item->proposal_status->status_name ?? 'Unknown'];
    })->groupBy('label')->map(fn($group) => $group->count());

    $proposalLabels = $groupedProposals->keys();
    $proposalCounts = $groupedProposals->values();

    $progressGroups = $researchProgress->map(function ($item) {
        $id = $item->proposal_status_id;
        if (in_array($id, [11, 12, 13, 14])) return ['label' => 'Ongoing'];
        if ($id === 15) return ['label' => 'Completed'];
        return ['label' => $item->proposal_status->status_name ?? 'Unknown'];
    })->groupBy('label')->map(fn($group) => $group->count());

    $progressLabels = $progressGroups->keys();
    $progressCounts = $progressGroups->values();

    $thematicGroups = $researchThematicAreas->groupBy('thematic_area.area')->map(fn($group) => $group->count());
    $thematicLabels = $thematicGroups->keys();
    $thematicCounts = $thematicGroups->values();

    $sexCounts = $researchers->groupBy('sex')->map->count();
    $orderedSexes = ['Female', 'Male'];
    $researcherSexLabels = collect($orderedSexes)
        ->filter(fn($s) => $sexCounts->has($s))
        ->merge($sexCounts->keys()->diff($orderedSexes));
    $researcherSexCounts = $researcherSexLabels->map(fn($label) => $sexCounts[$label] ?? 0);

    $collegeGroups = $researchSubmissions->groupBy('user.college.college_name');
    
    $summaryLabels = [];
    $summaryProposed = [];
    $summaryOngoing = [];
    $summaryCompleted = [];
    $summaryReconsidered = [];

    foreach($collegeGroups as $college => $group) {
        $summaryLabels[] = $college; 
        $summaryProposed[] = $group->count();
        $summaryOngoing[] = $group->whereIn('proposal_status_id', [11, 12, 13, 14])->count();
        $summaryCompleted[] = $group->where('proposal_status_id', 15)->count();
        $summaryReconsidered[] = $group->whereIn('proposal_status_id', [9, 10])->count();
    }
  @endphp

  <main class="rp-main">
    <section class="rp-card rp-selector" aria-labelledby="selector-title">
      <h2 id="selector-title" class="rp-section-title">Select Report Section</h2>

      <div id="formButtons" class="rp-button-grid" role="tablist" aria-label="Management sections">
        <button class="rp-btn rp-btn-ghost form-btn" data-section="research_summary" role="tab" aria-selected="true">Research Summary</button>
        <button class="rp-btn rp-btn-ghost form-btn" data-section="research_submission" role="tab">Research Proposal Submission</button>
        <button class="rp-btn rp-btn-ghost form-btn" data-section="research_progress" role="tab">Research Progress</button>
        <button class="rp-btn rp-btn-ghost form-btn" data-section="research_thematic_area" role="tab">Research Thematic Areas</button>
        <button class="rp-btn rp-btn-ghost form-btn" data-section="researchers" role="tab">Researchers</button>
      </div>

      <form action="{{ url()->current() }}" method="GET" class="mb-4 flex flex-wrap items-end gap-3">
        <div class="generate-reports">
          <div class="select-year">
            <p>Select Year:</p>
            <select id="year" name="year" class="proposal-input">
                @php
                    $currentYear = \Carbon\Carbon::now()->format('Y');
                    $selectedYear = request('year', $currentYear);
                @endphp

                @for ($i = $currentYear + 1; $i >= 2023; $i--)
                    <option value="{{ $i }}" {{ $i == $selectedYear ? 'selected' : '' }}>
                        {{ $i }}
                    </option>
                @endfor
            </select>
          </div>
          <div>
            <button type="submit" id="generate-report-button" class="btn-proceed">Generate Report</button>
          </div>
        </div>
      </form>
    </section>

    <section class="rp-forms">

      {{-- Research Summary --}}
      <div id="research_summary" class="rp-card rp-form-section" style="display: {{ $activeSection == 'research_summary' ? 'block' : 'none' }};">
        <h2 class="rp-section-title">Research Summary Report</h2>
        <div class="chart-box">
          @foreach($collegeGroups as $college => $group)
            @php
              $totalProposed   = $group->count();
              $totalCompleted  = $group->where('proposal_status_id', 15)->count();
              $totalOngoing    = $group->whereIn('proposal_status_id', [11,12,13,14])->count();
              $totalReconsider = $group->whereIn('proposal_status_id', [9, 10])->count();
            @endphp
            <p><strong>{{ $college }}</strong></p>
            <p>Proposed: {{ $totalProposed }}</p>
            <p>Ongoing: {{ $totalOngoing }}</p>
            <p>Completed: {{ $totalCompleted }}</p>
            <p>Reconsidered: {{ $totalReconsider }}</p>
            <hr>
          @endforeach
        </div>

        <div class="chart-row">
          <div class="chart-container">
            <canvas id="researchSummaryCampusChart"></canvas>
          </div>
        </div>
        <div class="rows-and-csv">
          <div class="table-controls mb-3 d-flex justify-content-end">
              <label for="rows-summary-select" class="me-2 text-sm align-self-center">Display Rows:</label>
              <select id="rows-summary-select" class="rows-per-page-select form-select form-select-sm" 
                      data-target-id="report-table-summary"
                      style="width: 80px;">
                  @foreach($paginationOptions as $option)
                      <option value="{{ $option }}" {{ $option == $defaultRows ? 'selected' : '' }}>
                          {{ $option }}
                      </option>
                  @endforeach
              </select>
          </div>
          <div class="csv-button">
            <a href="{{ route($route, ['section' => 'research_summary', 'year' => request('year')]) }}" class="btn btn-warning" id="csv-button">Export CSV</a>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered w-full border-collapse text-center">
            <thead class="bg-red-700 text-white">
              <tr>
                <th rowspan="2">College/Department</th>
                <th colspan="2">Proposed</th>
                <th rowspan="2">No. of Completed</th>
                <th rowspan="2">No. of Ongoing</th>
                <th rowspan="2">No. of Reconsidered</th>
                <th rowspan="2">Approved Budget</th>
              </tr>
              
              <tr>
                <th>Total</th>
                <th>%</th>
              </tr>
            </thead>
            <tbody id="report-table-summary" data-paginate="true" data-rows-per-page="10">
              @php $totalProposedAll = $researchSubmissions->count(); $grandTotal = 0; @endphp
              @foreach($collegeGroups as $college => $group)
                @php
                  $total = $group->count();
                  $percent = $totalProposedAll ? round(($total / $totalProposedAll) * 100) . '%' : '0%';
                  $completed = $group->where('proposal_status_id', 15)->count();
                  $ongoing = $group->whereIn('proposal_status_id', [11, 12, 13, 14])->count();
                  $reconsidered = $group->whereIn('proposal_status_id', [9, 10])->count();
                  $approvedBudget = $group->whereIn('proposal_status_id', [11, 12, 13, 14, 15])->sum('budget');
                  $grandTotal += $approvedBudget;
                @endphp
                <tr>
                  <td>{{ $college }}</td>
                  <td>{{ $total }}</td>
                  <td>{{ $percent }}</td>
                  <td>{{ $completed }}</td>
                  <td>{{ $ongoing }}</td>
                  <td>{{ $reconsidered }}</td>
                  <td>PHP {{ number_format($approvedBudget, 2) }}</td>
                </tr>
              @endforeach
              <tr class="font-bold border-t-2">
                <td><strong>TOTAL</strong></td>
                <td><strong>{{ $totalProposedAll }}</strong></td>
                <td><strong>100%</strong></td>
                <td>{{ $researchSubmissions->where('proposal_status_id', 15)->count() }}</td>
                <td>{{ $researchSubmissions->whereIn('proposal_status_id', [11,12,13,14])->count() }}</td>
                <td>{{ $researchSubmissions->whereIn('proposal_status_id', [9,10])->count() }}</td>
                <td>PHP {{ number_format($grandTotal, 2) }}</td>
              </tr>
            </tbody>
          </table>
          @include('components.pagination', ['id' => 'pagination-summary', 'rowsPerPage' => $defaultRows])
        </div>
      </div>

      {{-- Research Proposal Submission --}}
      <div id="research_submission" class="rp-card rp-form-section" style="display: {{ $activeSection == 'research_submission' ? 'block' : 'none' }};">
        <h2 class="rp-section-title">Research Proposal Submission Report</h2>
        <div class="chart-row">
          <div class="chart-container-circle"><canvas id="proposalSubmissionReport"></canvas></div>
          <div class="chart-count-box">
            @foreach($proposalLabels as $index => $label)
              <p><strong>{{ $label }}:</strong> {{ $proposalCounts[$index] }}</p>
            @endforeach
          </div>
        </div>
        <div class="rows-and-csv">
          <div class="table-controls mb-3 d-flex justify-content-end">
              <label for="rows-submission-select" class="me-2 text-sm align-self-center">Display Rows:</label>
              <select id="rows-submission-select" class="rows-per-page-select form-select form-select-sm" 
                      data-target-id="report-table-submission"
                      style="width: 80px;">
                  @foreach($paginationOptions as $option)
                      <option value="{{ $option }}" {{ $option == $defaultRows ? 'selected' : '' }}>
                          {{ $option }}
                      </option>
                  @endforeach
              </select>
          </div>
          <div class="table-controls mb-3 d-flex justify-content-end">
            <label for="filter-proposal-status" class="me-2 text-sm align-self-center">Proposal Status:</label>
            <select id="filter-proposal-status" name="proposal_status" class="form-select">
              <option value="" {{ !request('proposal_status') ? 'selected' : '' }}>Proposal Status</option>
              <option value="approved" {{ request('proposal_status') == 'approved' ? 'selected' : '' }}>Approved</option>
              <option value="reconsidered" {{ request('proposal_status') == 'reconsidered' ? 'selected' : '' }}>Reconsidered</option>
            </select>
          </div>
          <div class="csv-button">
            <a href="{{ route($route, ['section' => 'research_submission', 'year' => request('year'), 'proposal_status' => request('proposal_status')]) }}" class="btn btn-warning text-white px-4 rounded-pill" id="csv-button">Export CSV</a>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered w-full border-collapse">
            <thead>
              <tr>
                <th>#</th>
                <th>Research Title</th>
                <th>College/Campus</th>
                <th>Thematic Area</th>
                <th>Proponent(s)</th>
                <th>Proposal Status</th>
                <th>Date Submitted</th>
              </tr>
            </thead>
            <tbody id="report-table-submission" data-paginate="true" data-rows-per-page="10">
              @foreach($researchSubmissions as $submission)
                <tr>
                  <td>{{ $loop->iteration }}.</td>
                  <td>{{ $submission->title }}</td>
                  <td>{{ $submission->user?->college?->college_name ?? 'N/A' }}/{{ $submission->user?->campus?->campus_name ?? 'N/A'}}</td>
                  <td>{{ $submission->thematic_area->area ?? 'N/A' }}</td>
                  <td>@foreach($submission->proponents as $proponent){{ $proponent->name }}@if(!$loop->last), @endif @endforeach</td>
                  <td>
                    @if(in_array($submission->proposal_status_id, [9, 10]))
                      Reconsidered
                    @elseif(in_array($submission->proposal_status_id, [11, 12, 13, 14, 15]))
                      Approved
                    @else
                      {{ $submission->proposal_status->status_name }}
                    @endif
                  </td>
                  <td>{{ $submission->date_submitted }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
          @include('components.pagination', ['id' => 'pagination-submission', 'rowsPerPage' => $defaultRows])
        </div>
      </div>

      {{-- Research Progress --}}
      <div id="research_progress" class="rp-card rp-form-section" style="display: {{ $activeSection == 'research_progress' ? 'block' : 'none' }};">
        <h2 class="rp-section-title">Research Progress Report</h2>
        <div class="chart-row">
          <div class="chart-container-circle"><canvas id="researchProgressReport"></canvas></div>
          <div class="chart-count-box">
            @foreach($progressLabels as $idx => $label)
              <p><strong>{{ $label }}:</strong> {{ $progressCounts[$idx] }}</p>
            @endforeach
          </div>
        </div>
        <div class="rows-and-csv">
          <div class="table-controls mb-3 d-flex justify-content-end">
              <label for="rows-progress-select" class="me-2 text-sm align-self-center">Display Rows:</label>
              <select id="rows-progress-select" class="rows-per-page-select form-select form-select-sm" 
                      data-target-id="report-table-progress"
                      style="width: 80px;">
                  @foreach($paginationOptions as $option)
                      <option value="{{ $option }}" {{ $option == $defaultRows ? 'selected' : '' }}>
                          {{ $option }}
                      </option>
                  @endforeach
              </select>
          </div>
          <div class="table-controls mb-3 d-flex justify-content-end">
            <label for="filter-research-status" class="me-2 text-sm align-self-center">Research Status:</label>
            <select id="filter-research-status" name="research_status" class="form-select">
              <option value="" {{ !request('research_status') ? 'selected' : '' }}>Research Status</option>
              <option value="ongoing" {{ request('research_status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
              <option value="completed" {{ request('research_status') == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
          </div>
          <div class="csv-button">
            <a href="{{ route($route, ['section' => 'research_progress', 'year' => request('year'), 'research_status' => request('research_status')]) }}" class="btn btn-warning text-white px-4 rounded-pill" id="csv-button">Export CSV</a>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>College/Campus</th>
                <th>Thematic Area</th>
                <th>Year</th>
                <th>Proponents</th>
                <th>Research Title</th>
                <th>Duration</th>
                <th>Approved Budget</th>
                <th>Research Status</th>
                <th>Date Started</th>
                <th>Date Completed</th>
              </tr>
            </thead>
            <tbody id="report-table-progress" data-paginate="true" data-rows-per-page="10">
              @foreach($researchProgress as $submission)
                <tr>
                  <td>{{ $loop->iteration }}.</td>
                  <td>{{ $submission->user?->college?->college_name ?? 'N/A' }}/{{ $submission->user?->campus?->campus_name ?? 'N/A'}}</td>
                  <td>{{ $submission->thematic_area->area ?? 'N/A' }}</td>
                  <td>{{ \Carbon\Carbon::parse($submission->date_started)->format('Y') }}</td>
                  <td>@foreach($submission->proponents as $proponent){{ $proponent->name }}@if(!$loop->last), @endif @endforeach</td>
                  <td>{{ $submission->title }}</td>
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
         @include('components.pagination', ['id' => 'pagination-progress', 'rowsPerPage' => $defaultRows])
        </div>
      </div>

      {{-- Research Thematic Areas --}}
      <div id="research_thematic_area" class="rp-card rp-form-section" style="display: {{ $activeSection == 'research_thematic_area' ? 'block' : 'none' }};">
        <h2 class="rp-section-title">Research Thematic Areas Report</h2>
        <div class="chart-box">
          @foreach($thematicLabels as $idx => $label)
            <p><strong>{{ $label }}:</strong> {{ $thematicCounts[$idx] }}</p>
          @endforeach
        </div>
        <div style="overflow-x:auto; width:100%;"><canvas id="researchThematicAreasReport" style="min-width: 800px; height:300px;"></canvas></div>
        <div class="rows-and-csv">
          <div class="table-controls mb-3 d-flex justify-content-end">
            <label for="rows-submission-select" class="me-2 text-sm align-self-center">Thematic Area:</label>
            <select id="filter-area" name="area" class="form-select">
              <option value="" selected>All Thematic Areas</option>
              @foreach($allThematicAreas as $area)
                <option value="{{ $area }}" {{ request('area') == $area ? 'selected' : '' }}>
                  {{ $area }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="csv-button-area">
            <a href="{{ route($route, ['section' => 'research_thematic_area', 'year' => request('year'), 'area' => request('area')]) }}" class="btn btn-warning text-white px-4 rounded-pill" id="csv-button">Export CSV</a>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th style="width: 20%;">Thematic Area</th>
                <th>#</th>
                <th>Research Title</th>
                <th>Proponent(s)</th>
                <th>Approved Budget</th>
                <th>Duration</th>
                <th>Research Status</th>
              </tr>
            </thead>
            <tbody id="report-table-thematic">
                @foreach($researchThematicAreas as $index => $research)
                  <tr>
                    <td>{{ $research->thematic_area->area ?? 'N/A' }}</td>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $research->title }}</td>
                    <td>{{ $research->proponents->pluck('name')->implode(', ') }}</td>
                    <td>PHP {{ number_format($research->budget ?? 0, 2) }}</td>
                    <td>{{ $research->duration_months ? $research->duration_months . ' Months' : 'N/A' }}</td>
                    <td>
                      @php
                        if (in_array($research->proposal_status_id, [11, 12, 13, 14])) {
                          $status = 'Ongoing';
                        } elseif ($research->proposal_status_id === 15) {
                          $status = 'Completed';
                        } else {
                          $status = $research->proposal_status->status_name ?? 'N/A';
                        }
                      @endphp
                      {{ $status }}
                    </td>
                  </tr>
                @endforeach
            </tbody>
          </table>
        </div>
      </div>

      {{-- Researchers --}}
      <div id="researchers" class="rp-card rp-form-section" style="display: {{ $activeSection == 'researchers' ? 'block' : 'none' }};">
        <h2 class="rp-section-title">Researchers Report</h2>
        <div class="chart-row">
          <div class="chart-container-circle"><canvas id="researchersReport"></canvas></div>
          <div class="chart-count-box">
            @foreach($researcherSexLabels as $idx => $label)
              <p><strong>{{ $label }}:</strong> {{ $researcherSexCounts[$idx] }}</p>
            @endforeach
          </div>
        </div>
        <div class="rows-and-csv">
          <div class="table-controls mb-3 d-flex justify-content-end">
              <label for="rows-researchers-select" class="me-2 text-sm align-self-center">Display Rows:</label>
              <select id="rows-researchers-select" class="rows-per-page-select form-select form-select-sm" 
                      data-target-id="report-table-researchers"
                      style="width: 80px;">
                  @foreach($paginationOptions as $option)
                      <option value="{{ $option }}" {{ $option == $defaultRows ? 'selected' : '' }}>
                          {{ $option }}
                      </option>
                  @endforeach
              </select>
          </div>
          <div class="table-controls mb-3 d-flex justify-content-end">
            <label for="filter-sex" class="me-2 text-sm align-self-center">Sex:</label>
            <select id="filter-sex" name="sex" class="form-select">
              <option value="" {{ !request('sex') ? 'selected' : '' }}>Select Sex</option>
              <option value="female" {{ request('sex') == 'female' ? 'selected' : '' }}>Female</option>
              <option value="male" {{ request('sex') == 'male' ? 'selected' : '' }}>Male</option>
            </select>
          </div>
          <div class="csv-button">
            <a href="{{ route($route, ['section' => 'researchers', 'year' => request('year'), 'sex' => request('sex')]) }}" class="btn btn-warning text-white px-4 rounded-pill" id="csv-button">Export CSV</a>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>Proponent Name</th>
                <th>Sex</th>
              </tr>
            </thead>
            <tbody id="report-table-researchers" data-paginate="true" data-rows-per-page="10">
              @foreach($researchers as $researcher)
                <tr>
                  <td>{{ $loop->iteration }}.</td>
                  <td>{{ $researcher->name ?? 'N/A' }}</td>
                  <td>{{ $researcher->sex }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
         @include('components.pagination', ['id' => 'pagination-researchers', 'rowsPerPage' => $defaultRows])
        </div>
      </div>

    </section>
  </main>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  window.PROPOSAL_LABELS = @json($proposalLabels);
  window.PROPOSAL_COUNTS = @json($proposalCounts);
  window.PROGRESS_LABELS = @json($progressLabels);
  window.PROGRESS_COUNTS = @json($progressCounts);
  window.THEMATIC_LABELS = @json($thematicLabels);
  window.THEMATIC_COUNTS = @json($thematicCounts);
  window.RESEARCHER_SEX_LABELS = @json($researcherSexLabels);
  window.RESEARCHER_SEX_COUNTS = @json($researcherSexCounts);
  window.SUMMARY_LABELS = @json($summaryLabels);
  window.SUMMARY_PROPOSED = @json($summaryProposed);
  window.SUMMARY_ONGOING = @json($summaryOngoing);
  window.SUMMARY_COMPLETED = @json($summaryCompleted);
  window.SUMMARY_RECONSIDERED = @json($summaryReconsidered);
</script>
@endpush