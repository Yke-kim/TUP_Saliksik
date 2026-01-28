@extends('layouts.app')

@section('title', 'Register')

@section('content')

    {{-- handle session('success') and validation errors --}}
    <x-flash-message key="success" :show-errors="true" />
    {{-- handle  separate session('error') messages --}}
    <x-flash-message key="error" :show-errors="false" />

    <div class="wrapper" id="register-wrapper">
        <h1 class="login-title">REGISTER</h1>
        <p id="error-message"></p>
        <form id="form" action="{{ route('register')}}" method="POST">
            @csrf 
            <div id="name-input-register">
                <label for="firstname-input">
                    <i class="bi bi-person-fill"></i>
                </label>
                <input type="text" name="first_name" id="firstname-input" value="{{ old('first_name') }}" placeholder="First Name" >
                <input type="text" name="middle_name" id="middlename-input" value="{{ old('middle_name') }}" placeholder="Middle Name(opt)">
                <input type="text" name="last_name" id="lastname-input" value="{{ old('last_name') }}" placeholder="Last Name" >
            </div> 
            <div id="affix-register">
                <label for="suffix-input">
                    <i class="bi bi-person-fill"></i>
                </label>
                <input type="text" name="title" id="title-input" value="{{ old('title') }}" placeholder="Title ('Dr.' 'Prof.') (optional)" >
                <input type="text" name="suffix" id="suffix-input" value="{{ old('suffix') }}" placeholder="Suffix (optional)">

                <select name="sex" id="sex-input">
                    <option value="" hidden selected>Select Sex</option>
                    <option value="Male" {{ old('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
            <div class="email-input">
                <label for="email-input">
                    <i class="bi bi-envelope-fill"></i>
                </label>
                <input type="email" name="email" id="email-input" value="{{ old('email') }}" placeholder="Email">
            </div>
            <div class="campus-input">
                <label for="campus_id"><i class="bi bi-building"></i></label>
                <select name="campus_id" id="campus_id">
                    <option value="" hidden selected>-- Select Campus --</option>
                    @foreach($campuses as $campus)
                        <option value="{{ $campus->id }}" {{ old('campus_id') == $campus->id ? 'selected' : '' }}>
                            {{ $campus->campus_name }}
                        </option>
                    @endforeach
                </select><br><br>
            </div>
            <div class="college-input">
                <label for="college_id"><i class="bi bi-menu-button-wide"></i></label>
                <select name="college_id" id="college_id" disabled required>
                    <option value="" hidden selected>-- Select College --</option>
                    {{-- colleges will be populated by JS --}}
                </select><br><br>
            </div>
            <div class="role-input">
                <label for="user-role">
                    <i class="bi bi-person-vcard"></i>
                </label>
                <select name="user_role" id="user-role">
                    <option value="" hidden selected>-- Select Role --</option>
                    <option value="faculty" {{ old('user_role') == 'faculty' ? 'selected' : '' }}>Faculty</option>
                    <option value="coordinator" {{ old('user_role') == 'coordinator' ? 'selected' : '' }}>Coordinator</option>
                </select><br><br>
            </div>
            <div class="password-wrapper">
                <label for="password-input">
                    <i class="bi bi-lock-fill"></i>
                </label>
                <input type="password" name="password" id="password-input" placeholder="Password">
                <button type="button" class="toggle-password-btn" data-target="password-input">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <div class="password-wrapper">
                <label for="confirm-password-input">
                    <i class="bi bi-lock-fill"></i>
                </label>
                <input type="password" name="confirm_password" id="confirm-password-input" placeholder="Confirm Password">
                <button type="button" class="toggle-password-btn" data-target="confirm-password-input">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            {{-- 1. ADD RECAPTCHA DIV --}}
            <div style="display: flex; justify-content: center;">
                <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
            </div>


            <button id="register-button" class="register-button" type="submit">REGISTER</button>
        </form>
        <p class="text-muted mt-3" style="font-size:12px;">
                📧 After registering, please check your email for a verification link.
        </p>
        <p>Already have an account? <a href="{{ route('login') }}"  class="register-link">Log In here</a></p>
        
        {{-- FOR ERROR MESSAGE --}}
        <div id="error-popup" class="popup-overlay">
            <div class="popup-box">
                <button id="error-popup-close" class="popup-close">&times;</button>
                <p id="error-popup-content"></p>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
{{-- 2. ADD GOOGLE SCRIPT --}}
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
    window.colleges = @json($colleges);
    window.oldCampus = @json(old('campus_id'));
    window.oldCollege = @json(old('college_id'));
</script>
@endpush