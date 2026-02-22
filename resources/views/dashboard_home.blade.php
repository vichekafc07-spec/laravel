@extends('dashboard')

@section('page-title', 'Dashboard Overview')

@section('dashboard-content')
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <h5 class="fw-bold">Total Categories</h5>
                <p class="display-6 text-primary">{{ $totalCategories }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <h5 class="fw-bold">Total Products</h5>
                <p class="display-6 text-success">{{ $totalProducts }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
