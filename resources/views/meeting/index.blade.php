@extends('layouts.master')
@section('title', 'Meeting')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Meeting</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('meetings.index')}}">Meeting</a> </li>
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
            <h5 class="d-inline-block">All Meeting : {{count($meeting)}}</h5>

                <a href="{{route('meetings.create')}}" class="btn float-right btn-info btn-sm">Add New</a>
            </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                        <tr class="text-center">
                            <th>Sr. No.</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Contact</th>
                            <th>Related To</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $x = 1;
                        @endphp
                        @foreach($meeting as $data)
                            <tr class="text-center">
                            <td>{{$x++}}</td>
                            <td> <a href="{{route('meetings.show',$data->id )}}">{{$data->subject}}</a></td>
                            <td>{{$data->status}}</td>
                            <td>
                                <a href="/contact/{{ $data->meetingable['id'] }}"> {{$data->meetingable['salutation']}} {{$data->meetingable['first_name']}} {{$data->meetingable['last_name']}}</a>
                            </td>
                            <td>
                                <a href="/account/{{ $data->account['id'] }}">{{ $data->account['name'] }}</a>
                            </td>
                            <td>{{ ($data->start != null) ? date('d / m / Y',strtotime($data->start)) : '' }}</td>
                            <td>{{ ($data->end != null) ? date('d / m / Y',strtotime($data->end)) : ''}}</td>
                            <td>
                            <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Edit" href="{{route('meetings.edit',$data->id)}}" >
                            <i class="ti-pencil"></i></a>
                            <a data-toggle="tooltip" data-placement="top" data-original-title="Delete"
                            href="/meeting/delete/{{ $data->id }}" ><i class="ti-trash"></i></a></td>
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
