@extends('layouts.master')
@section('title', 'Lead')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Leads</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Leads</a> </li>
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
            <strong>Success!</strong> {{ Session::get('msg') }}
        </div>
        @endif
        <div class="card card-info card-outline">
            <div class="card-header border-bottom">
                <h5 class="d-inline-block">All Leads :{{count($leads)}} </h5>
                <a href="{{route('lead.create')}}" class="btn float-right btn-info btn-sm">Add New</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="datatable">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Name</th>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Mobile No.</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Owner</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @php
                        $x = 1;
                    @endphp
                    @foreach($leads as $lead)
                        <tr>
                        <td>{{$x++}}</td>
                        <td>
                            <a href="{{ route('lead.show',$lead->id) }}">{{ $lead->salutation }} {{ $lead->first_name }} {{$lead->last_name}}</a>
                        </td>
                        <td>{{$lead->title}}</td>
                        <td>{{$lead->company_name}}</td>
                        <td>{{$lead->mobile}}</td>
                        <td>{{$lead->email_id}}</td>
                        <td>{{$lead->lead_status}}</td>
                        <td>{{$lead->owner['first_name']}}  {{$lead->owner['last_name']}}</td>
                        <td>
                        <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Edit" href="{{route('lead.edit',$lead->id)}}" >
                        <i class="ti-pencil"></i></a>
                        <a data-toggle="tooltip" data-placement="top" data-original-title="Delete"
                        href="{{ url('lead/delete',$lead->id) }}" ><i class="ti-trash"></i></a></td>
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
