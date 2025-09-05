@extends('layouts.admin.master')

@section('title')
    Dashboard
@endsection

@section('content')
    <div class="row gy-4">
        <div class="row">
            <div class="col-md-12">
                <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="javascript:void(0);"
                        ><i class="mdi mdi-account-outline mdi-20px me-1"></i>Account</a
                        >
                    </li>

                </ul>

                <div class="card mb-4">
                    <h4 class="card-header">Profile Details</h4>
                    <div class="card-body pt-2 mt-1">
                        <form action="{{route('admin.master.users.store')}}" method="post">
                            @csrf
                            @if (session('errors'))
                                <div class="alert alert-danger">
                                    {{session('errors')}}
                                </div>
                            @endif
                            <div class="row mt-2 gy-4">
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="hidden" id="editable" name="editable"
                                               value="{{($editable) ? 'true' : 'false'}}" placeholder="Name"/>
                                        <input class="form-control" type="text" id="name" name="name"
                                               value="{{($editable) ? $data->name : ''}}" placeholder="Name" autofocus/>
                                        <label for="firstName">Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="text" id="email" name="email"
                                               value="{{($editable) ? $data->email : ''}}" placeholder="Email"/>
                                        <label for="email">E-mail</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input type="password" class="form-control" id="password" name="password"
                                               value="" placeholder="Password"/>
                                        <label for="password">Password</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input type="password" class="form-control" id="re-password" name="re-password"
                                               value="" placeholder="Re Enter Password"/>
                                        <label for="re-password">Re-Type Password</label>
                                        <span id="password-tidak-sama" style="color: red; display:none">passwords are not the same</span>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <select class="form-select" id="gender" name="gender" aria-label="Gender">
                                            <option value="0">-- Select Gender --</option>
                                            <option value="L">Laki-Laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <select class="form-select" id="roles" name="roles" aria-label="Product">
                                            <option value="0">-- Select Roles --</option>
                                            <option value="Owner">Owner</option>
                                            <option value="Admin">Admin</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2 gy-4">
                                <div class="col-md-12">

                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary me-2"><span
                                        class="tf-icons mdi mdi-content-save-check me-1"></span>Save User
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {

            $('#re-password').change(function () {
                if($('#password').val() != $('#re-password').val()){
                    $('#password-tidak-sama').show();
                }else{
                    $('#password-tidak-sama').hide();
                }
            });

        });
    </script>
@endsection
