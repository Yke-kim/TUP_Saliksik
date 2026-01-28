<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Panelist Login</title>
  <!-- favicon -->
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  @vite(['resources/scss/main.scss', 'resources/js/app.js'])
</head>
<body>

    <x-flash-message key="success" :show-errors="true" />
    <x-flash-message key="error" :show-errors="false" />
  
    <div class="page-wrapper-panelist"
        @if($backgroundUrl) 
            style="background-image: url('{{ $backgroundUrl }}'); background-size: cover; background-repeat: no-repeat; background-position: center;" 
        @endif
    >
        {{--  Navbar --}}
        <div class="header-wrapper-unlogged">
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
                
                <div class="whiteshape"></div>
            </div>

            <nav class="navbar-unlogged-wrapper">
                <a href="#" class="TUP-logo-link">
                    <img src="{{ asset('images/TUPSaliksik2.png') }}" alt="TUP-Saliksik" class="Tup-Saliksik-logo">
                </a>
                {{-- Burger Button --}}
                <ul class="logged-nav-bar" id="logged-nav-menu-panelist">
                    <p class="research-c-p">RESEARCH COLLOQUIUM</p>
                </ul>
            </nav>
        </div>

        {{--  Login Form --}}
        <div class="wrapper-login-panelist">
            <h1 class="login-title">PANELIST LOGIN</h1>
            <form id="form" action="{{ route('panelist.login.submit') }}" method="POST">
                @csrf
                
                <div class="username-input">
                    <label for="username">
                        <i class="bi bi-person-fill"></i>
                    </label>
                    <input type="text" name="username" id="email-input" placeholder="Username" value="{{ old('username') }}" required>
                </div>

                <div class="password-wrapper">
                    <label for="password">
                        <i class="bi bi-lock-fill"></i>
                    </label>
                    <input type="password" name="password" id="password-input" placeholder="Password" required>
                    <button type="button" id="toggle-password" class="toggle-password-btn" data-target="password-input">
                        <i class="bi bi-eye" id="toggle-password-icon"></i>
                    </button>
                </div>

                <button type="submit">Log In</button>
            </form>
        </div>
        @include('layouts.footer')
    </div>      
</body>
</html>
