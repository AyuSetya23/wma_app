@extends('layouts.admin.master')

@section('title')
    Dashboard
@endsection

@section('content')
    <div class="row gy-4">
        <div class="row">
            <div class="card mb-4">
                <h4 class="card-header">Product</h4>
                <div class="card-body pt-2 mt-1">
                    <form action="{{ route('admin.master.products.store') }}" method="post">
                        @csrf
                        @if (session('errors'))
                            <div class="alert alert-danger">
                                {{ session('errors') }}
                            </div>
                        @endif
                        
                        <!-- Product Code -->
                        <div class="mb-3">
                            <label class="form-label">Product Code</label>
                            <input type="text" value="{{ $editable ? $data->code : '' }}" name="code" class="form-control" required>
                            <input class="form-control" type="hidden" id="id" name="id"
                                               value="{{($editable) ? $data->id : ''}}" placeholder="Name"/>
                            <input class="form-control" type="hidden" id="editable" name="editable"
                                               value="{{($editable) ? 'true' : 'false'}}" placeholder="Name"/>
                        </div>
                        
                        <!-- Product Name -->
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $editable ? $data->name : '' }}" required>
                        </div>
                        
                        <!-- Unit Code -->
                        <div class="mb-3">
                            <label class="form-label">Unit Code</label>
                            <select class="form-select" id="unit_code" name="unit_code" aria-label="Unit">
                            <option value="0">-- Select Unit --</option>
                            @foreach($units as $item)
                                <option value="{{$item->code}}"> {{$item->name}}</option>
                            @endforeach
                        </select>
                        </div>
                        
                        <!-- Category Code -->
                        <div class="mb-3">
                            <label class="form-label">Category Code</label>
                            <select class="form-select" id="category_code" name="category_code" aria-label="Category">
                            <option value="0">-- Select Category --</option>
                            @foreach($category as $item)
                                <option value="{{$item->code}}" {{($editable) ? ($data->category_code == $item->code) ? 'selected' : '' :'' }} > {{$item->name}}</option>
                            @endforeach
                        </select>
                        </div>
                        
                        <!-- Price -->
                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" class="form-control" name="price" value="{{ $editable ? $data->price : '' }}" required>
                        </div>
            
                        <!-- Buttons -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">
                                <span class="tf-icons mdi mdi-content-save-check me-1"></span>
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
