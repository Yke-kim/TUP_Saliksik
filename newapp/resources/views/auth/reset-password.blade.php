@extends('layouts.app')

@section('title', 'Create New Password')

@section('content')

<div class="card" id="reset-password-card" style="width: 100%; max-width: 500px;">
    
    <div class="card-header verify-title">
        <h3>Set New Password</h3>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="announcement-upload-row">
                <p class="call-for-proposal-p" id="email-set-new-password">Email Address:</p>
                <input id="email" type="email" class="email-set-new-password" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" readonly>

                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="announcement-upload-row" id="password-reset">
                <p class="call-for-proposal-p" id="set-new-password">New Password:</p>
                
                <div class="password-field-wrapper">
                    <input id="password-input-new" class="set-new-password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                    <button type="button" id="toggle-password toggle-password-reset" class="toggle-password-btn toggle-password-reset" data-target="password-input-new">
                        <i class="bi bi-eye" id="toggle-password-icon"></i>
                    </button>
                </div>

                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="announcement-upload-row" id="confirm-password-reset">
                <p class="call-for-proposal-p" id="confirm-new-password">Confirm Password:</p>
                
                <div class="password-field-wrapper">
                    <input id="password-input-confirm" class="confirm-new-password" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">

                    <button type="button" id="toggle-password" class="toggle-password-btn toggle-password-reset" data-target="password-input-confirm">
                        <i class="bi bi-eye" id="toggle-password-icon"></i>
                    </button>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-danger">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>

@endsection