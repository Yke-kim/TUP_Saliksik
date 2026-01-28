<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- App CSS & JS -->
    @vite(['resources/scss/main.scss', 'resources/js/app.js'])
</head>
<body>
    {{-- NAVBAR --}}
    @if(!in_array(Route::currentRouteName(), ['login', 'register']))
        @auth
            @if(Auth::user()->user_role === 'admin')
                @include('layouts.navbar-urds')
            @elseif(Auth::user()->user_role === 'coordinator')
                @include('layouts.navbar-coordinator')
            @elseif(Auth::user()->user_role === 'faculty')
                @include('layouts.navbar-faculty')
            @endif
        @endauth
    @endif

    @guest
        {{-- Guest navbar --}}
        @include('layouts.navbar-unlogged')
    @endguest
    @auth
        {{-- Breadcrumb: page can override by setting section 'breadcrumb_override' --}}
        @if(View::hasSection('breadcrumb_override'))
            {!! View::getSection('breadcrumb_override') !!}
        @else
            <x-breadcrumb :modelTitle="$modelTitle ?? null" />
        @endif
    @endauth

      <main>
          @yield('content')
      </main>
      @include('layouts.footer')

    {{-- GLOBAL JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 

    {{-- PAGE-SPECIFIC SCRIPTS --}}
    @stack('scripts')

    {{-- NOTIFICATION POPUP --}}
    @auth
        @if(!in_array(Route::currentRouteName(), ['login', 'register']))
            <div id="notification-popup" class="notification-popup">
                <div class="notification-header">
                    <strong>Notifications</strong>
                    <button id="close-popup" class="close-btn">&times;</button>
                </div>
                <ul id="notif-list" class="notification-list"></ul>
                <div class="notification-footer">
                    <a href="{{ route('notifications-tab') }}">View all</a>
                </div>
            </div>
        @endif
    @endauth
</body>
</html>
