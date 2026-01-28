@extends('layouts.app')

@section('title', 'Archived Audit Logs')

@section('content')
<x-back-button :href="route('management-policy')"/>

<div class="card border-danger d-flex justify-content-center align-items-center" style="min-height: 300px;">
    <div class="card-header bg-danger text-white">
        <h3 class="pending-text">Archived Audit Logs</h3>
    </div>
    
    <div class="card-body" style="width: 100%;">
        
        @if(empty($archives))
            <div class="text-center p-5">
                <i class="bi bi-archive" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No archived logs found. Logs are automatically archived annually.</p>
            </div>
        @else
            <p class="text-muted mb-3">
                These files contain older audit logs that have been removed from the live database. Logs are automatically archived annually.
            </p>

            <div class="table-responsive">
                <table class="table table-hover border">
                    <thead class="table-light">
                        <tr>
                            <th>Archive Filename</th>
                            <th>Date Archived</th>
                            <th>File Size</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archives as $file)
                            <tr>
                                <td class="align-middle">
                                    <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i>
                                    {{ $file['filename'] }}
                                </td>
                                <td class="align-middle">{{ $file['date'] }}</td>
                                <td class="align-middle">{{ $file['size'] }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.audit-logs.download-archive', $file['filename']) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection