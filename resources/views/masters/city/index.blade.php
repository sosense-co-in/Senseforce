@extends('layouts.master')
@section('title', 'City')
@section('style')



@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">City</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('city.index')}}">City</a> </li>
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
                <h5 class="d-inline-block">City:{{ count($cities) }}</h5>
                <a href="{{route('city.create')}}" class="btn float-right btn-info btn-sm">Add New</a></div>
                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                      <thead>
                        <tr class="text-center">
                            <th>#</th>
                            <th>City Name</th>
                            <th>Created At</th>
                            <th>Updated At</th>

                            <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                            @php
                            $x = 1;
                        @endphp
                        @foreach($cities as $city)

                        <tr class="text-center">
                        <td>{{$x++}}</td>
                              <td>{{$city->name}}</td>
                              <td>{{$city->created_at->toFormattedDateString('Y-M-D')}}</td>
                              <td>{{$city->updated_at->toFormattedDateString('Y-M-D')}}</td>


                          <td class="text-center">
                          @can(['edit_users','delete_users'])

                            @include('shared.action',[
                              'entity'=>'city',
                              'id'=>$city->id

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
</div>

@endsection
@section('scripts')
<!-- <script>
    alert("hello");

</script> -->
@endsection
