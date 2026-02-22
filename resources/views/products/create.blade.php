@extends('dashboard')

@section('page-title', 'Add Product')

@section('dashboard-content')
<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-bold">Product Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Category</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Select Category --</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Stock</label>
        <input type="number" name="stock" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Save Product</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Back to Products</a>
</form>
@endsection
