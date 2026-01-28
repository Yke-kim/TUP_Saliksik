@extends('layouts.auth')

@section('title', 'Email Verified')

@section('content')

<div class="verify-wrapper">
    {{-- Title --}}
    <h2 class="verify-title">Email Verified</h2>

    {{-- Success Message --}}
    <div class="verify-alert success" style="text-align: center; margin-bottom: 2rem;">
        <i class="fas fa-check-circle me-2" style="font-size: 1.1em;"></i> 
        Your email has been successfully verified!
    </div>

    {{-- Logic to determine redirect --}}
    @php
        $role = Auth::user()->user_role ?? null;
        $redirectRoute = match($role) {
            'faculty' => 'faculty-dashboard',
            'coordinator' => 'coordinator-dashboard',
            'admin' => 'urds-dashboard',
            default => 'home',
        };
    @endphp

    {{-- Continue Button --}}
    <a href="{{ route($redirectRoute) }}" 
       class="verify-btn-primary" 
       style="text-decoration: none; display: block; width: 150px; margin: 2rem auto 0 auto;">
        CONTINUE
    </a>

</div>

@endsection