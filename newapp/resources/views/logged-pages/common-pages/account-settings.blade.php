@extends('layouts.app')

@section('title', 'Account Settings')

@section('content')
<x-back-button :href="route('my-account-tab')"/>
<div class="account-settings-container">

    <x-flash-message key="success" :show-errors="true" />

    {{-- Profile Photo --}}
    <div class="card mb-4" id="profile-card">
        <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="settings-header">
                <h3 class="login-title">Account Settings</h3>
            </div>

            <div class="profile-upload text-center">
                <div class="profile-pic-wrapper">
                    @if(Auth::user()->profile_photo)
                        <img id="profile-preview" 
                            src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                            alt="Profile Picture" class="profile-pic">
                    @else
                        <i class="bi bi-person-circle profile-placeholder"></i>
                        <img id="profile-preview" src="" class="profile-pic" style="display: none;">
                    @endif
                </div>
                <div class="upload-controls">
                    <input type="file" name="profile_photo" id="profile-photo" accept=".jpeg,.png,.jpg,.svg" class="form-control mb-2">
                </div>
            </div>
            <br>

            <h4>Profile Information</h4>

            <div class="form-group-row">
                <div class="name-field mb-3">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name"
                           value="{{ old('first_name', Auth::user()->first_name) }}"
                           placeholder="First Name" class="form-control">
                    @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="name-field mb-3">
                    <label for="middle_name">Middle Name</label>
                    <input type="text" id="middle_name" name="middle_name"
                           value="{{ old('middle_name', Auth::user()->middle_name) }}"
                           placeholder="Middle Name" class="form-control">
                    @error('middle_name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="name-field mb-3">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name"
                           value="{{ old('last_name', Auth::user()->last_name) }}"
                           placeholder="Last Name" class="form-control">
                    @error('last_name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="name-field mb-3">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title"
                           value="{{ old('title', Auth::user()->title) }}"
                           placeholder="Title" class="form-control">
                    @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="name-field mb-3">
                    <label for="suffix">Suffix</label>
                    <input type="text" id="suffix" name="suffix"
                           value="{{ old('suffix', Auth::user()->suffix) }}"
                           placeholder="Suffix" class="form-control">
                    @error('suffix') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-warning">Save All Changes</button>
            </div>
        </form>
    </div>


    {{-- Password Section --}}
    <div class="card" id="profile-card">
        <h4>Password</h4>
        <form method="POST" action="{{ route('account.password') }}" id="account-form">
            @csrf

            {{-- Current password  --}}
            <div class="password-wrapper mb-3" id="accounts-settings-password">
                <label for="old-password">Current Password</label>
                <input type="password" id="old-password" name="old_password" 
                       placeholder="Enter current password" class="form-control" required>
                <button type="button" class="toggle-password-btn" data-target="old-password">
                   <i class="bi bi-eye" id="toggle-password-icon1"></i>
                </button>
            </div>

            {{-- New password --}}
            <div class="password-wrapper mb-3" id="accounts-settings-password">
                <label for="new-password">New Password</label>
                <input type="password" id="new-password" name="new_password" 
                       placeholder="Enter new password" class="form-control" required>
                <button type="button" class="toggle-password-btn" data-target="new-password">
                   <i class="bi bi-eye" id="toggle-password-icon1"></i>
                </button>
                @error('new_password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Confirm password --}}
            <div class="password-wrapper mb-3" id="accounts-settings-password">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="new_password_confirmation" 
                       placeholder="Re-enter new password" class="form-control" required>
                <button type="button" class="toggle-password-btn" data-target="confirm-password">
                    <i class="bi bi-eye" id="toggle-password-icon1"></i>
                </button>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-warning">Update Password</button>
            </div>
        </form>
    </div>
</div>
@endsection