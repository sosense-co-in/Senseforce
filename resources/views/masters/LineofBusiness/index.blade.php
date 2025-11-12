@extends('layouts.master')

@section('title', 'LineofBusiness')

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Line of Business</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="{{route('lineofbusiness.index')}}">Line of Business</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
        <div class="container_fluid px-2">
             @if(Session::has('flash_message'))
        <div class="alert alert-dismissable alert-success ">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          {{ Session::get('flash_message') }}
        </div>
      @endif
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-info">
                            <div class="card-header  py-2 ">
                                <h5 class="d-inline-block">Line Of Business : {{ count($lineofbusiness) }}</h5>
                            
                                <span class="float-right">
                                    @can('add_users')
                                       
                                        <a href="{{route('lineofbusiness.create')}}"class="btn btn-info btn-sm"> <i class="glyphicon glyphicon-plus-sign"></i> Add New</a>
                                    @endcan
                                </span>
                            </div>

                <div class="card-body">
                    <div class="result-set">
                        <table class="table table-bordered table-striped table-hover" id="datatable">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Line of business Name</th>
                                    <th>Description</th>
                                    <th>Created At</th>
                                
                                    @can('edit_users', 'delete_users')
                                    <th class="text-center">Actions</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                            @php
                            $x = 1;
                             @endphp
                            @foreach($lineofbusiness as $business)
                                <tr>
                                    <td>{{ $x++ }}</td>
                                    <td>{{$business->name}}</td>
                                    <td>{{$business->description}}</td>
                                    <td>{{$business->created_at->toFormattedDateString('Y-M-D')}}</td>
                                    @can(['edit_users','delete_users'])
                                    <td class="text-center">
                                    @include('shared.action',[
                                    'entity' => 'lineofbusiness',
                                    'id'=>$business->id
                                                ])
                                    </td>
                                     @endcan
                                 </tr>
                                     @endforeach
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

