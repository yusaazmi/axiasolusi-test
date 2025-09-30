@extends('layouts.newapp')
@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            @if (session('success'))
                <div class="alert alert-success" role="alert"> 
                    {{ session('success') }}
                </div>
            @elseif(session('error'))
                <div class="alert alert-success" role="alert"> 
                    {{ session('error') }}
                </div>
            @endif
            @error (session('error'))
                <div class="alert alert-danger" role="alert"> 
                    {{ $message }}
                </div>
            @enderror
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="display-5 fw-bold">Data Transaction</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTransactionModal">
                    + Create Transaction
                </button>
            </div>
    
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Product</th>
                        <th scope="col">Supplier</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Total Price</th>
                        <th scope="col">Transaction Date</th>
                        <th scope="col">Created By</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $key => $t)
                    <tr>
                        <th scope="row">{{$key + 1}}</th>
                        <td>{{$t->product->name}}</td>
                        <td>{{$t->product->supplier->name}}</td>
                        <td>{{$t->quantity}}</td>
                        <td>Rp{{number_format($t->quantity * $t->product->price)}}</td>
                        <td>{{$t->transaction_date}}</td>
                        <td>{{$t->creator->name}}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#updateModal{{$t->id}}">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{$t->id}}">
                                Delete
                            </button>
                        </td>
                        <!-- Modal -->
                        <div class="modal fade" id="deleteModal{{$t->id}}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Apakah Anda yakin ingin menghapus data transaksi ini?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form id="deleteForm" method="POST" action="{{route('transactions.destroy',$t->id)}}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal update -->
                        <div class="modal fade" id="updateModal{{$t->id}}" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="updateModalLabel">Edit Product Transaction</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{route('transactions.update',$t->id)}}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-3">
                                                <label for="product" class="form-label">Product</label>
                                                <select class="form-select" id="product" name="product_id" required>
                                                    @foreach ($products as $p)
                                                        <option value="{{$p->id}}" @if($p->id == $t->product_id) selected @endif
                                                        >{{$p->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="quantity" class="form-label">Quantity</label>
                                                <input type="number" class="form-control" id="quantity" name="quantity" value="{{$t->quantity}}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="transaction_date" class="form-label">transaction_date</label>
                                                <input type="date" class="form-control" id="transaction_date" name="transaction_date" value="{{$t->transaction_date}}" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Save Transaction</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{ $transactions->links() }}
    
    <!-- Modal Create Transaction -->
    <div class="modal fade" id="createTransactionModal" tabindex="-1" aria-labelledby="createTransactionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createTransactionModalLabel">Create Transaction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{route('transactions.store')}}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="productName" class="form-label">Product</label>
                            <select class="form-select" id="productName" name="product_id" required>
                                <option value="" selected disabled>Pilih Produk</option>
                                @foreach ($products as $p)
                                    <option value="{{$p->id}}">{{$p->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" required>
                        </div>
                        <div class="mb-3">
                            <label for="transaction_date" class="form-label">Transaction date</label>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Transaction</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection