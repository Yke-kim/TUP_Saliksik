@extends('layouts.app')

@section('title', 'Pending User for Verification')

@section('content')
@csrf    
@if(auth()->check())
    @if(auth()->user()->user_role === 'admin')
        <x-back-button :href="route('urds-dashboard')"/>
    @elseif(auth()->user()->user_role === 'coordinator')
        <x-back-button :href="route('coordinator-dashboard')"/>
    @endif
@endif

<div class="card border-danger d-flex justify-content-center align-items-center" id="pending-verification-card" style="min-height: 300px;">
    <div class="card-header bg-danger text-white" >
        <h3 class="pending-text">Pending User for Verification</h3>
    </div>
    
    <div class="card-body text-center">
        @if($users->isEmpty())
            <p class="text-center">🎉 All users have been verified!</p>
        @else
            <div class="table-responsive">
                <table border="1" cellpadding="8" class="w-full border-collapse">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Campus</th>
                            <th>College</th>
                            <th>Role</th>
                            <th>Registered At</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    {{-- Added ID for Pagination --}}
                    <tbody id="pending-table-body">
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->campus ? $user->campus->campus_name : 'N/A' }}</td>
                            <td>{{ $user->college ? $user->college->college_name : 'N/A' }}</td>
                            <td>{{ $user->user_role }}</td>
                            <td>{{ $user->created_at->format('F d, Y') }}</td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('users.verify', $user->id) }}" class="btn-approve-form">
                                    @csrf
                                    <button type="submit" class="btn-verify">VERIFY</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination" id="pagination"></div>
        @endif
    </div>
</div>
@endsection