@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 bg-dark text-white vh-100 p-3">
            <h4 class="mb-4 fw-bold">POS Dashboard</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('dashboard') }}" class="nav-link text-white">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('categories.index') }}" class="nav-link text-white">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('products.index') }}" class="nav-link text-white">
                        <i class="bi bi-box-seam"></i> Products
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h3 class="fw-bold">@yield('page-title')</h3>
            <div class="card shadow-sm border-0 mt-3">
                <div class="card-body">
                    @yield('dashboard-content')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
