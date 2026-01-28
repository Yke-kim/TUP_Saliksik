@extends('layouts.app')

@section('title', 'Management Policy')

@section('content')

<br>
<div class="mp-page-container">

  {{-- This single line will handle session('success') AND validation errors ($errors->any()) --}}
  <x-flash-message key="success" :show-errors="true" />

  {{-- Main area --}}
  <main class="mp-main">
    {{-- Section selector --}}
    <section class="mp-card mp-selector" aria-labelledby="selector-title">
      <h2 id="selector-title" class="mp-section-title">Select Management Section</h2>

      <div id="formButtons" class="mp-button-grid" role="tablist" aria-label="Management sections">
        <button class="mp-btn mp-btn-ghost form-btn" data-section="submission_note" role="tab" aria-selected="true">📄 Proposal Submission Note</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="evaluation_note" role="tab">📄 Proposal Evaluation Note</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="file_templates" role="tab">📁 File Templates</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="research_form-mp" role="tab">🧾 Research Colloquium Form</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="congratulatory_form-mp" role="tab">📧 Congratulatory Letter Form</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="colleges" role="tab">🏫 Colleges/Departments</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="criteria" role="tab">📊 Evaluation Criteria</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="interpretations" role="tab">📈 Interpretations</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="rating_legend" role="tab">⭐ Rating Legend</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="panelistlog_background" role="tab">🖼️ Panelist Log-in Background</button>
        <button class="mp-btn mp-btn-ghost form-btn" data-section="audit_logs" role="tab">📋 Audit Logs</button>
      </div>
    </section>

    {{-- Forms area (cards) --}}
    <section class="mp-forms">

      {{-- Submission Note --}}
      <div id="submission_note" class="mp-card mp-form-section">
        <h3 class="mp-form-title text-red">Proposal Submission Note for Faculty Members</h3>
        <p class="mp-input-note" style="margin-bottom: 15px;"><i class="fa fa-info-circle"></i> This text appears at the top of the proposal submission page to guide faculty members.</p>
        <form method="POST" action="{{ route('system-management.update') }}" enctype="multipart/form-data" class="mp-form">
          @csrf
          <input type="hidden" name="section" value="submission_note">
          <textarea id="submission_note_textarea" name="submission_note" class="mp-textarea" placeholder="Enter submission note..." required>{{ old('submission_note', $systemData['submission_note']->content ?? '') }}</textarea>

          <div class="mp-actions">
            <button type="submit" class="mp-action-btn">Save Changes</button>
          </div>
        </form>
      </div>

      {{-- Evaluation Note --}}
      <div id="evaluation_note" class="mp-card mp-form-section">
        <h3 class="mp-form-title text-red">Proposal Evaluation Note for Coordinator and URDS</h3>
        <p class="mp-input-note" style="margin-bottom: 15px;"><i class="fa fa-info-circle"></i> Instructions displayed to panelists and coordinators while grading research proposals.</p>
        <form method="POST" action="{{ route('system-management.update') }}" enctype="multipart/form-data" class="mp-form">
          @csrf
          <input type="hidden" name="section" value="evaluation_note">
          <textarea id="evaluation_note_textarea" name="evaluation_note" class="mp-textarea" placeholder="Enter submission note..." required>{{ old('evaluation_note', $systemData['evaluation_note']->content ?? '') }}</textarea>

          <div class="mp-actions">
            <button type="submit" class="mp-action-btn">Save Changes</button>
          </div>
        </form>
      </div>

     {{-- File Templates --}}
        <div id="file_templates" class="mp-card mp-form-section" style="display:none;">
        <h3 class="mp-form-title text-red">File Templates</h3>
        <p class="mp-input-note" style="margin-bottom: 15px;"><i class="fa fa-file-word-o"></i> Upload standard templates (DOCX/XLSX) for users to download and fill out.</p>
        <form method="POST" action="{{ route('system-management.update') }}" enctype="multipart/form-data" class="mp-form">
            @csrf
            <input type="hidden" name="section" value="file_templates">

            @php
            $templates = [
                [
                    'id' => 'drp_template',
                    'name' => 'Research Proposal Template',
                    'accept' => '.doc,.docx',
                    'file' => optional($systemData['drp_template'] ?? null)->file_path, 
                    'slug' => optional($systemData['drp_template'] ?? null)->slug
                ],
                [
                    'id' => 'ppmp_template',
                    'name' => 'Project Procurement Management Plan Template',
                    'accept' => '.xlsx',
                    'file' => optional($systemData['ppmp_template'] ?? null)->file_path,
                    'slug' => optional($systemData['ppmp_template'] ?? null)->slug
            ],
                [
                    'id' => 'pr_template',
                    'name' => 'Purchase Request Template',
                    'accept' => '.xlsx',
                    'file' => optional($systemData['pr_template'] ?? null)->file_path,
                    'slug' => optional($systemData['pr_template'] ?? null)->slug
                ],
                [
                    'id' => 'research_contract_template',
                    'name' => 'Research Contract Agreement Template',
                    'accept' => '.doc,.docx',
                    'file' => optional($systemData['research_contract_template'] ?? null)->file_path,
                    'slug' => optional($systemData['research_contract_template'] ?? null)->slug
                ],
                [
                    'id' => 'progress_report_template',
                    'name' => 'Research Progress Report Template',
                    'accept' => '.doc,.docx',
                    'file' => optional($systemData['progress_report_template'] ?? null)->file_path,
                    'slug' => optional($systemData['progress_report_template'] ?? null)->slug
                ],
                [
                    'id' => 'terminal_report_template',
                    'name' => 'Research Terminal Report Template',
                    'accept' => '.doc,.docx',
                    'file' => optional($systemData['terminal_report_template'] ?? null)->file_path,
                    'slug' => optional($systemData['terminal_report_template'] ?? null)->slug
                ],
            ];
        @endphp

            <div class="mp-template-list">
            @foreach ($templates as $template)
                <div class="mp-template-item">
                  <div class="mp-template-details">
                      <strong>{{ $template['name'] }}</strong>
                      @if(!empty($template['file']))
                      <a href="{{ route('management.download', $template['slug']) }}" class="mp-download-link">⬇ Download current</a>
                      @endif
                  </div>

                  <div class="mp-upload">
                      <label for="{{ $template['id'] }}" class="mp-upload-label">
                      <i class="fa fa-upload"></i> Choose File
                      </label>
                      <input type="file" id="{{ $template['id'] }}" name="{{ $template['id'] }}" accept="{{ $template['accept'] }}" class="mp-file-input">
                      <span class="mp-file-name">No file chosen</span>
                  </div>
                </div>
            @endforeach
            </div>

            <div class="mp-actions center">
               <button type="submit" class="mp-action-btn">Save Changes</button>
            </div>
        </form>
        </div>

      {{-- Research Colloquium Form --}}
       <div id="research_form-mp" class="mp-card mp-form-section" style="display:none;"> 
        <h3 class="mp-form-title text-red">Research Colloquium Form</h3>
        <p class="mp-input-note" style="margin-bottom: 15px;"><i class="fa fa-pencil-square-o"></i> Edit the header/footer details that appear on the generated Research Colloquium PDF.</p>
        <form method="POST" action="{{ route('system-management.update') }}" class="enhanced-form">
            @csrf
            <input type="hidden" name="section" value="research_form-mp">

            <!-- Contact Info -->
            <div class="form-row">
            <div class="form-group">
                <label class="form-title" style="background: transparent;">Location</label>
                <input type="text" id="location" name="location" value="{{ old('location', $systemData['location']->content ?? '') }}" required>
            </div>
              
            <div class="form-group">
                <label class="form-title" style="background: transparent;">Telephone Number</label>
                <input type="text" id="tel_no" name="tel_no" value="{{ old('tel_no', $systemData['tel_no']->content ?? '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-title" style="background: transparent;">Fax Number</label>
                <input type="text" id="fax_no" name="fax_no" value="{{ old('fax_no', $systemData['fax_no']->content ?? '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-title" style="background: transparent;">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $systemData['email']->content ?? '') }}" required>
            </div>
            </div>

            <!-- Website -->
            <div class="form-group full">
            <label class="form-title" style="background: transparent;">Website</label>
            <input type="text" id="website" name="website" value="{{ old('website', $systemData['website']->content ?? '') }}" required>
            </div>

            <!-- Index, Issue, Direction -->
            <div class="form-row">
            <div class="form-group">
                <label class="form-title" style="background: transparent;">Research Colloquium Form Index Number</label>
                <input type="text" id="index_no" name="index_no" value="{{ old('index_no', $systemData['index_no']->content ?? '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-title" style="background: transparent;">Research Colloquium Form Issue Number</label>
                <input type="text" id="issue_no" name="issue_no" value="{{ old('issue_no', $systemData['issue_no']->content ?? '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-title" style="background: transparent;">Direction Text</label>
                <textarea id="direction" name="direction" rows="3" required>{{ old('direction', $systemData['direction']->content ?? '') }}</textarea>
            </div>
            </div>

            <!-- Chair & Director -->
            <div class="form-row">
            <div class="form-group">
                <label class="form-title" style="background: transparent;">Chair of Judges</label>
                <input type="text" id="chairman_of_judges" name="chairman_of_judges" value="{{ old('chairman_of_judges', $systemData['chairman_of_judges']->content ?? '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-title" style="background: transparent;">URDS Director</label>
                <input type="text" id="urds_director" name="urds_director" value="{{ old('urds_director', $systemData['urds_director']->content ?? '') }}" required>
            </div>
            </div>

            <!-- Button -->
            <div class="form-actions">
             <button type="submit" class="mp-action-btn">Save Changes</button>
            </div>
        </form>
        </div>

      {{-- Congratulatory Letter Form --}}
      <div id="congratulatory_form-mp" class="mp-card mp-form-section" style="display:none;"> 
        <h3 class="mp-form-title text-red">Congratulatory Letter Form</h3>
        <p class="mp-input-note" style="margin-bottom: 15px;"><i class="fa fa-envelope-o"></i> Update the E-Signatures and details for the automated congratulatory letters.</p>
        <form method="POST" action="{{ route('system-management.update') }}" enctype="multipart/form-data" class="enhanced-form">
            @csrf
            <input type="hidden" name="section" value="congratulatory_form-mp">

            @php
              $pictures = [
                  [
                      'id' => 'urds_esign',
                      'name' => 'URDS Director E-Signature',
                      'accept' => '.png, .jpg, .jpeg',
                      'file' => optional($systemData['urds_esign'] ?? null)->file_path,
                      'slug' => optional($systemData['urds_esign'] ?? null)->slug
                  ],
                  [
                      'id' => 'urec_esign',
                      'name' => 'Vice President for Research and Extension E-signature',
                      'accept' => '.png, .jpg, .jpeg',
                      'file' => optional($systemData['urec_esign'] ?? null)->file_path,
                      'slug' => optional($systemData['urec_esign'] ?? null)->slug
                  ],
                  [
                      'id' => 'footer_pic',
                      'name' => 'Footer Picture/Logo',
                      'accept' => '.png, .jpg, .jpeg',
                      'file' => optional($systemData['footer_pic'] ?? null)->file_path,
                      'slug' => optional($systemData['footer_pic'] ?? null)->slug
                  ],
              ];
          @endphp

            <!-- Contact Info -->
            <div class="form-row">
              <div class="form-group">
                  <label class="form-title" style="background: transparent;">Location</label>
                  <input type="text" id="location" name="location" value="{{ old('location', $systemData['location']->content ?? '') }}" required>
              </div>
                
              <div class="form-group">
                  <label class="form-title" style="background: transparent;">Telephone Number</label>
                  <input type="text" id="tel_no" name="tel_no" value="{{ old('tel_no', $systemData['tel_no']->content ?? '') }}" required>
              </div>

              <div class="form-group">
                  <label class="form-title" style="background: transparent;">Fax Number</label>
                  <input type="text" id="fax_no" name="fax_no" value="{{ old('fax_no', $systemData['fax_no']->content ?? '') }}" required>
              </div>

              <div class="form-group">
                  <label class="form-title" style="background: transparent;">Email</label>
                  <input type="email" id="email" name="email" value="{{ old('email', $systemData['email']->content ?? '') }}" required>
              </div>
            </div>

            <!-- Website -->
            <div class="form-group full">
              <label class="form-title" style="background: transparent;">Website</label>
              <input type="text" id="website" name="website" value="{{ old('website', $systemData['website']->content ?? '') }}" required>
            </div>

            <!-- Deadline of Submission -->
            <div class="form-group full">
              <label class="form-title" style="background: transparent;">Deadline of Submission of Requirements</label>
              <input type="text" id="date_submission" name="date_submission" value="{{ old('date_submission', $systemData['date_submission']->content ?? '') }}" required>
            </div>

            <!-- Index, Transaction -->
            <div class="form-row">
              <div class="form-group">
                  <label class="form-title" style="background: transparent;">Congratulatory Letter Index Number</label>
                  <input type="text" id="c_index_no" name="c_index_no" value="{{ old('c_index_no', $systemData['c_index_no']->content ?? '') }}" required>
              </div>

              <div class="form-group">
                  <label class="form-title" style="background: transparent;">Transaction ID</label>
                  <input type="text" id="c_transaction_id" name="c_transaction_id" value="{{ old('c_transaction_id', $systemData['c_transaction_id']->content ?? '') }}" required>
              </div>
            </div>

            <!-- Director URDS, Vice Pres UREC -->
            <div class="form-row">
              <div class="form-group">
                  <label class="form-title" style="background: transparent;">URDS Director</label>
                  <input type="text" id="urds_director" name="urds_director" value="{{ old('urds_director', $systemData['urds_director']->content ?? '') }}" required>
              </div>
              <div class="form-group">
                  <label class="form-title" style="background: transparent;">Vice President for Research and Extension</label>
                  <input type="text" id="vice_pres_urec" name="vice_pres_urec" value="{{ old('vice_pres_urec', $systemData['vice_pres_urec']->content ?? '') }}" required>
              </div>
            </div>
            
            {{-- Images --}}
            <div class="mp-template-list">
              @foreach ($pictures as $picture)
                <div class="mp-template-item">
                  <div class="mp-template-details">
                      <strong>{{ $picture['name'] }}</strong>
                      @if(!empty($picture['file']))
                      <a href="{{ route('management.download', $picture['slug']) }}" class="mp-download-link">⬇ Download current</a>
                      @endif
                  </div>

                  <div class="mp-upload">
                      <label for="{{ $picture['id'] }}" class="mp-upload-label">
                      <i class="fa fa-upload"></i> Choose File
                      </label>
                      <input type="file" id="{{ $picture['id'] }}" name="{{ $picture['id'] }}" accept="{{ $picture['accept'] }}" class="mp-file-input">
                      <span class="mp-file-name">No file chosen</span>
                  </div>
                </div>
              @endforeach
            </div>

            <!-- Button -->
            <div class="form-actions">
             <button type="submit" class="mp-action-btn">Save Changes</button>
            </div>
        </form>
      </div>
 
      {{-- colleges --}}

      <div id="colleges" class="mp-card mp-form-section" style="display:none;">
        <h3 class="mp-form-title text-red">Colleges/Departments</h3>
        <p class="mp-input-note" style="margin-bottom: font-size-strong;"><i class="fa fa-university"></i> Add new departments or deactivate existing ones.</p>
        <form method="POST" action="{{ route('system-management.update') }}">
          @csrf
          <input type="hidden" name="section" value="colleges">
          <div class="form-group">
            <label class="mp-label">College/Department Name</label>
            <input type="text" id="college_name" name="college_name" class="mp-input" value="{{ old('college_name') }}" required>
          </div>
          <div class="mp-actions">
            <button class="mp-action-btn">Add College/Department</button>
          </div>
        </form>

        <div class="mp-table-wrap">
          <table class="mp-table">
            <thead>
              <tr>
                <th>College Name</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="colleges-table" data-paginate="true" data-rows-per-page="10">
              @foreach ($colleges as $college)
               <tr>
              <td>{{ $college->college_name }}</td>
              <td class="status-cell" style="color: {{ $college->active ? 'green' : 'red' }};">
                {{ $college->active ? 'Active' : 'Inactive' }}
              </td>
              <td class="action-cell">
                <div class="action-wrap">
                  <button type="button" 
                    class="btn {{ $college->active ? 'btn-deactivate' : 'btn-activate' }}" 
                    onclick="document.getElementById('college-status-form-{{ $college->id }}').submit();">
                    {{ $college->active ? 'Deactivate' : 'Activate' }}
                  </button>
                </div>
                <form id="college-status-form-{{ $college->id }}" 
                  action="{{ route('system-management-toggle-update', $college->id) }}" 
                  method="POST" 
                  style="display:none;">
                  @csrf
                  <input type="hidden" name="section" value="college">
                </form>
              </td>
            </tr>

              @endforeach
            </tbody>
          </table>
          {{-- Unique Pagination Container --}}
          <div class="pagination" id="colleges-pagination"></div>
        </div>
      </div>

      {{-- eval criteria --}}
      <div id="criteria" class="mp-card mp-form-section" style="display:none;">
        <h3 class="mp-form-title text-red">Evaluation Criteria</h3>
        <p class="mp-input-note" style="margin-bottom: 15px;"><i class="fa fa-check-square-o"></i> Define the criteria used for grading research proposals.</p>
        <form method="POST" action="{{ route('system-management.update') }}">
          @csrf
          <input type="hidden" name="section" value="criteria">
          <div class="form-group">
            <label class="mp-label">Evaluation Criteria</label>
            <input type="text" id="criteria" name="criteria" class="mp-input" value="{{ old('criteria') }}" required>
          </div>
          <div class="mp-actions">
            <button class="mp-action-btn">Add Evaluation Criteria</button>
          </div>
        </form>

        <div class="mp-table-wrap">
          <table class="mp-table">
            <thead>
              <tr>
                <th>Criteria</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="criteria-table" data-paginate="true" data-rows-per-page="10">
              @foreach ($criteria as $item)
                <tr>
                  <td>{{ $item->criteria }}</td>
                  <td style="color: {{ $item->active ? 'green' : 'red' }};" >
                    {{ $item->active ? 'Active' : 'Inactive' }}
                  </td>
                  <td style="text-align: center; vertical-align: middle;">
                    <button type="button" 
                      class="btn {{ $item->active ? 'btn-deactivate' : 'btn-activate' }}" 
                      onclick="document.getElementById('criteria-status-form-{{ $item->id }}').submit();">
                      {{ $item->active ? 'Deactivate' : 'Activate' }}
                    </button>
                    <form id="criteria-status-form-{{ $item->id }}" 
                      action="{{ route('system-management-toggle-update', $item->id) }}" 
                      method="POST" 
                      style="display:none;">
                      @csrf
                      <input type="hidden" name="section" value="criteria">
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
          {{-- Unique Pagination Container --}}
          <div class="pagination" id="criteria-pagination"></div>
        </div>
      </div>

      {{-- interpretation--}}
      <div id="interpretations" class="mp-card mp-form-section" style="display:none;">
        <h3 class="mp-form-title text-red">Interpretation Ranges</h3>
        <p class="mp-input-note" style="margin-bottom: 15px;"><i class="fa fa-calculator"></i> Set the score ranges (e.g., 4.50 - 5.00) and their verbal interpretation.</p>
        <form method="POST" action="{{ route('system-management.update') }}">
          @csrf
          <input type="hidden" name="section" value="interpretations">
          <div class="mp-grid-3">
            <div class="form-group"><label class="mp-label">Start Range</label><input type="number" min="1" step="0.01" id="start_range" name="start_range" class="mp-input" required></div>
            <div class="form-group"><label class="mp-label">End Range</label><input type="number" min="1" step="0.01" id="end_range" name="end_range" class="mp-input" required></div>
            <div class="form-group"><label class="mp-label">Final Interpretation</label><input type="text" id="final_interpretation" name="final_interpretation" class="mp-input" required></div>
          </div>
          <div class="mp-actions"><button class="mp-action-btn">Add Interpretation</button></div>
        </form>

        <div class="mp-table-wrap">
          <table class="mp-table">
            <thead>
              <tr>
                <th>Start Range</th>
                <th>End Range</th>
                <th>Interpretation</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="interpretations-table" data-paginate="true" data-rows-per-page="10">
              @foreach ($interpretations as $interpret)
                <tr>
                  <td id="start-range">{{ $interpret->start_range }}</td>
                  <td>{{ $interpret->end_range }}</td>
                  <td>{{ $interpret->final_interpretation }}</td>
                  <td style="color: {{ $interpret->active ? 'green' : 'red' }};" >
                    {{ $interpret->active ? 'Active' : 'Inactive' }}
                  </td>
                  <td id="start-range">
                    <button type="button" 
                      class="btn {{ $interpret->active ? 'btn-deactivate' : 'btn-activate' }}" 
                      onclick="document.getElementById('interpretations-status-form-{{ $interpret->id }}').submit();">
                      {{ $interpret->active ? 'Deactivate' : 'Activate' }}
                    </button>
                    <form id="interpretations-status-form-{{ $interpret->id }}" 
                      action="{{ route('system-management-toggle-update', $interpret->id) }}" 
                      method="POST" 
                      style="display:none;">
                      @csrf
                      <input type="hidden" name="section" value="interpretations">
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
          {{-- Unique Pagination Container --}}
          <div class="pagination" id="interpretations-pagination"></div>
        </div>
      </div>

      {{-- Rating Legend --}}
      <div id="rating_legend" class="mp-card mp-form-section" style="display:none;">
        <h3 class="mp-form-title text-red">Rating Legend</h3>
        <p class="mp-input-note" style="margin-bottom: 15px;"><i class="fa fa-star"></i> Define individual score values (1-5) and their descriptions.</p>
        <form method="POST" action="{{ route('system-management.update') }}">
          @csrf
          <input type="hidden" name="section" value="rating_legend">
          <div class="mp-grid-3">
            <div class="form-group"><label class="mp-label">Score</label><input type="number" min="1" id="score" name="score" class="rating-legend-inputs" required></div>
            <div class="form-group"><label class="mp-label">Description</label><input type="text" id="description" name="description" class="rating-legend-inputs" required></div>
          </div>
          <div class="mp-actions"><button class="mp-action-btn">Add Rating Legend</button></div>
        </form>

        <div class="mp-table-wrap">
          <table class="mp-table">
            <thead><tr><th>Score</th><th>Description</th><th>Status</th><th>Action</th></tr></thead>
            <tbody id="legends-table" data-paginate="true" data-rows-per-page="10">
              @foreach ($ratingLegend as $legend)
                <tr>
                  <td style="text-align: center; vertical-align: middle;">{{ $legend->score }}</td>
                  <td>{{ $legend->description }}</td>
                  <td style="text-align: center; vertical-align: middle; color: {{ $legend->active ? 'green' : 'red' }};">
                    {{ $legend->active ? 'Active' : 'Inactive' }}
                  </td>
                  <td style="text-align: center; vertical-align: middle;">
                    <button type="button" 
                      class="btn {{ $legend->active ? 'btn-deactivate' : 'btn-activate' }}" 
                      onclick="document.getElementById('legend-status-form-{{ $legend->id }}').submit();">
                      {{ $legend->active ? 'Deactivate' : 'Activate' }}
                    </button>
                    <form id="legend-status-form-{{ $legend->id }}" 
                      action="{{ route('system-management-toggle-update', $legend->id) }}" 
                      method="POST" 
                      style="display:none;">
                      @csrf
                      <input type="hidden" name="section" value="rating_legend">
                    </form>
                  </td>
                </tr>

              @endforeach
            </tbody>
          </table>
          {{-- Unique Pagination Container --}}
          <div class="pagination" id="legends-pagination"></div>
        </div>
      </div>

      {{-- panelist log background--}}
      <div id="panelistlog_background" class="mp-card mp-form-section" style="display:none;">
        <h3 class="mp-form-title text-red">Panelist Log-in Background</h3>
        <p class="mp-input-note" style="margin-bottom: 15px;"><i class="fa fa-picture-o"></i> Upload a high-quality image (1920x1080) to display on the panelist login screen.</p>

        {{-- Upload Form --}}
        <form method="POST" action="{{ route('system-management.update') }}" enctype="multipart/form-data" id="panelistBackgroundForm" class="mp-form">
          @csrf
          <input type="hidden" name="section" value="panelistlog_background">

          @php
              // Use the correct key: 'panelistlog_background'
              $filePath = optional($systemData['panelistlog_background'] ?? null)->file_path;
          @endphp

          <div class="mp-preview panelist-preview" id="panelist-preview">
              @if($filePath)
                  <p class="panelist-preview-text">Current Background:</p>
                  <img id="previewImage"
                      src="{{ asset('storage/' . $filePath) }}"
                      alt="Background Preview"
                      class="panelist-preview-image">
              @else
                  <p class="panelist-preview-text no-background">No background image uploaded yet.</p>
                  <img id="previewImage" src="" alt="Preview" class="panelist-preview-image hidden">
              @endif
          </div>

          <div class="form-group panelist-bg-form">
            <div class="pmp-upload panelist-upload">
              <label for="panelist_background" class="pmp-upload-label panelist-upload-btn">
                <i class="fa fa-upload"></i> Choose File
              </label>

           
              <input type="file"
                    id="panelist_background"
                    name="panelist_background"
                    accept="image/*"
                    class="pmp-file-input panelist-file-input">

              <span class="pmp-file-name panelist-file-name"></span>
            </div>
          </div>

          <div class="mp-actions center">
            <button type="submit" class="mp-action-btn panelist-save-btn">Save Changes</button>
            <button type="button" id="resetBackgroundBtn" class="mp-action-btn panelist-reset-btn">Reset Background</button>
          </div>
        </form>

        {{-- Hidden Reset Form --}}
        <form method="POST" action="{{ route('system-management.reset') }}" id="resetBackgroundForm" style="display:none;">
          @csrf
          <input type="hidden" name="section" value="panelistlog_background">
        </form>
      </div>
      
      {{-- Audit Logs Section --}}
      <div id="audit_logs" class="mp-card mp-form-section" style="display:none;">
        <h3 class="mp-form-title text-red">System Audit Logs</h3>
        
        <div style="text-align: center; padding: 40px 20px;">
            <div style="margin-bottom: 20px;">
                <i class="fa fa-history" style="font-size: 4rem; color: #ddd;"></i>
            </div>
            
            <p style="color: #666; max-width: 600px; margin: 0 auto 30px auto; line-height: 1.6;">
                This feature allows you to download the complete history of actions taken within the system. 
                The generated CSV file includes details on user logins, proposal submissions, approvals, 
                updates, and file modifications.
            </p>

            <div class="mp-actions center" style="gap: 15px;">
                {{-- Download Live Logs Button --}}
                <a href="{{ route('admin.audit-logs.export') }}" class="mp-action-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0px;">
                    <i class="fa fa-download"></i> Download Live Logs
                </a>

                {{-- View Archives Button --}}
                <a href="{{ route('admin.audit-logs.archives') }}" class="mp-action-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0px; background-color: #6c757d;">
                    <i class="fa fa-archive"></i> View Archived Logs
                </a>
            </div>
        </div>
      </div>
    </section>

  </main>
</div>

@endsection