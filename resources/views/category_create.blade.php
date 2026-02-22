@extends('dashboard')

@section('page-title', 'Add Category')

@section('dashboard-content')
<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label fw-bold">Category Name</label>
        <input type="text" name="name" id="name" class="form-control" placeholder="Enter category name" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label fw-bold">Description</label>
        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Enter category description"></textarea>
    </div>

    <button type="submit" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Save Category
    </button>

    <!-- Back to Categories Button -->
    <a href="{{ route('categories.index') }}" class="btn btn-secondary ms-2">
        <i class="bi bi-arrow-left"></i> Back to Categories
    </a>
</form>
@endsection
