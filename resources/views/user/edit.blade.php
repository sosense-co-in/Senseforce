@extends('layouts.master')

@section('title', 'Edit User ' . $user->first_name)

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Edit User</h4>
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
  <section class="page-body">
    <div class="container_fluid px-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline card-info">
                    <div class="card-header  py-2 ">
                        <h5 class="d-inline-block">Edit {{ $user->first_name }}</h5>

                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                {!! Form::model($user, ['method' => 'PUT', 'route' => ['users.update',  $user->id ] ]) !!}
                                <div class="row">
                                  <div class="col-md-4">
                                    {!! Form::label('first_name', 'First Name') !!}
                                    <div class="form-group @if ($errors->has('name')) has-error @endif">

                                      {!! Form::text('first_name', null, ['class' => 'form-control', 'placeholder' => 'First Name']) !!}
                                      @if ($errors->has('first_name')) <p class="help-block">{{ $errors->first('first_name') }}</p> @endif
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group @if ($errors->has('name')) has-error @endif">
                                      {!! Form::label('middle_name', 'Middle Name') !!}
                                      {!! Form::text('middle_name', null, ['class' => 'form-control', 'placeholder' => 'Middle Name']) !!}
                                      @if ($errors->has('middle_name')) <p class="help-block">{{ $errors->first('middle_name') }}</p> @endif
                                  </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group @if ($errors->has('last_name')) has-error @endif">
                                      {!! Form::label('last_name', 'Last Name') !!}
                                      {!! Form::text('last_name', null, ['class' => 'form-control', 'placeholder' => 'Last Name']) !!}
                                      @if ($errors->has('last_name')) <p class="help-block">{{ $errors->first('last_name') }}</p> @endif
                                  </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div class="form-group @if ($errors->has('name')) has-error @endif">
                                      {!! Form::label('mobile', 'Mobile No') !!}
                                      {!! Form::text('mobile', null, ['class' => 'form-control', 'placeholder' => 'Mobile No']) !!}
                                      @if ($errors->has('mobile')) <p class="help-block">{{ $errors->first('mobile') }}</p> @endif
                                  </div>
                                  </div>
                                  <div class="col-md-4">
                                    <!-- email Form Input -->
                                <div class="form-group @if ($errors->has('email')) has-error @endif">
                                  {!! Form::label('email', 'Email Id') !!}
                                  {!! Form::text('email', null, ['class' => 'form-control', 'placeholder' => 'Email Id']) !!}
                                  @if ($errors->has('email')) <p class="help-block">{{ $errors->first('email') }}</p> @endif
                              </div>
                                  </div>
                              <div class="col-md-4">
                                <div class="form-group @if ($errors->has('password')) has-error @endif">
                                  {!! Form::label('password', 'Password') !!}
                                  {!! Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password']) !!}
                                  @if ($errors->has('password')) <p class="help-block">{{ $errors->first('password') }}</p> @endif
                              </div>
                                  </div>
                                  <div class="col-md-4">
                                     <!-- Roles Form Input -->
                                <div class="form-group @if ($errors->has('roles')) has-error @endif">
                                  {!! Form::label('roles[]', 'Roles') !!}
                                  {!! Form::select('roles[]', $roles, isset($user) ? $user->roles->pluck('id')->toArray() : null,  ['class' => 'form-control', 'multiple']) !!}
                                  @if ($errors->has('roles')) <p class="help-block">{{ $errors->first('roles') }}</p> @endif
                              </div>
                                  </div>
                                  <div class="col-md-12">
                                    <!-- Permissions -->
                                @if(isset($user))
                                @include('shared._permissions', ['closed' => 'true', 'model' => $user ])
                        @endif
                                  </div>
                                </div>
                            <!-- Submit Form Button -->
                            {!! Form::submit('Update', ['class' => 'btn btn-sm float-right btn-primary']) !!}
                            {!! Form::close() !!}
                                <a href="{{ route('users.index') }}" class="btn float-right btn-default btn-sm"> Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
</section>



@endsection
