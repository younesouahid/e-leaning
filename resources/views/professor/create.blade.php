@extends('frontend2.master')

<style>
    .forme{
        width: 600px;
    }
</style>


@section('content')
<form method="POST" action="{{route('professor.store')}}" enctype="multipart/form-data" class="p-4 bg-white shadow-sm rounded forme" style="max-width: 600px; margin: auto;">
    @csrf
    
    <!-- Student name -->
    <div class="form-group mb-3">
        <label for="name" class="form-label fw-bold">Professor Name:</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-control @error('name') is-invalid @enderror" placeholder="Enter professor name">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="form-group mb-3">
        <label for="email" class="form-label fw-bold">Email:</label>
        <input type="text" id="email" name="email" value="{{ old('email') }}" required class="form-control @error('email') is-invalid @enderror" placeholder="Enter email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
<div class="form-group mb-3">
    <label for="password" class="form-label fw-bold">Password:</label>
    <input type="password" id="password" name="password" required
        class="form-control @error('password') is-invalid @enderror" placeholder="Enter password">
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Confirm Password -->
<div class="form-group mb-3">
    <label for="password_confirmation" class="form-label fw-bold">Confirm Password:</label>
    <input type="password" id="password_confirmation" name="password_confirmation" required
        class="form-control" placeholder="Confirm password">
</div>
    <button type="submit" class="btn btn-primary">Create Professor</button>
</form>
@endsection
