<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Authentication')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- App CSS & JS -->
    @vite(['resources/scss/main.scss', 'resources/js/app.js'])
</head>

<body>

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
            <div style="display: inline-block;">
                <img src="{{ asset('images/TUPSaliksik2.png') }}" alt="Logo" class="Tup-Saliksik-logo" style="display: block;">
            </div>
        </nav>
    </div>
    @if(View::hasSection('breadcrumb_override'))
    {!! View::getSection('breadcrumb_override') !!}
    @elseif(isset($items) && count($items) > 0)
        @php
            $lastIndex = count($items) - 1;
            $currentTitle = $items[$lastIndex]['label'] ?? '';
        @endphp

        <div class="breadcrumb-bar-wrapper" role="navigation" aria-label="Breadcrumb">
            <div class="breadcrumb-left">
                <div class="breadcrumb-left-inner">
                    <span class="breadcrumb-title-text">{{ $currentTitle }}</span>
                </div>
            </div>
            <div class="breadcrumb-right">
                <nav class="breadcrumb-path" aria-label="breadcrumb-path">
                    @foreach ($items as $i => $item)
                        @if ($item['url'] && $i !== $lastIndex)
                            <a href="{{ $item['url'] }}" class="breadcrumb-link">{{ $item['label'] }}</a>
                        @else
                            <span class="breadcrumb-current" aria-current="page">{{ $item['label'] }}</span>
                        @endif

                        @if ($i !== $lastIndex)
                            <span class="breadcrumb-sep" aria-hidden="true">·</span>
                        @endif
                    @endforeach
                </nav>
            </div>
        </div>
    @endif


    {{-- Main content area (centered card forms, verification pages, etc.) --}}
    <main class="flex-grow-1 d-flex justify-content-center align-items-center">
        @yield('content')
    </main>

    @include('layouts.footer')

    {{-- SweetAlert / Global JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')

</body>
</html>
