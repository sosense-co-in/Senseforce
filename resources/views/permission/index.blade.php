@extends('layouts.master')

@section('title', 'Permissions')

@section('content')

<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Permissions</h4>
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
  <section class="content">
    <div class="container_fluid px-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline card-info">
                    <div class="card-header  py-2 ">
                        <h5 class="d-inline-block">Manage Permissions</h5>
                        @can('add_permissions')
                        <a href="#" class="btn btn-sm btn-success float-right" data-toggle="modal" data-target="#permModal"> <i class="glyphicon glyphicon-plus"></i> Add a Permission</a>
                        @endcan
                    </div>

                    <div class="card-body">
                        <div class="result-set">
        <table class="table table-bordered table-striped table-hover" id="datatable">
            <thead>
            <tr>
                <th>Id</th>
                <th>Permission Name</th>
                <th>Created At</th>
                @can('edit_permissions', 'delete_permissions')
                    <th class="text-center">Actions</th>
                @endcan
            </tr>
            </thead>
            <tbody>
                @foreach($result as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->created_at->toFormattedDateString() }}</td>
                    @can('edit_permissions', 'delete_permissions')
                    <td class="text-center">
                        @include('shared._actions', [
                            'entity' => 'permissions',
                            'id' => $item->id
                        ])
                    </td>
                    @endcan
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="text-center">
            {{-- {{     $result->links() }} --}}
        </div>
    </div>
                    </div>
                </div>
            </div>
        </div>
</div>

<!-- Modal -->
<div class="modal fade" id="permModal" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel">
        <div class="modal-dialog mt-2" role="document">
            {!! Form::open(['method' => 'post']) !!}

            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="roleModalLabel">Permission</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- name Form Input -->
                    <div class="form-group @if ($errors->has('name')) has-error @endif">
                        {!! Form::label('name', 'Name') !!}
                        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Permission Name']) !!}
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
