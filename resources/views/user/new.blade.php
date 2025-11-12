@extends('layouts.master')

@section('title', 'Create')

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Users</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="/users">users</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
  <section class="page-body">
    <div class="container_fluid px-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline card-info">
                    <div class="card-header  py-2 ">
                        <h5 class="d-inline-block">Add a New User</h5>
                    </div>
                    <div class="card-body">
                        {!! Form::open(['route' => ['users.store'] ]) !!}
                            {{-- <div class="row my-3">
                                <div class="col-sm-3">
                                    <input type="hidden" name="emp_check" value="0" >
                                    <input type="checkbox" name="emp_check" id="check" value="1" {{ old('emp_check') ? 'checked' : null }}>
                                    <label for="check">Existing Employee</label>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <input id="employee" class="form-control employee d-none" type="text" placeholder="Search Employee Name" name="emp_name" value="{{ old('emp_name')}}">
                                        <input type="hidden" name="emp_id" id="emp_id" value="{{ old('emp_id')}}">
                                    </div>
                                </div>
                            </div> --}}
                            <div class="row">
                                <div class="col-md-4">
                                    {!! Form::label('first_name', 'First Name') !!}
                                    <div class="form-group @if ($errors->has('first_name')) has-error @endif">
                                        {!! Form::text('first_name', null, ['class' => 'form-control', 'placeholder' => 'First Name','id'=>'first_name']) !!}
                                        @if ($errors->has('first_name')) <p class="text-danger">{{ $errors->first('first_name') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group @if ($errors->has('middle_name')) has-error @endif">
                                        {!! Form::label('middle_name', 'Middle Name') !!}
                                        {!! Form::text('middle_name', null, ['class' => 'form-control', 'placeholder' => 'Middle Name','id'=>'mname']) !!}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group ">
                                        {!! Form::label('last_name', 'Last Name') !!}
                                        {!! Form::text('last_name', null, ['class' => 'form-control', 'placeholder' => 'Last Name','id'=>'last_name']) !!}
                                        @if ($errors->has('last_name')) <p class="text-danger">{{ $errors->first('last_name') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group @if ($errors->has('mobile')) has-error @endif">
                                        {!! Form::label('mobile', 'Mobile No') !!}
                                        {!! Form::text('mobile', null, ['class' => 'form-control', 'placeholder' => 'Mobile No','autocomplete'=>'false','id'=>'mobile',]) !!}
                                        @if ($errors->has('mobile')) <p class="help-block">{{ $errors->first('mobile') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <!-- email Form Input -->
                                    <div class="form-group @if ($errors->has('email')) has-error @endif">
                                        {!! Form::label('email', 'Email Id') !!}
                                        {!! Form::text('email', null, ['class' => 'form-control', 'placeholder' => 'Email Id','id'=>'email']) !!}
                                        @if ($errors->has('email')) <p class="help-block">{{ $errors->first('email') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <!-- password Form Input -->
                                    <div class="form-group @if ($errors->has('password')) has-error @endif">
                                        {!! Form::label('password', 'Password') !!} <span>(Default: password)</span>
                                        {!! Form::input('password','password','password', ['class' => 'form-control', 'placeholder' => 'Password','autocomplete'=>'off','readonly'=>'true']) !!}
                                        @if ($errors->has('password')) <p class="help-block">{{ $errors->first('password') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                        <!-- Roles Form Input -->
                                    <div class="form-group  @if ($errors->has('roles')) has-error @endif">
                                        {!! Form::label('roles[]', 'Roles') !!}
                                        {!! Form::select('roles[]', $roles, isset($user) ? $user->roles->pluck('id')->toArray() : null,  ['class' => 'form-control ', 'multiple']) !!}
                                        @if ($errors->has('roles')) <p class="help-block">{{ $errors->first('roles') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-12">
                                        <!-- Permissions -->
                                    @if(isset($user))
                                    @include('shared._permissions', ['closed' => 'true', 'model' => $user ])
                                    @endif

                                     <!-- Submit Form Button -->
                                    {!! Form::submit('Create', ['class' => 'float-right btn btn-primary btn-sm']) !!}

                                    <a href="{{ route('users.index') }}" class="btn float-right btn-default btn-sm"> Cancel</a>
                                </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
