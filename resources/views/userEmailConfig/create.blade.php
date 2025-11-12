@extends('layouts.master')
@section('title', 'Email Configuration')
@section('style')
{{-- <style>
.card {
    margin: 5%;
    float: none;
    margin-bottom: 10px;
}
</style> --}}
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Email Configuration</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="{{ route('user-email-config.index') }}">Email Configuration</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
    <div class="container-fluid px-2" >
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-info card-outline border-bottom"><h5>Add Email Configuration Details</h5></div>

                    <div class="card-body">
                        <form action="{{route('user-email-config.store')}}" method="post">
                             @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="role">For User</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                               {!! Form::select('user', [''=>'User Name'], null, ['class'=>'form-control search-user','id'=>'search-user']) !!}
                                                    @if ($errors->has('user'))
                                                    <p class="text-danger">{{ $errors->first('user') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">User Name</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="User Email id " name="email" class="form-control" value="{{ old('email') }}">
                                                    @if ($errors->has('email')) <p class="text-danger">{{ $errors->first('email') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Password</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="Password" name="password" class="form-control" value="{{ old('password') }}">
                                                    @if ($errors->has('password'))  <p class="text-danger">{{ $errors->first('password') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Host Name</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="Host" name="host" class="form-control" value="{{ old('host') }}">
                                                    @if ($errors->has('host'))  <p class="text-danger">{{ $errors->first('host') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Port No.</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" name="port" class="form-control" value="{{ old('port') }}">
                                                <!-- <select class="form-control" id="port" name="port">
                                                        <option value="">Select Port</option>
                                                        <option value="25">25</option>
                                                        <option value="465">465</option>
                                                        <option value="587">587</option>
                                                        <option value="2525">2525</option>
                                                </select> -->
                                                @if ($errors->has('port'))  <p class="text-danger">{{ $errors->first('port') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Encryption</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <select class="form-control" id="encryption" name="encryption">
                                                    <option value="">Select Encryption</option>
                                                    <option value="SSL">SSL</option>
                                                    <option value="TLS">TLS</option>
                                                </select>
                                                @if ($errors->has('encryption'))  <p class="text-danger">{{ $errors->first('encryption') }}</p> @endif
                                            </div>
                                        </div>
                                    </div>
                                        <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                        <a href="{{route('user-email-config.index')}}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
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
