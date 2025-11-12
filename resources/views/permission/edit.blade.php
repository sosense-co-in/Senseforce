@extends('layouts.master')

@section('title', 'Edit')

@section('content')

<!-- Content Header (Page header) -->
<div class="content-header mt-5">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark ">Edit Permission</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{url()->current()}}">Home</a></li>
            <li class="breadcrumb-item active">Edit Permission</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->
  <section class="content">
        <div class="container_fluid px-2">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-info">
                        <div class="card-header  py-2 ">
                            <h5 class="d-inline-block">Edit Permission</h5>
                            
                        </div>
    
                        <div class="card-body">
                            {!! Form::model($permission,['method'=>'PUT','route' => ['permissions.update',$permission->id] ]) !!}
                <div class="form-group @if ($errors->has('name')) has-error @endif">
                    {!! Form::label('name', 'Name') !!}
                    {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Name of Permission']) !!}
                    @if ($errors->has('name')) <p class="help-block">{{ $errors->first('name') }}</p> @endif
                </div>
                {{-- <div class="form-group @if ($errors->has('name')) has-error @endif">
                    {!! Form::label('guard_name', 'guard_name') !!}
                    {!! Form::text('guard_name', null, ['class' => 'form-control', 'placeholder' => 'Guard Name of Post']) !!}
                    @if ($errors->has('guard_name')) <p class="help-block">{{ $errors->first('guard_name') }}</p> @endif
                </div> --}}
                
                <!-- Submit Form Button -->
                {!! Form::submit('Save Changes', ['class' => 'btn btn-primary btn-sm float-right']) !!}
            {!! Form::close() !!}
            <a href="{{ route('permissions.index') }}" class="btn btn-default btn-sm float-right"> <i class="fa fa-arrow-left"></i> Back</a>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </section>

    
@endsection