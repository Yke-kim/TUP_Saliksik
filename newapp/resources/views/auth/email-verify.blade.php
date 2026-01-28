@extends('layouts.auth')

@section('title', 'Verify Your Email')

@php
    $items = [
        ['label' => 'Verify Email', 'url' => null],
    ];
@endphp

@section('content')


<div class="verify-wrapper">
    <h2 class="verify-title">Email Verification Required</h2>

    {{-- Messages --}}
    @if (session('success'))
        <div class="verify-alert success">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="verify-alert error">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        </div>
    @endif

    @if (session('resent'))
        <div class="verify-alert success">
            <i class="fas fa-envelope me-2"></i> A new verification link has been sent to your email.
        </div>
    @endif

    <p class="verify-text">
        Please check your email before you continue.
    </p>

    <p class="verify-subtext">
        Didn’t receive the email?
    </p>

    {{-- Buttons --}}
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="verify-btn-primary">
            Resend Verification Email
        </button>
    </form>

    <form method="POST" action="{{ route('verification.check') }}">
        @csrf
        <button type="submit" class="verify-btn-green">
            Already Verified? Continue
        </button>
    </form>

</div>

@endsection