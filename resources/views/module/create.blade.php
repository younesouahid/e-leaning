@extends('frontend2.master')

<style>
    .forme{
        width: 600px;
    }
</style>


@section('content')
<form method="POST" action="{{ route('module.store') }}" enctype="multipart/form-data" class="p-4 bg-white shadow-sm rounded forme" style="max-width: 600px; margin: auto;">
    @csrf
    
    <!-- Module Name -->
    <div class="form-group mb-3">
        <label for="name" class="form-label fw-bold">Module Name:</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-control @error('name') is-invalid @enderror" placeholder="Enter module name">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Description -->
    <div class="form-group mb-3">
        <label for="description" class="form-label fw-bold">Description:</label>
        <textarea id="description" name="description" required class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Enter module description">{{ old('description') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Image -->
    <div class="form-group mb-4">
        <label for="image" class="form-label fw-bold">Module Image:</label>
        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Category -->
    <div class="form-group mb-3">
        <label for="category" class="form-label fw-bold">Category:</label>
        <input type="text" id="category" name="category" value="{{ old('category') }}" required class="form-control @error('category') is-invalid @enderror" placeholder="Enter module category">
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Price -->
    <div class="form-group mb-3">
        <label for="price" class="form-label fw-bold">Price (MAD):</label>
        <input type="number" id="price" name="price" value="{{ old('price') }}" required min="0" step="0.01" class="form-control @error('price') is-invalid @enderror" placeholder="Enter module price">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Create Module</button>
</form>
@endsection
