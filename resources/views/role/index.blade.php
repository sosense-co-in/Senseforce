@extends('layouts.master')

@section('title', 'Roles & Permissions')

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Roles And Permissions</h4>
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
        <div class="container_fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-info">
                        <div class="card-header pb-0">
                            <h5 class="d-inline-block">Roles</h5>
                            @can('add_roles')
                                <a href="#" class="btn btn-sm btn-success float-right" data-toggle="modal" data-target="#roleModal"> Add a New Role</a>
                             @endcan
                        </div>

                        <div class="card-body">
                                @forelse ($roles as $role)
                                {!! Form::model($role, ['method' => 'PUT', 'route' => ['roles.update',  $role->id ], 'class' => 'm-b']) !!}

                                @if($role->name === 'Admin')
                                    @include('shared._permissions', [
                                                  'title' => $role->name .' Permissions',
                                                  ])
                                    @can('edit_roles')
                                    {!! Form::submit('Save', ['class' => 'btn btn-sm btn-primary']) !!}
                                    @endcan
                                @else
                                    @include('shared._permissions', [
                                                  'title' => $role->name .' Permissions',
                                                  'model' => $role ])
                                    @can('edit_roles')
                                        {!! Form::submit('Save', ['class' => 'btn btn-sm btn-primary']) !!}
                                    @endcan
                                    {{-- @can('delete_roles')
                                {!! Form::open( ['method' => 'delete', 'url' => route('roles.destroy',$role->id), 'style' => 'display: inline', 'onSubmit' => 'return confirm("Are yous sure wanted to delete it?")']) !!}
                                <button type="submit" class="btn-default btn btn-sm ">
                                    Delete
                                </button>
                            {!! Form::close() !!}
                                @endcan  --}}
                                @endif

                                {!! Form::close() !!}

                            @empty
                                <p>No Roles defined, please run <code>php artisan db:seed</code> to seed some dummy data.</p>
                            @endforelse

                        </div>
                    </div>
                </div>
            </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="roleModal" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel">
            <div class="modal-dialog" role="document">
                {!! Form::open(['method' => 'post']) !!}

                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="roleModalLabel">Role</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- name Form Input -->
                        <div class="form-group @if ($errors->has('name')) has-error @endif">
                            {!! Form::label('name', 'Name') !!}
                            {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Role Name']) !!}
                            @if ($errors->has('name')) <p class="help-block">{{ $errors->first('name') }}</p> @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>

                        <!-- Submit Form Button -->
                        {!! Form::submit('Submit', ['class' => 'btn btn-primary btn-sm']) !!}
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>

    </section>


@endsection
