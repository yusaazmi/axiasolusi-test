@extends('layouts.newapp')
@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            @if (session('success'))
                <div class="alert alert-success" role="alert"> 
                    {{ session('success') }}
                </div>
            @endif
            @error (session('error'))
                <div class="alert alert-danger" role="alert"> 
                    {{ $message }}
                </div>
            @enderror
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="display-5 fw-bold">Data Report Transaction</h1>
            </div>
            <!-- Filter Form -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('transactions.report') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" id="start_date" name="start_date" class="form-control"
                                value="{{ request('start_date') }}">
                        </div>

                        <div class="col-md-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" id="end_date" name="end_date" class="form-control"
                                value="{{ request('end_date') }}">
                        </div>

                        <div class="col-md-3">
                            <label for="supplier_id" class="form-label">Supplier</label>
                            <select id="supplier_id" name="supplier_id" class="form-select">
                                <option value="">-- All Suppliers --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Filter</button>
                            <a href="{{ route('transactions.report') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
    
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Transaction Date</th>
                        <th scope="col">Product</th>
                        <th scope="col">Supplier</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Total Price</th>
                        <th scope="col">Created By</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $key => $t)
                    <tr>
                        <th scope="row">{{$key + 1}}</th>
                        <td>{{ date('d-m-Y', strtotime($t->transaction_date)) }}</td>
                        <td>{{$t->product->name}}</td>
                        <td>{{$t->product->supplier->name}}</td>
                        <td>{{$t->quantity}}</td>
                        <td>Rp{{number_format($t->quantity * $t->product->price)}}</td>
                        <td>{{$t->creator->name}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{ $transactions->withQueryString()->links()}}
@endsection