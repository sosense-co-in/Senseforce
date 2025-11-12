@extends('layouts.master')
@section('title', 'Holliday Type')
@section('style')



@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Holiday Type</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('holidaytype.index')}}">Holliday Type</a> </li>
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
                <h5 class="">Holiday Type:{{ count($holidaytypes) }}</h5>
                <a href="{{route('holidaytype.create')}}" class="btn float-right btn-info btn-sm">Add New</a></div>
                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                      <thead>
                        <tr class="text-center">
                            <th>#</th>
                            <th>Holiday Type</th>
                            <th>Description</th>

                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php
                            $x = 1;
                        @endphp
                         @foreach($holidaytypes as $holidaytype)
                        <tr class="text-center">
                              <td>{{ $x++ }}</td>
                              <td>{{$holidaytype->name}}</td>
                              <td>{{$holidaytype->description}}</td>
                              <td>{{$holidaytype->created_at->toFormattedDateString('Y-M-D')}}</td>


                          <td class="text-center">
                          @can(['edit_users','delete_users'])

                            @include('shared.action',[
                              'entity'=>'holidaytype',
                              'id'=>$holidaytype->id

                            ])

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
@endsection
@section('scripts')
<!-- <script>
    alert("hello");

</script> -->
@endsection
