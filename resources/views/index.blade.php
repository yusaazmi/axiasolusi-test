@extends('layouts.newapp')

@section('title', 'Dashboard')

@section('content')
@guest
<div class="alert alert-info" role="alert">
    Harap <a href="{{ route('login') }}" class="alert-link">login</a> untuk mengakses semua fitur.
</div>
@endguest
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Produk</h5>
                <p class="display-6 fw-bold">{{ $totalProducts ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Penjualan</h5>
                <p class="display-6 fw-bold">{{ $totalSales ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Income Bulan ini</h5>
                <p class="display-6 fw-bold">Rp{{ number_format($totalIncomeMonth) ?? 0 }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Supplier</h5>
                <p class="display-6 fw-bold">{{ $totalSuppliers ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endsection