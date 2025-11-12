@extends('layouts.master')
@section('title', 'Task')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Task</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('tasks.index')}}">Task</a> </li>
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
            <h5 class="d-inline-block">All Task : {{count($task)}} </h5>
                <a href="{{route('tasks.create')}}" class="btn float-right btn-info btn-sm">Add New</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="datatable">
                    <thead>
                    <tr >
                        <th>Sr. No.</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Contact</th>
                        <th>Due Date</th>
                        <th>Created_on</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $x = 1;
                    @endphp
                    @foreach($task as $data)
                        <tr >
                        <td>{{$x++}}</td>
                        <td> <a href="{{route('tasks.show',$data->id )}}">{{$data->subject}}</a></td>
                        <td>{{$data->status}}</td>
                        <td>
                            @if ($data->taskable_type == 'App\Lead')
                            <a href="/Lead/{{ $data->taskable['id'] }}">{{$data->taskable['salutation']}} {{$data->taskable['first_name']}}  {{$data->taskable['last_name']}}</a>

                            @else

                            <a href="/contact/{{ $data->taskable['id'] }}">{{$data->taskable['salutation']}} {{$data->taskable['first_name']}}  {{$data->taskable['last_name']}}</a>
                            @endif
                        </td>
                        <td>{{ date('d / m / Y',strtotime($data->due_date)) }}</td>
                        <td>{{ date('d / m / Y h:s a',strtotime($data->created_at)) }}</td>
                        <td>
                        <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Edit" href="{{route('tasks.edit',$data->id)}}" >
                        <i class="ti-pencil"></i></a>
                        <a data-toggle="tooltip" data-placement="top" data-original-title="Delete"
                        href="/task/delete/{{ $data->id }}" ><i class="ti-trash"></i></a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
</script>
@endsection
