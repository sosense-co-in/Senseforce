@extends('layouts.master')
@section('title', 'Opportunities')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Opportunities</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Opportunities</a> </li>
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
            <h5 class="d-inline-block">All Opportunities : {{count($opportunities)}}</h5>

                <a href="{{route('opportunities.create')}}" class="btn float-right btn-info btn-sm">Add New</a>
            </div>

                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                        <tr >
                            <th>Sr. No.</th>
                            <th>Name</th>
                            <th>Account Name</th>
                            <th>Stage</th>
                            <th>CLosed Date</th>
                            <th>Contact No.</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $x = 1;
                        @endphp
                        @foreach($opportunities as $data)
                            <tr >
                            <td>{{$x++}}</td>
                            <td>
                                <a href="{{ route('opportunities.show',$data->id) }}">{{ $data->name }}</a>
                            </td>
                            <td>
                                @if($data->account)
                                    <a href="/account/{{ $data->account['id'] }}">{{$data->account['name']}}</a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>{{$data->stage}}</td>
                            <td>{{$data->close_date}}</td>
                            <td>{{$data->contact_no}}</td>
                            <td>
                                <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Edit" href="{{route('opportunities.edit',$data->id)}}" >
                                <i class="ti-pencil"></i></a>
                                <a data-toggle="tooltip" data-placement="top" data-original-title="Delete"
                                href="/oppt/delete/{{ $data->id }}" ><i class="ti-trash"></i></a>
                            </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>\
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
