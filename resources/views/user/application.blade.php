@extends('frontend.master')

@section('content')
<style>
    /* Page header */
    .page-header {
        background-color: #D689FF;
        color: #fff;
        padding: 20px 0;
        text-align: center;
        font-size: 1.8rem;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        border-radius: 0 0 15px 15px;
    }

    table {
        width: 90%;
        margin: 30px auto;
        border-collapse: collapse;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    thead {
        background-color: #C0C0C0; /* theme color */
        color: white;
    }

    thead th {
        padding: 14px;
        text-align: left;
        font-size: 15px;
    }

    tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #444;
    }

    tbody tr:hover {
        background-color: #f9f0ff; /* light purple hover */
    }

    /* Status badges */
    .status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 13px;
        color: white;
        font-weight: bold;
    }

    .status.pending {
        background-color: #F4A261; /* orange */
    }

    .status.accepted {
        background-color: #77ba87; /* green */
    }

    .no-modules {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        min-height: 300px; 
        background: #f9f9f9;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .no-modules h1 {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #333;
    }

    .no-modules p {
        font-size: 18px;
        color: #666;
    }
    .pagination {
        margin-top: 20px;
    }

    /* Pagination links */
    .pagination .page-link {
        color: #D689FF;
        border-radius: 8px;
        margin: 0 3px;
        border: 1px solid #D689FF;
        transition: all 0.3s ease;
    }

    /* Hover effect */
    .pagination .page-link:hover {
        background-color: #D689FF;
        color: #fff;
    }

    /* Active page */
    .pagination .active .page-link {
        background-color: #D689FF;
        border-color: #D689FF;
        color: #fff;
        font-weight: bold;
    }

    /* Disabled (Previous/Next when not available) */
    .pagination .disabled .page-link {
        color: #ccc;
        border-color: #ddd;
    }
</style>

<!-- Page Header -->
<div class="page-header">
    My Applications
</div>

@if($module_requests->isNotEmpty())
<table>
    <thead>
        <tr>
            <th>Module</th>
            <th>Professor</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($module_requests as $request)
        <tr>
            <td>{{ $request->module->name }}</td>
            <td>{{ $request->module->professor->name }}</td>
            <td>
                <span class="status {{ strtolower($request->status) }}">
                    {{ ucfirst($request->status) }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="d-flex justify-content-center mt-4">
    {{ $module_requests->links('pagination::bootstrap-5') }}
</div>
@else
<div class="col-12">
    <div class="no-modules">
        <h1>You haven't applied for any module yet</h1>
        <p>Please apply for our modules</p>
    </div>
</div>
@endif
@endsection
