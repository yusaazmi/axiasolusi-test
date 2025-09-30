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
                <h1 class="display-5 fw-bold">Data Supplier</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSupplierModal">
                    + Create Supplier
                </button>
            </div>
    
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Supplier Name</th>
                        <th scope="col">Contact Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Address</th>
                        <th scope="col">Company Name</th>
                        <th scope="col">Total Product</th>
                        <th scope="col">Created By</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $key => $s)
                    <tr>
                        <th scope="row">{{$key + 1}}</th>
                        <td>{{$s->name}}</td>
                        <td>{{$s->contact_email}}</td>
                        <td>{{$s->phone}}</td>
                        <td>{{$s->address}}</td>
                        <td>{{$s->company_name}}</td>
                        <td>{{$s->products->count()}}</td>
                        <td>{{$s->creator->name}}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#updateModal{{$s->id}}">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{$s->id}}">
                                Delete
                            </button>
                        </td>
                        <!-- Modal -->
                        <div class="modal fade" id="deleteModal{{$s->id}}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Apakah Anda yakin ingin menghapus data kategori ini beserta produk yang terkait?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form id="deleteForm" method="POST" action="{{route('suppliers.destroy',$s->id)}}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal update -->
                        <div class="modal fade" id="updateModal{{$s->id}}" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="updateModalLabel">Edit Product Supplier</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{route('suppliers.update',$s->id)}}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-3">
                                                <label for="SupplierName" class="form-label">Supplier Name</label>
                                                <input type="text" class="form-control" id="SupplierName" name="name" value="{{$s->name}}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="ContactEmail" class="form-label">Contact Email</label>
                                                <input type="text" class="form-control" id="ContactEmail" name="contact_email" value="{{$s->contact_email}}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="Phone" class="form-label">Phone</label>
                                                <input type="text" class="form-control" id="Phone" name="phone" value="{{$s->phone}}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="CompanyName" class="form-label">Company Name</label>
                                                <input type="text" class="form-control" id="CompanyName" name="company_name" value="{{$s->company_name}}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="address" class="form-label">Address</label>
                                                <textarea class="form-control" id="address" name="address">{{$s->address}}</textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Save Supplier</button>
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

    {{ $suppliers->links() }}
    
    <!-- Modal Create Supplier -->
    <div class="modal fade" id="createSupplierModal" tabindex="-1" aria-labelledby="createSupplierModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createSupplierModalLabel">Create Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{route('suppliers.store')}}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="SupplierName" class="form-label">Supplier Name</label>
                            <input type="text" class="form-control" id="SupplierName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="ContactEmail" class="form-label">Contact Email</label>
                            <input type="email" class="form-control" id="ContactEmail" name="contact_email" required>
                        </div>
                        <div class="mb-3">
                            <label for="Phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="Phone" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Supplier</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection