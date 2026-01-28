<div class="page-wrapper">
    <div class="header-wrapper-unlogged">
        {{-- Upper Part Red and Black --}}
        <div class="top-nav-bar">
            <div class="shape1"></div>
            <div class="TUP-name">
            <a href="#" class="" style="display: inline-block;" >
                <img src="{{ asset('images/tuplogo1.png') }}" alt="Logo" class="logo" style="display: block;">
            </a>
                TECHNOLOGICAL UNIVERSITY OF THE PHILIPPINES
                <div id="phil-time"></div>
        </div>
        {{-- Upper Part Red and Black --}}
        <div class="shape2"></div>
        <div class="TUP-subtext">
            <a href="#" class="" style="display: inline-block;" >
                <img src="{{ asset('images/Urds-logo1.png') }}" alt="Logo" class="URDS-logo" style="display: block;">
            </a>
            Office of the Vice President for Research and Extension<br>
            University Research and Development Services Office
        </div>
            {{-- whiteshape --}}
        <div class="whiteshape"></div>
    </div>

    <nav class="navbar-unlogged-wrapper">
        
        <a href="{{ route('coordinator-dashboard') }}" style="display: inline-block;">
            <img src="{{ asset('images/TUPSaliksik2.png') }}" alt="Logo" class="Tup-Saliksik-logo" style="display: block;">
        </a>

        <div>
            {{-- Burger Button --}}
            <i class="bi bi-list burger-icon" id="logged-burgerBtn"></i>

            {{-- Navigation Menu --}}
            <div class="full-nav-bar-coordinator">
                
                <ul class="logged-nav-bar" id="logged-nav-menu">
                    <li><a href="{{ route('coordinator-dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ route('coordinator.list.research') }}">Research</a></li>
                    <li><a href="{{ route('coordinator-reports') }}">Reports</a></li>            
                </ul>
                {{-- Only show if logged in --}}
                <div class="breadcrumb-icons">
                        {{-- Notification Bell --}}
                        <div class="breadcrumb-bell-wrapper">
                            <i class="bi bi-bell-fill" id="notif-bell" title="Notifications"></i>
                            <span id="notif-count" class="badge hidden"></span>
                        </div>

                        {{-- Account Trigger --}}
                        <div class="account-bell-wrapper" id="account-trigger" style="margin-left: 20px;">
                            @if(Auth::user()->profile_photo)
                                <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                    alt="Profile Picture" class="nav-profile-img">
                            @else
                                <i class="bi bi-person-circle breadcrumb-profile-icon" ></i>
                            @endif
                        </div>

                        {{-- POPUP START --}}
                        <div id="account-popup" class="custom-popup hidden">
                            <div class="popup-header">
                                <h5>My Account</h5>
                                <span id="close-account-popup" class="close-btn">&times;</span>
                            </div>
                        
                            <div class="popup-body">
                                <div class="account-profile-header">
                                    <div class="profile-pic-wrapper-small">
                                        @if(Auth::user()->profile_photo)
                                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Profile" class="profile-pic-small">
                                        @else
                                            <i class="bi bi-person-circle profile-placeholder-small"></i>
                                        @endif
                                    </div>
                                    <div class="account-info-text">
                                        <span class="account-name">
                                            {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                                            {!! Auth::user()->is_user_verified ? '<i class="bi bi-patch-check-fill text-success" style="font-size: 0.8em;"></i>' : '' !!}
                                        </span>
                                        <span class="account-role">{{ ucfirst(Auth::user()->user_role) }}</span>
                                        <span class="account-campus">{{ Auth::user()->campus->campus_name ?? '' }}</span>
                                    </div>
                                </div>
                        
                                <hr class="popup-divider">
                        
                                {{-- MENU LIST --}}
                                <ul class="account-menu-list">
                                    {{-- 1. NEW: View Profile --}}
                                    <li>
                                        <a href="{{ route('my-account-tab') }}">
                                            <i class="bi bi-person"></i> View Profile
                                        </a>
                                    </li>

                                    {{-- 2. Account Settings --}}
                                    <li>
                                        <a href="{{ route('account-settings') }}">
                                            <i class="bi bi-gear"></i> Account Settings
                                        </a>
                                    </li>
                                    
                                    {{-- 3. Admin Links --}}
                                    @if(Auth::user()->user_role === 'admin')
                                    <li>
                                        <a href="{{ route('management-policy') }}">
                                            <i class="bi bi-journal-text"></i> Management & Policy
                                        </a>
                                    </li>
                                    @endif
                                </ul>
                        
                                <hr class="popup-divider">
                        
                                <div class="popup-footer">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-logout-popup">
                                            <i class="bi bi-box-arrow-right"></i> Log Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        {{-- POPUP END --}}

                </div>

            </div>
        </div>
    </nav>

</div>

@push('scripts')

@endpush