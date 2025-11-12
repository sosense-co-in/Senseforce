@extends('layouts.master')

@section('title', 'Employee Education')

@section('style')







@endsection

@section('content')

<!-- Content Header (Page header) -->

<div class="page-header">

    <div class="row align-items-end">

        <div class="col-lg-8">

            <div class="page-header-title">

                <div class="d-inline">

                    <h4 class="test">Employee Education</h4>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="page-header-breadcrumb">

                <ul class="breadcrumb-title">

                    <li class="breadcrumb-item">

                        <a href="/home"> <i class="feather icon-home"></i> </a>

                    </li>

                    <li class="breadcrumb-item"><a href="{{route('educations.index')}}">Employee Education</a> </li>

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

                <h5 class="d-inline-block" class="d-inline-block">Educations : {{ count($educations) }}</h5>

           

                                

                <span class="float-right">

                                    @can('add_users')

                                    <a href="{{route('educations.create')}}" class="btn btn-info btn-sm float-right"><i class="glyphicon glyphicon-plus-sign"></i>Add New</a>

                                    @endcan

                    </span>

                     </div>

                <div class="card-body">

                    <table class="table table-bordered table-striped table-hover " id="datatable">

                    <thead>

                        <tr>

                            <th>Id</th>

                            <th>Education Name</th>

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

                    @foreach($educations as $education)

                        <tr>

                            <td>{{ $x++ }}</td>

                            <td>{{$education->name}}</td>

                            <td>{{$education->description}}</td>

                            <td>{{$education->created_at->toFormattedDateString('Y-M-D')}}</td>

                            @can(['edit_users','delete_users'])

                            <td class="text-center">

                            @include('shared.action',[

                            'entity' => 'educations',

                            'id'=>$education->id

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

@endsection

@section('scripts')

<!-- <script>

    alert("hello");



</script> -->

@endsection

