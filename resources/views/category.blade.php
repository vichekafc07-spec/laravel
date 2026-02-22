@extends('dashboard')

@section('page-title', 'Categories')

@section('dashboard-content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Search bar -->
<form method="GET" action="{{ route('categories.index') }}" class="d-flex mb-3">
    <input type="text" name="search"
           class="form-control me-2 rounded-pill shadow-sm"
           placeholder="Search categories..."
           value="{{ request('search') }}">
    <button class="btn btn-primary rounded-pill shadow-sm">
        <i class="bi bi-search"></i> Search
    </button>
</form>

<!-- Add Category Button -->
<div class="mb-3">
    <a href="{{ route('categories.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Add Category
    </a>
</div>

<!-- Categories Table -->
<table class="table table-striped table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($cate as $c)
        <tr>
            <td>{{ $c->id }}</td>
            <td class="fw-bold text-primary">{{ $c->name }}</td>
            <td>{{ $c->description }}</td>
            <td>{{ \Carbon\Carbon::parse($c->created_at)->format('M d, Y') }}</td>
            <td>
                <a href="{{ route('categories.edit', $c->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('categories.destroy', $c->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this category?')">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination links -->
<div class="mt-3">
    {{ $cate->links('pagination::bootstrap-5') }}
</div>
@endsection
