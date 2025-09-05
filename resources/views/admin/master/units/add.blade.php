@extends('layouts.admin.master')
@section('title')
    Dashboard
@endsection
@section('content')
    <div class="row gy-4">
        <div class="row">
            <div class="card mb-4">
                <h4 class="card-header">Units</h4>
                <div class="card-body pt-2 mt-1">
                <form action="{{ route('admin.master.units.store') }}" method="post">
    @csrf

    <input type="hidden" name="editable" value="{{ $editable ? 'true' : 'false' }}">
    @if($editable)
        <input type="hidden" name="id" value="{{ $data->id }}">
    @endif

    <div class="form-group mb-3">
        <label for="code">Kode Unit</label>
        <input type="text" name="code" id="code"
               value="{{ $editable ? $data->code : '' }}"
               class="form-control" placeholder="Contoh: PCS, KRT, RCG" required>
    </div>

    <div class="form-group mb-3">
        <label for="name">Nama Unit</label>
        <input type="text" name="name" id="name"
               value="{{ $editable ? $data->name : '' }}"
               class="form-control" placeholder="Contoh: Pieces, Karton, Renceng" required>
    </div>

    <div class="form-group mb-3">
        <label for="status">Status</label>
        <select name="status" id="status" class="form-control" required>
            <option value="Active" {{ $editable && $data->status == 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ $editable && $data->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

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
@endsection
