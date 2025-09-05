@extends('layouts.admin.master')

@section('title', 'Kategori Produk')

@section('content')
<div class="row gy-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">List Category</h5>
                <a href="{{route('admin.master.category.add')}}" class="btn btn-primary">
                    <span class="tf-icons mdi mdi-account-plus-outline me-1"></span>Add Category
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
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $category)
                            <tr>
                                <td>{{ $category->code }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->status == 1 ? 'Active' : 'Inactive' }}</td>
                                <td>
                                <a href="{{route('admin.master.category.edit', ['id'=>$category->id])}}"
                                    class="btn btn-warning"><i class="mdi mdi-file-edit-outline"></i></a>
                                <a href="{{route('admin.master.category.delete', ['id'=>$category->id])}}"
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
@endsection
