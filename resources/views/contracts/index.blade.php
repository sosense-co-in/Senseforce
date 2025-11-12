@extends('layouts.master')
@section('title', 'Contact')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">AMC Contracts</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">Contracts</a> </li>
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
            <h5 class="d-inline-block">All AMC Contracts : </h5>

                <a href="{{route('contracts.create')}}" class="btn float-right btn-info btn-sm">Add New</a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="datatable">
                    <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Ref No</th>
                        <th>Account</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Created On</th>
                        <th>Owner</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $x = 1;
                    @endphp
                    @foreach($contracts as $contract)
                        <tr>
                        <td>{{$x++}}</td>
                        <td>
                            <a href="{{ route('contracts.show',$contract->id) }}">{{ $contract->ref_no }}</a>
                        </td>
                        <td>
                            <a href="{{ url('account',$contract->account["id"]) }}">{{ $contract->account['name'] }}</a>
                        </td>
                        <td>{{ $contract->type }}</td>
                        <td>{{ $contract->status }}</td>
                        <td>{{ date('d/m/Y h:i',strtotime($contract->created_at)) }}</td>
                        <td>{{ $contract->owner['first_name'] }}</td>
                        <td>
                        <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Edit" href="{{route('contracts.edit', $contract->id )}}" >
                        <i class="ti-pencil"></i></a>
                        <a data-toggle="tooltip" data-placement="top" data-original-title="Delete"
                        href="/contract/delete/{{ $contract->id }}" ><i class="ti-trash"></i></a></td>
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
