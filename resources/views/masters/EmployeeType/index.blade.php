@extends('layouts.master')

@section('title', 'EmployeeType')

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Employee Type</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="{{url('emptype')}}">Employee Type</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
        <div class="container-fluid px-2">
                @include('flash::message')
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-info">
                            <div class="card-header  py-2 ">
                                    @if(Session::has('success'))

                                    <div class="alert alert-success">

                                    <strong>Success: </strong>{{ Session::get('success') }}

                                    </div>

                                    @endif
                                <h5 class="d-inline-block">Add or Manage Employee Type</h5>
                                <span class="float-right">
                                        @can('add_users')
                                    <a href="{{url('emptype-create')}}" class="btn btn-info btn-sm"><i class="glyphicon glyphicon-plus-sign"></i>Add New</a>
                                    @endcan
                                </span>
                            </div>
                            <div class="card-body">
                                    <div class="result-set">
                                    <table class="table table-bordered table-striped table-hover" id="datatable">
                                           <thead>
                                             <tr class="text-center">
                                                    <th scope="col">#</th>
                                                    <th scope="col">Employee Type Name</th>
                                                    <th scope="col">Description</th>
                                                    <th scope="col">Created By</th>
                                                    <th scope="col">Created At</th>
                                                    <th scope="col">Action</th>
                                             </tr>
                                           </thead>
                                           <tbody>
                                                <tr class="text-center">
                                                        <td>{{ '1'}}</td>
                                                        <td>{{'Account Manager' }}</td>
                                                        <td>{{'Account Manager' }}</td>
                                                        <td>{{'ABC'}}</td>
                                                        <td>{{'12-12-12'}}</td>
                                                        @can(['edit_users','delete_users'])
                                                        <td class="text-center">
                                                                @include('shared.action',[
                                                                    'entity' => 'emptype-edit',
                                                                ])
                                                        </td>
                                                        @endcan
                                                </tr>
                                           </tbody>
                                        </table>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

</div>
@endsection
