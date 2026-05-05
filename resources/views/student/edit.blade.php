@extends('frontend2.master')

<style>
    .forme{
        width: 600px;
    }
</style>


@section('content')
<form method="POST" action="{{ route('student.update', $student->id) }}" enctype="multipart/form-data" class="p-4 bg-white shadow-sm rounded forme" style="max-width: 600px; margin: auto;">
    @csrf
    @method('PUT') <!-- Use PUT or PATCH for update -->

    <!-- Student name -->
    <div class="form-group mb-3">
        <label for="name" class="form-label fw-bold">Student Name:</label>
        <input type="text" id="name" name="name" 
               value="{{ old('name', $student->name) }}" 
               required class="form-control @error('name') is-invalid @enderror" 
               placeholder="Enter student name">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="form-group mb-3">
        <label for="email" class="form-label fw-bold">Email:</label>
        <input type="text" id="email" name="email" 
               value="{{ old('email', $student->email) }}" 
               required class="form-control @error('email') is-invalid @enderror" 
               placeholder="Enter email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="form-group mb-3">
        <label for="password" class="form-label fw-bold">Password (leave blank if unchanged):</label>
        <input type="password" id="password" name="password" 
               class="form-control @error('password') is-invalid @enderror" 
               placeholder="Enter new password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div class="form-group mb-3">
        <label for="password_confirmation" class="form-label fw-bold">Confirm Password:</label>
        <input type="password" id="password_confirmation" name="password_confirmation" 
               class="form-control" placeholder="Confirm new password">
    </div>

    <button type="submit" class="btn btn-primary">Update Student</button>
</form>
@endsection
