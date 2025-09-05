@extends('layouts.admin.master')

@section('title', 'Dashboard')

@section('content')
<div class="row gy-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">List Product</h5>
                <a href="{{route('admin.master.products.add')}}" class="btn btn-primary">
                    <span class="tf-icons mdi mdi-account-plus-outline me-1"></span>Add Products
                </a>
            </div>
            <div class="card-body">
                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session('errors'))
                    <div class="alert alert-danger">
                        {!! session('errors')->first() !!}
                    </div>
                @endif
                <form role="form" autocomplete="off" method="GET" action="{{ route('admin.master.products.index') }}">
                    <div class="row align-items-center mb-3">
                        <label class="col-sm-2 col-form-label" for="category_code">Category</label>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <select class="form-select" id="category_code" name="category_code" aria-label="Category">
                                    <option value="0">-- Select Category --</option>
                                    @foreach($category as $item)
                                        <option value="{{ $item->code }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>

                                <button type="submit" class="btn btn-primary" >
                                    <span class="tf-icons mdi mdi-magnify me-1"></span>Search
                                </button>
                                <a href="{{route('admin.master.products.index')}}" class="btn btn-primary">
                                    <span class="tf-icons mdi mdi-account-plus-outline me-1"></span>Clear
                                </a>
                        </div>
                    </div>
                </form>
                
    <div id="show_category_stock"></div>
</div>

                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Unit Code</th>
                                <th>Category Code</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($data as $item)
                            <tr>
                                <td>{{ $item->code }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->unit_code }}</td>
                                <td>{{ $item->category_code }}</td>
                                <td>{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->status ? 'Active' : 'Inactive' }}</td>
                                <td>
                                    <a href="{{route('admin.master.products.edit', ['id'=>$item->id])}}"
                                       class="btn btn-warning"><i class="mdi mdi-file-edit-outline"></i></a>
                                    <a href="{{route('admin.master.products.delete', ['id'=>$item->id])}}"
                                       class="btn btn-danger"><i class="mdi mdi-trash-can-outline"></i></a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    @if($data->isEmpty())
                        <p class="text-center">Data kategori tidak ditemukan</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function() {
    $('#fetch_stock').on('click', function() {
        let category_code = $('#category_code').val(); // ini harus ID / kode kategori

        $.ajax({
            url: "{{ route('admin.master.products.byCategory') }}",
            type: "GET",
            data: { category: category_code }, // kirim angka (contoh: 10001)
            success: function(response) {
                // $('#show_category_stock').html(response);
            },
            error: function() {
                // $('#show_category_stock').html('<p class="text-danger">Gagal mengambil data produk</p>');
            }
        });
    });
});
</script>

@endsection

