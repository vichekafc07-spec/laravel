@extends('dashboard')

@section('page-title', 'Edit Category')

@section('dashboard-content')
<form action="{{ route('categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label fw-bold">Category Name</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ $category->name }}" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label fw-bold">Description</label>
        <textarea name="description" id="description" class="form-control" rows="3">{{ $category->description }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Update Category
    </button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary ms-2">
        <i class="bi bi-arrow-left"></i> Back to Categories
    </a>
</form>
@endsection
