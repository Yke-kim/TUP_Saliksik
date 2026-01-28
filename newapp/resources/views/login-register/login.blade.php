@extends('layouts.app')

@section('title', 'Login')

@section('content')

    {{-- handle session('success') and validation errors --}}
    <x-flash-message key="success" :show-errors="true" />
    {{-- handle separate session('error') messages --}}
    <x-flash-message key="error" :show-errors="false" />

    <div class="wrapper-login">
    
       <h1 class="login-title">LOGIN</h1>
        <p id="error-message"></p>
        <form id="form" action="{{ route('login') }}" method="POST">
            @csrf
            <div class="email-input">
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

                <button type="button" class="toggle-password-btn" data-target="password-input">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <div style="margin-top: 5px" id="forgot-password-click">
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Forgot Password?
                </a>
            </div>
            <button id="register-button" type="submit">
                LOGIN
            </button>
        </form>
        <p>Don't have an account yet? 
             <a href="{{ route('register-form') }}" class="register-link">Register here</a>
        </p>

    </div>
@endsection