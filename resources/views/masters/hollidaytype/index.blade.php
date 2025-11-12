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
                    <h4 class="test">Holliday Type</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{url('')}}">Holliday Type</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
 <div class="container_fluid px-2">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h4 class="">Add and Manage Holliday Type</h4>
                <a href="{{url('/hollidaytype-create')}}" class="btn float-right btn-info btn-sm">Add New</a></div>
                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                      <thead>
                        <tr class="text-center">
                            <th>#</th>
                            <th>Holiday Type</th>
                            <th>Description</th>
                            <th>Created By</th>
                            <th>Created At</th>  
                            <th>Action</th>  
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="text-center">
                              <td>1</td>
                              <td>Diwali</td>
                              <td>Diwali festiwal holliday</td>
                              <td>vaishali</td>
                              <td></td>

                          <td class="text-center">
                          @can(['edit_users','delete_users'])
                        
                            @include('shared.action',[
                              'entity'=>'/hollidaytype-edit',
                            ])
                         
                          @endcan
                        </td>
                      </tr>
                          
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
