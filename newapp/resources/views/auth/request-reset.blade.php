@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<x-back-button :href="route('login')"/>
<div class="card border-danger" id="reset-password-card" style="width: 100%; max-width: 500px;">
    <div class="verify-title">
        <h3>Reset Password</h3>
    </div>

    <div class="card-body">
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="announcement-upload-row">
                <p class="call-for-proposal-p" id="email-add-reset">Email Address:</p>
                <input id="reset-email" type="email" class="reset-email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}  
                    </span>
                @enderror
            </div>

            <div class="d-grid gap-2" id="reset-link">
                <button type="submit" class="btn btn-danger">
                    Send Password Reset Link
                </button>
            </div>
        </form>
    </div>
</div>
@endsection