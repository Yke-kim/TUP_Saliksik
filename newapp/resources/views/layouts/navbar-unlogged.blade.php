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

    <nav class="navbar-unlogged-wrapper" >
        
        <a href="{{ route('home') }}" style="display: inline-block;">
            <img src="{{ asset('images/TUPSaliksik2.png') }}" alt="Logo" class="Tup-Saliksik-logo" style="display: block;">
        </a>
        {{-- Burger Button --}}
        <div class="full-nav-bar-guest">
            <i class="bi bi-list burger-icon" id="burgerBtn"></i>
            <ul class="unlogged-nav-bar" id="navUnlogged">
                <li><a href="{{ route('home') }}" class="active">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                {{-- <li><a href="{{ route('help-and-info') }}">Help/Info</a></li> --}}
                <li class="unlogged-login-button"><a href="{{ route('login-form') }}">Log In</a></li>
            </ul>
        </div>
    </nav>
</div>
