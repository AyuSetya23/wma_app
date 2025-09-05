@extends('layouts.admin.master')

@section('title')
    Dashboard
@endsection

@section('content')
    <div class="row gy-4">
        <div class="row">
        <div class="card mb-4">
                    <h4 class="card-header">Category</h4>
                    <div class="card-body pt-2 mt-1">
                        <form action="{{route('admin.master.category.store')}}" method="post">
                            @csrf
                            @if (session('errors'))
                                <div class="alert alert-danger">
                                    {{session('errors')}}
                                </div>
                            @endif
            <!-- Category Code (Auto-generated) -->
            <div class="mb-3">
            <input class="form-control" type="hidden" id="editable" name="editable"
                                               value="{{($editable) ? 'true' : 'false'}}" placeholder="Name"/>
                        <label class="form-label">Category Code</label>
                        <input type="text" value="{{($editable) ? $data->code : ''}}" name="code" class="form-control" required>
                    </div>
                    <input class="form-control" type="hidden" id="id" name="id"
                                               value="{{($editable) ? $data->id : ''}}" placeholder="Name"/>
            <!-- Category Name -->
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" class="form-control" name="name" value="{{($editable) ? $data->name : ''}}" required>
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
@endsection
