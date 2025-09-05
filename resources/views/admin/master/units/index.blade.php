@extends('layouts.admin.master')

@section('title')
    List Units
@endsection

@section('content')
@section('content')
<div class="row gy-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">List Unit</h5>
                <a href="{{route('admin.master.units.add')}}" class="btn btn-primary">
                    <span class="tf-icons mdi mdi-account-plus-outline me-1"></span>Add Unit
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
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $unit)
                                <tr>
                                    <td>{{ $unit->code }}</td>
                                    <td>{{ $unit->name }}</td>
                                    <td>{{ $unit->status == 1 ? 'Active' : 'Inactive' }}</td>
                                    <td>
                                        <a href="{{ route('admin.master.units.edit', ['id' => $unit->id]) }}"
                                           class="btn btn-warning">
                                            <i class="mdi mdi-file-edit-outline"></i>
                                        </a>
                                        <a href="{{ route('admin.master.units.delete', ['id' => $unit->id]) }}"
                                           class="btn btn-danger">
                                            <i class="mdi mdi-trash-can-outline"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Data unit tidak ditemukan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
