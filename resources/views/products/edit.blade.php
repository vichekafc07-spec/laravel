@extends('dashboard')

@section('page-title', 'Edit Product')

@section('dashboard-content')
<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label fw-bold">Product Name</label>
        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Category</label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ $product->category_id == $c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Stock</label>
        <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Update Product
    </button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">
        <i class="bi bi-arrow-left"></i> Back to Products
    </a>
</form>
@endsection
