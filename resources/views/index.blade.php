@extends('layouts.newapp')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Card Total Produk -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Produk</h5>
                <p class="display-6 fw-bold">{{ $totalProducts ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Card Total Penjualan -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Penjualan</h5>
                <p class="display-6 fw-bold">{{ $totalSales ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endsection