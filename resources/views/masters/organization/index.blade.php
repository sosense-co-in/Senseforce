@extends('layouts.master')
@section('title', 'Organizations')
@section('style')



@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Organizations</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{url('organizations')}}">Organizations</a> </li>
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
                <h5 class="d-inline-block" class="d-inline-block"> Organization: {{ count($organizations) }}</h5>
               
                <a href="{{route('organizations.create')}}" class="btn float-right btn-info btn-sm">Add New</a></div>
                <div class="card-body">
                    <!-- <table class="table table-stripped" style="font-size: 14px;" id=" emp_list"> -->
                      <table class="table table-bordered table-striped table-hover table-responsive" id="datatable">
                      <thead>
                        <tr class="text-center">
                            <th>Id</th>
                            <th>Organization Name</th>
                            <th>Location</th>
                            <th>Email Id</th>
                            <th>Contact No.</th>
                            <th>Organization Type</th>
                            @can('edit_users', 'delete_users')
                            <th class="text-center">Actions</th>
                            @endcan
                        </tr>
                      </thead>
                      <tbody>
                            @php
                                $x = 1;
                            @endphp
                        @foreach($organizations as $organization)
                            <tr>
                                <td>{{ $x++ }}</td>
                                <td><a href="{{route('organizations.show',$organization->id )}}">{{$organization->org_name}}</a></td>
                                <td>{{$organization->location['name']}}</td>
                                <td>{{$organization->email}}</td>
                                <td>{{$organization->mobile_no}}</td>
                                <td>{{$organization->org_type['name']}}</td>

                            


                                @can(['edit_users','delete_users'])
                                <td class="text-center">
                                    @include('shared.action',[
                                        'entity' => 'organizations',
                                        'id'=>$organization->id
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
