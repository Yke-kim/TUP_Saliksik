@extends('layouts.app')

@section('title', 'User Management')

@section('content')

<x-flash-message key="success" :show-errors="true" />
<x-flash-message key="error" :show-errors="false" />

@if($admin->user_role === 'admin')
    <x-back-button :href="route('urds-dashboard')"/>
@elseif($admin->user_role === 'coordinator')
    <x-back-button :href="route('coordinator-dashboard')"/>
@endif

<div id="panelist_section_register" class="card border-danger d-flex justify-content-center align-items-center" style="min-height: 300px;">
    <div class="card-header bg-danger text-white">
        @if($admin->user_role === 'admin')
            <h3 class="pending-text">User Accounts in {{ $admin->campus->campus_name }}</h3>
        @elseif($admin->user_role === 'coordinator')
            <h3 class="pending-text">Faculty Accounts in {{ $admin->college->college_name }}</h3>
        @endif
    </div>

    <div class="search-dropdown-logged mb-3 d-flex flex-wrap justify-content-between align-items-center w-100 px-3 gap-2">
        @if($admin->user_role === 'admin')
            <button class="btn btn-outline-danger form-btn" id="editFormBtnReg">
            Create New Admin Account
            </button>
        @endif

        <input type="search" id="search-bar-user" class="form-control w-100" placeholder="Search by name, email, or college">

        @if($admin->user_role === 'admin')
            <select id="filter-role" class="form-select w-auto">
                <option value="" selected>Filter by Role</option>
                <option value="admin">Admin</option>
                <option value="coordinator">Coordinator</option>
                <option value="faculty">Faculty</option>
            </select>
        @endif

        <select id="filter-status" class="form-select w-auto">
            <option value="" selected>Filter by Status</option>
            <option value="active">Active</option>
            <option value="deactivated">Deactivated</option>
        </select>
    </div>
    
    <div class="card-body text-center">
        <div class="table-responsive">
            <table border="1" cellpadding="8" class="w-full border-collapse">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>College/Department</th>
                        <th>Role</th>
                        <th>Verified</th>
                        <th>Active</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                {{-- Added ID for targeting --}}
                <tbody id="users-table-body" data-paginate="true" data-rows-per-page="10">
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->first_name }} {{ $user->last_name }} {{ $user->suffix }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->college ? $user->college->college_name : 'N/A' }}</td>
                        <td>{{ ucfirst($user->user_role) }}</td>
                        <td style="color: {{ $user->is_user_verified ? 'green' : 'red' }};" >
                            {{ $user->is_user_verified ? 'Verified' : 'Not Verified' }}
                        </td>
                        {{-- Data attributes for filtering --}}
                        <td style="color: {{ $user->active ? 'green' : 'red' }};" data-status="{{ $user->active ? 'active' : 'deactivated' }}">
                            {{ $user->active ? 'Active' : 'Deactivated' }}
                        </td>
                        <td class="text-center"> 
                            @if($admin->user_role === 'admin')
                                {{-- Flex Container: Forces children to sit in a row --}}
                                <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">

                                    {{-- Second Button --}}
                                    <button type="button" class="btn btn-danger"
                                        onclick="window.location.href='{{ route('urds.view.user.account', $user->slug) }}'">
                                        View
                                    </button>
                                    
                                </div>
                            @else
                                <button type="button" class="btn btn-danger"
                                    onclick="window.location.href='{{ route('coordinator.view.user.account', $user->slug) }}'">
                                    View
                                </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{-- Pagination Container --}}
        <div class="pagination" id="pagination"></div>
    </div>
</div>

{{-- RESEARCH FORM SECTION (Initially hidden) --}}
    <div id="research_form_register" class="form-section" style="display: none;">
        <div class="wrapper" id="register-wrapper">
            <h1>Create New Admin</h1>
            <p id="error-message"></p>
            <form id="form" action="{{ route('register')}}" method="POST">
                @csrf   
                <div>
                    <label for="firstname-input">
                        <i class="bi bi-person-fill"></i>
                    </label>
                    <input type="text" name="first_name" id="firstname-input" value="{{ old('first_name') }}" placeholder="First Name" >
                    <input type="text" name="middle_name" id="middlename-input" value="{{ old('middle_name') }}" placeholder="Middle Name(opt)">
                    <input type="text" name="last_name" id="lastname-input" value="{{ old('last_name') }}" placeholder="Last Name" >
                </div> 
                <div>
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
                        <option value="{{ $admin->campus_id }}" selected>{{ $admin->campus->campus_name }}</option>
                    </select><br><br>
                </div>
                <div class="role-input">
                    <label for="user-role">
                        <i class="bi bi-person-vcard"></i>
                    </label>
                    <select name="user_role" id="user-role">
                        <option value="admin" selected>Admin</option>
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
                <button id="register-button" type="submit">Create New Admin Account</button>
            </form>
            <p class="text-muted mt-3" style="font-size:14px;">
                    📧 After registering a new admin, remind them to check their email for a verification link and give their credentials.
            </p>
        </div>

        {{-- FOR ERROR MESSAGE --}}
        <div id="error-popup" class="popup-overlay">
            <div class="popup-box">
                <button id="error-popup-close" class="popup-close">&times;</button>
                <p id="error-popup-content"></p>
            </div>
        </div>
    </div>

@endsection