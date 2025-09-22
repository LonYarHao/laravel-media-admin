@extends('admin.layouts.app')

@section('content')
    <div class="col-8 offset-3 mt-5">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header p-2">
                    <legend class="text-center">Change Password</legend>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        @if (Session::has('Failed'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ Session::get('Failed') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif


                        <div class="active tab-pane" id="activity">
                            <form class="form-horizontal" method="POST" action="{{ route('admin#ChangeNewPassword') }}">
                                @csrf
                                <div class="form-group row">
                                    <label for="name" class="col-3 col-form-label">Old Password</label>
                                    <div class="col-6">
                                        <input type="password" class="form-control" name="oldPassword" value=""
                                            placeholder="Enter Old Password">
                                        @error('oldPassword')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="email" class="col-3 col-form-label">New Password</label>
                                    <div class="col-6">
                                        <input type="password" class="form-control" name="newPassword" value=""
                                            placeholder="Enter New Password">
                                        @error('newPassword')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="phone" class="col-3 col-form-label">Confirm New Password</label>
                                    <div class="col-6">
                                        <input type="password" class="form-control" name="confirmPassword" value=""
                                            placeholder="Enter confirm Password...">
                                        @error('confirmPassword')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="offset-sm-2 col-sm-10">
                                        <button type="submit" class="btn bg-dark text-white">Change Password</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
