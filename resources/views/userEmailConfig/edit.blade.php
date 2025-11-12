@extends('layouts.master')

@section('title', 'Emails')
@section('style')
<style>
</style>
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Email Configuration</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="{{url('emailconfiguration')}}">Email Configuration</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body" >
    <div class="container-fluid px-2" >
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-info card-outline border-bottom"><h5>Update Email Configuration Details</h5></div>

                    <div class="card-body">
                        {!! Form::model($accounts,['method'=>'PATCH','enctype'=>'multipart/form-data', 'route'=>['user-email-config.update',$accounts->id]]) !!}
                            @method('PUT')  @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="role">User Name</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label for=""> {{ $accounts->user->first_name}} {{$accounts->user->last_name }} </label>
                                                {{-- {!! Form::select('user', $user, null, ['class'=>'form-control search-user','id'=>'search-user']) !!}
                                                    @if ($errors->has('user')) <p class="text-danger">{{ $errors->first('user') }}</p> @endif --}}
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Email Id</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="" name="email" class="form-control" value="{{$accounts->username }}" >
                                                    @if ($errors->has('email')) <p class="text-danger">{{ $errors->first('email') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Password</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="" name="password" class="form-control" value="{{ \Crypt::decrypt($accounts->password) }}" >
                                                    @if ($errors->has('password'))  <p class="text-danger">{{ $errors->first('password') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Host Name</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="" name="host" class="form-control" value="{{$accounts->host }}" >
                                                    @if ($errors->has('host'))  <p class="text-danger">{{ $errors->first('host') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Port No.</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" name="port" class="form-control" value="{{ old('port') }}">
                                                <!-- {!!Form::select('port',['25'=>'25','465'=>'465','587'=>'587','2525'=>'2525'],null,['class'=>'form-control', 'placeholder'=>'Select Port', 'id'=>'port'])!!} -->
                                                    @if ($errors->has('port'))  <p class="text-danger">{{ $errors->first('port') }}</p> @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="role">Encryption</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                {!!Form::select('encryption',['SSL'=>'SSL','TLS'=>'TLS'],null,['class'=>'form-control', 'placeholder'=>'Select Encryption', 'id'=>'encryption'])!!}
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
