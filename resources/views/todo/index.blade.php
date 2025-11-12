@extends('layouts.master')
@section('title', 'Todo')
@section('style')
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <div class="d-inline">
                        <h4 class="test text-dark">Todos</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="">Todos</a> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->
    <div class="page-body">
        <div class="container_fluid px-2">
            @if (Session::has('msg'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong>Success!</strong> {{ Session::get('msg') }}.
                </div>
            @endif
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h5 class="d-inline-block">All Todos :</h5>

                    <a href="{{ route('todo.create') }}" class="btn float-right btn-info btn-sm">Add New</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                            <tr class="text-center">
                                <th>Sr. No.</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Due Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $x = 1;
                            @endphp

                            @foreach ($todos as $todo)
                                <tr>
                                    <td>{{ $x++ }}</td>
                                    <td>{{ $todo->subject }}</td>

                                    @if ($todo->is_complete == 1)
                                        <td><span class="badge badge-primary">Completed</span></td>
                                    @else
                                        <td><span class="badge badge-danger">Incomplete</span></td>
                                    @endif
                                    <td>{{ $todo->owner->first_name }}</td>
                                    <td>{{ $todo->due_date }}</td>
                                    <td>
                                        <a data-toggle="tooltip" class="mx-2" data-placement="top"
                                            data-original-title="Edit" href="{{ route('todo.edit', $todo->id) }}">
                                            <i class="ti-pencil"></i></a>
                                        <a data-toggle="tooltip" class="mx-2" data-placement="top"
                                            data-original-title="Delete" href="{{ route('todo.delete', $todo->id) }}">
                                            <i class="ti-trash"></i></a>
                                        {{-- <a data-toggle="tooltip" class="mx-2" data-placement="top"
                                            data-original-title="status" href="{{ route('todo.status', $todo->id) }}">
                                            <i class="ti-trash"></i></a> --}}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
    </script>
@endsection
