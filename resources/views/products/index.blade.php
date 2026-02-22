@extends('dashboard')

@section('page-title', 'Products')

@section('dashboard-content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Search bar -->
<form method="GET" action="{{ route('products.index') }}" class="d-flex mb-3">
    <input type="text" name="search" class="form-control me-2" placeholder="Search products..." value="{{ request('search') }}">
    <button class="btn btn-primary">Search</button>
</form>

<!-- Add Product Button -->
<div class="mb-3">
    <a href="{{ route('products.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Add Product
    </a>
</div>

<!-- Products Table -->
<table class="table table-striped table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category_name }}</td>
            <td>${{ number_format($p->price, 2) }}</td>
            <td>{{ $p->stock }}</td>
            <td>{{ \Carbon\Carbon::parse($p->created_at)->format('M d, Y') }}</td>
            <td>
                <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination -->
<div class="mt-3">
    {{ $products->links('pagination::bootstrap-5') }}
</div>
@endsection
