@extends('layouts.auth')

@section('title', 'Admin Login')

@section('content')
<div class="wrapper-login" id="URDS-login-wrapper">
    <x-flash-message key="success" :show-errors="true" />
    <x-flash-message key="error" :show-errors="false" />
    <h1 class="login-title">URDS LOGIN</h1>
    <form action="{{ route('urds.login') }}" method="POST">
        @csrf
        <div>
            <label for="email-input">
                <i class="bi bi-envelope-fill"></i>
            </label>
            <input type="email" name="email" id="email-input" placeholder="Email" required>
        </div>
        <div class="password-wrapper">
            <label for="password-input">
                <i class="bi bi-lock-fill"></i>
            </label>
            <input type="password" name="password" id="password-input" placeholder="Password" required>
            <button type="button" id="toggle-password" class="toggle-password-btn" data-target="password-input">
                <i class="bi bi-eye" id="toggle-password-icon"></i>
            </button>
        </div>
        <div style="text-align: right; margin-top: 5px">
            <a href="{{ route('password.request') }}" class="forgot-link">
                Forgot Password?
            </a>
        </div>
        <button id="register-button" type="submit">LOGIN</button>
    </form>
    
</div>
@endsection
