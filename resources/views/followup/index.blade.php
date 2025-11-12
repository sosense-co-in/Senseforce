@extends('layouts.master')
@section('title', 'Sales')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">FollowUp</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">FollowUp</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
        <div class="container_fluid px-2">
                @if(Session::has('flash_message'))
                <div class="alert alert-dismissable alert-success ">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  {{ Session::get('flash_message') }}
                </div>
                @endif
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h5 class="d-inline-block">FollowUp</h5>
                        {{-- <a href="" class="btn float-right btn-info btn-sm">Add New</a></div> --}}
                        <div class="card-body">
                            <table class="table table-bordered table-responsive table-striped table-hover" id="datatable">
                              <thead>
                                <tr class="text-center">
                                    <th>Sr.No</th>
                                    <th>Call Date</th>
                                    <th>Company Name</th>
                                    <th>Contact Person Name</th>
                                    <th>Contact No.</th>
                                    <th>Action Status</th>
                                    <th>Executive Name</th>
                                    <th>FollowUp Date</th>
                                    <th>Status</th>


                                </tr>
                              </thead>
                              <tbody>
                                    {{-- @php
                                    $x = 1;
                                @endphp
                                @foreach($cities as $city) --}}

                                <tr class="text-center">
                                <td>{{'1'}}</td>
                                <td>{{'12-12-12'}}</td>
                                <td>{{'TCS'}}</td>
                                <td>{{'ABC'}}</td>
                                <td>{{'8390177882'}}</td>
                                <td>{{'Working'}}</td>
                                <td>{{'XYZ'}}</td>
                                <td> {{'10-12-13'}}</td>
                                <td><button type="button"> Enquiry</button>
                                    <button type="button"> Edit</button>
                                </td>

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
