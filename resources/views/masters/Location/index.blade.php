@extends('layouts.master')

@section('title', 'Location')

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Location</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="{{route('location.index')}}">Location</a> </li>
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

                                <h5 class="d-inline-block">Location:{{ count($locations) }}</h5>
                                <span class="float-right">
                                        @can('add_users')
                                    <a href="{{route('location.create')}}" class="btn btn-info btn-sm">Add New</a>
                                    @endcan
                                </span>
                            </div>

                            <div class="card-body ">
                                <div class="result-set">
                                    <table class="table table-bordered table-striped table-hover" id="datatable">

                                    <thead>
                                      <tr class="text-center">
                                        <th scope="col">#</th>
                                        <th scope="col">Location Name</th>

                                        <th scope="col">Created At</th>
                                        <th scope="col">Updated At</th>

                                        <th scope="col">Action</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                            @php
                                            $x = 1;
                                        @endphp
                                        @foreach($locations as $location)

                                        <tr class="text-center">
                                        <td> {{$x++}}</td>
                                        <td> {{$location->name}}</td>
                                        <td> {{$location->created_at->toFormattedDateString('Y-M-D')}}</td>

                                        <td> {{$location->updated_at->toFormattedDateString('Y-M-D')}}</td>
                                        @can(['edit_users','delete_users'])
                                                        <td class="text-center">
                                                                @include('shared.action',[
                                                                    'entity' => 'location',
                                                                    'id'=>$location->id
                                                                ])
                                                        </td>
                                                        @endcan
                                                    </td>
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

