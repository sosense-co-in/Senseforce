@extends('layouts.master')
@section('title', 'Customer')
@section('style')



@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Customers List</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Customer</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
        <div class="container_fluid px-2">
                @include('flash::message')
                <div class="card card-info card-outline">
                    <div class="card-header">
                        {{-- <h5 class="d-inline-block">City:{{ count($cities) }}</h5> --}}
                        <a href="{{url('/customers/create')}}" class="btn float-right btn-info btn-sm">Add New</a></div>
                        <div class="card-body">
                            <table class="table table-bordered table-responsive table-striped table-hover" id="datatable">
                              <thead>
                                <tr class="text-center">
                                    <th>Sr. No.</th>
                                    <th>Organization Name</th>
                                    <th>Branch Name</th>
                                    <th>Customer Name</th>
                                    <th>Contact No.</th>
                                    <th>Contact Person Name</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                    {{-- @php
                                    $x = 1;
                                @endphp
                                @foreach($cities as $city) --}}

                                <tr class="text-center">
                                <td>{{'1'}}</td>
                                <td>{{'TCS'}}</td>
                                <td>{{'Hinjewadi,Pune'}}</td>
                                <td>{{'ABC'}}</td>
                                <td>{{'8390177882'}}</td>
                                <td>{{'PQR'}}</td>
                                <td>{{'12-12-12'}}</td>
                                <td>{{''}}</td>


                                  {{-- <td class="text-center">
                                  @can(['edit_users','delete_users'])

                                    @include('shared.action',[
                                      'entity'=>'city',
                                      'id'=>$city->id

                                    ])

                                  @endcan
                                </td> --}}
                              </tr>

                              </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        </div>

</div>
@endsection
