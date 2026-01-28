<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Panelist Dashboard</title>
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  @vite(['resources/scss/main.scss', 'resources/js/app.js'])
  <style>
      .proposal-list {
          margin-top: 20px;
      }
      .proposal-card {
          border: 1px solid #ccc;
          padding: 15px;
          margin-bottom: 15px;
          border-radius: 8px;
          background-color: #f9f9f9;
          transition: all 0.2s ease-in-out;
      }
      .proposal-card:hover {
          background-color: #eef9ef;
      }
      #button-logout-panelist {
          margin-bottom: -50px !important;
      }
      .btn-toggle {
          margin: 10px 5px;
          padding: 10px 20px;
          border: none;
          border-radius: 6px;
          cursor: pointer;
          font-weight: 600;
      }
      .btn-active {
          background-color: var(--tup-red);
          color: white;
      }
      .btn-inactive {
          background-color: #ccc;
          color: #333;
      }
      .hidden {
          display: none;
      }
  </style>
</head>

<body>
    <div class="page-wrapper-panelist">
        {{--  Navbar --}}
        <div class="header-wrapper-unlogged">
            <div class="top-nav-bar">
                <div class="shape1"></div>
                <div class="TUP-name" id="TUP-name-panel">
                    <a href="#" class="" style="display: inline-block;" >
                        <img src="{{ asset('images/tuplogo1.png') }}" alt="Logo" class="logo" style="display: block;">
                    </a>
                    TECHNOLOGICAL UNIVERSITY OF THE PHILIPPINES
                <div id="phil-time"></div>
                </div>
                <div class="shape2"></div>

                <div class="TUP-subtext">
                    <a href="#" class="" style="display: inline-block;" >
                        <img src="{{ asset('images/Urds-logo1.png') }}" alt="Logo" class="URDS-logo" style="display: block;">
                    </a>
                    Office of the Vice President for Research and Extension<br>
                    University Research and Development Services Office
                </div>
                <div class="whiteshape"></div>
            </div>

            <nav class="navbar-unlogged-wrapper">
                <a href="{{ route('panelist-dashboard') }}" class="TUP-logo-link">
                    <img src="{{ asset('images/TUPSaliksik2.png') }}" alt="TUP-Saliksik" class="Tup-Saliksik-logo">
                </a>
                <ul class="logged-nav-bar" id="logged-nav-menu-panelist">
                    <p class="research-c-p">RESEARCH COLLOQUIUM</p>
                </ul>
            </nav>
        </div>

        {{-- This single line will handle session('success') AND validation errors ($errors->any()) --}}
        <x-flash-message key="success" :show-errors="true" />

        <div class="container" id="panelist-dashboard">
            <div class="header-row" style="margin-bottom: 20px; margin-top: 20px;">
                <h1 class="panelist-name">Welcome, {{ $panelist->first_name }} {{ $panelist->middle_name }} {{ $panelist->last_name }}!</h1>
                <form id="panelist-logout-form" 
                    action="{{ route('panelist.logout') }}" 
                    method="POST" 
                    style="display:none;">
                    @csrf
                </form>
            </div>
            <p><strong>Campus:</strong> {{ $panelist->campus->campus_name ?? 'N/A' }}</p>
            <p><strong>Area of Expertise:</strong> 
                @if($panelist->panelistThematicAreas->isNotEmpty())
                    {{ $panelist->panelistThematicAreas->pluck('area')->join(' | ') }}
                @else
                    N/A
                @endif
            </p>
            <p><strong>Username:</strong> {{ $panelist->username }}</p>
            <p><strong>Status:</strong> {{ $panelist->active ? 'Active' : 'Inactive' }}</p>
            <br>
            <p id="panelist-instruction"><strong>Instruction:</strong> Please click on a proposal to open its details page and proceed with providing your evaluation or rating.</p>

            {{--  Filter Buttons --}}
            <div>
                <button id="btn-unrated" class="btn-toggle btn-active">Unrated Proposals</button>
                <button id="btn-rated" class="btn-toggle btn-inactive">Rated Proposals</button>
            </div>

            {{--  Unrated Proposals (Default Visible) --}}
            <div id="unrated-section" class="proposal-list">
                <h3>Unrated Proposals</h3>
                @if($proposalForResearchColloquium->isNotEmpty())
                    @foreach($proposalForResearchColloquium as $index => $proposal)
                        <a href='{{ route('panelist.rate', $proposal->slug) }}'>
                            <div class="proposal-card">
                                <p><strong>{{ $index+1 }}. Title: </strong>{{ $proposal->title }}</p>
                                <p><strong>Proponent/s:</strong> {{ $proposal->proponents->pluck('name')->join(', ') }}</p>
                                <p><strong>Thematic Area:</strong> {{ $proposal->thematic_area->area }}</p>
                            </div>
                        </a>
                    @endforeach
                @else
                    <p class="proposal-card">No unrated proposals available.</p>
                @endif
            </div>

            {{--  Rated Proposals (Hidden by Default) --}}
            <div id="rated-section" class="proposal-list hidden">
                <h3>Rated Proposals</h3>
                @if($ratedProposals->isNotEmpty())
                    @foreach($ratedProposals as $index => $proposal)
                        <a href='{{ route('panelist.rate', $proposal->slug) }}'>
                            <div class="proposal-card">
                                <p><strong>{{ $index+1 }}. Title: </strong>{{ $proposal->title }}</p>
                                <p><strong>Proponent/s:</strong> {{ $proposal->proponents->pluck('name')->join(', ') }}</p>
                                <p><strong>Thematic Area:</strong> {{ $proposal->thematic_area->area }}</p>
                            </div>
                        </a>
                    @endforeach
                @else
                    <p class="proposal-card">No rated proposals available.</p>
                @endif
            </div>
                <div class="action-wrap mt-3">
                    <button type="button" 
                        class="panelist-dashboard-logout" 
                        onclick="document.getElementById('panelist-logout-form').submit();">
                        LOGOUT
                    </button>
                </div>
        </div>
        

        @include('layouts.footer')
    </div>

    {{--  Toggle Script --}}
    <script>
        const btnUnrated = document.getElementById('btn-unrated');
        const btnRated = document.getElementById('btn-rated');
        const unratedSection = document.getElementById('unrated-section');
        const ratedSection = document.getElementById('rated-section');

        btnUnrated.addEventListener('click', () => {
            unratedSection.classList.remove('hidden');
            ratedSection.classList.add('hidden');
            btnUnrated.classList.add('btn-active');
            btnUnrated.classList.remove('btn-inactive');
            btnRated.classList.remove('btn-active');
            btnRated.classList.add('btn-inactive');
        });

        btnRated.addEventListener('click', () => {
            ratedSection.classList.remove('hidden');
            unratedSection.classList.add('hidden');
            btnRated.classList.add('btn-active');
            btnRated.classList.remove('btn-inactive');
            btnUnrated.classList.remove('btn-active');
            btnUnrated.classList.add('btn-inactive');
        });
    </script>
</body>
</html>
