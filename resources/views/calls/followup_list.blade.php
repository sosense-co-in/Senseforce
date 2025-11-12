@extends('layouts.master')
@section('title', 'Calls')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Followup Calls</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('calls.index')}}">Calls</a> </li>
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
            <h5 class="d-inline-block">All Calls : {{ count($calls) }}</h5>

                <a href="{{route('calls.create')}}" class="btn float-right btn-info btn-sm">Add New</a>
            </div>

                <div class="card-body">
                	<div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                        <tr >
                            <th>Sr. No.</th>
                            <th>Subject</th>
                            <th>Contact Person</th>
                            <th>Followup Date</th>
                            <th>Status</th>
                            {{-- <th>Action</th> --}}
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $x = 1;
                        @endphp
                        @foreach($calls as $call)
                            <tr >
                            <td>{{$x++}}</td>
                            <td>
                                {{$call->subject}}
                            </td>
                            <td>
                                <a href="{{ url('/contact',$call->new_callable['id']) }}"> {{$call->contact['salutation']}} {{$call->contact['first_name']}}  {{$call->contact['last_name']}}</a>
                            </td>

                            <td>{{ date('d M Y', strtotime($call->followup_date)) }} {{ $call->followup_time }}</td>
                            <td>
                                <a href="/followup-status/{{ $call->id }}"><span class=" pcoded-badge label  {{ $call->is_followed ? 'label-success' : 'label-danger'}}">{{ $call->is_followed ? 'Followed' : 'Not followed'}}</span></a>
                                {{$call->status}}
                            </td>

                            {{-- <td>
                                <a href="" data-toggle="tooltip" data-placement="top" data-original-title="Delete"  ><i class="ti-trash"></i></a>
                            </td> --}}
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
