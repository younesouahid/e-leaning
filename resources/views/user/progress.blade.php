@extends('frontend.master')

@section('content')

<style>
    /* Page background */
    body {
        background: linear-gradient(120deg, #f5e3ff, #ffffff);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        margin: 0;
        padding: 0;
    }

    /* Header */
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

    /* Container for modules */
    .modules-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        padding: 0 20px 40px 20px;
    }

    /* Each module card */
    .module-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        width: 280px;
        padding: 20px;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .module-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    /* Module image */
    .module-card img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 15px;
    }

    /* Module title */
    .module-card h3 {
    font-size: 1.3rem;
    color: #4a4a4a;
    margin-bottom: 5px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.module-card h3:hover {
    color: #D689FF;
    transform: scale(1.05);
}

    /* Professor name */
    .module-card p.professor {
        font-size: 0.95rem;
        color: #888;
        margin-bottom: 15px;
    }

    /* Progress Bar */
    .progress-wrapper {
        margin-top: 10px;
    }

    .progress-bar-container {
        background: #f0e5ff;
        border-radius: 10px;
        overflow: hidden;
        height: 12px;
    }

    .progress-bar {
        height: 12px;
        background: linear-gradient(90deg, #D689FF, #9b59b6);
        border-radius: 10px;
        transition: width 0.5s ease-in-out;
    }

    .progress-wrapper p.progress-text {
        font-size: 0.85rem;
        color: #555;
        margin-top: 5px;
        text-align: right;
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
    My Progresses
</div>

<!-- Modules Container -->
<div class="modules-container">
    @foreach($module_requests as $request)
        @php
            $module = $request->module;
        @endphp
        <div class="module-card">
            <img src="{{ asset('storage/' . $module->image) }}" alt="{{ $module->name }}">
            <a href="{{route('module.courses', $module->id)}}"><h3>{{ $module->name }}</h3></a>
            <p class="professor">{{ $module->professor->name }}</p>

            <!-- Progress Bar -->
            <div class="progress-wrapper">
                <div class="progress-bar-container">
                    <div class="progress-bar" style="width: {{ auth()->user()->moduleProgress($module) }}%;"></div>
                </div>
                <p class="progress-text">Progress: {{ auth()->user()->moduleProgress($module) }}%</p>
            </div>
        </div>
    @endforeach

      
</div>
<div class="d-flex justify-content-center mt-4">
    {{ $module_requests->links('pagination::bootstrap-5') }}
</div>

@endsection
