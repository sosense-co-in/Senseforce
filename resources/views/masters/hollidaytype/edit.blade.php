@extends('layouts.master')
@section('title', 'Holliday Type')
@section('style')

<style>
    label{
        font-weight:600;
    }
</style>
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test"> Add Holliday Type</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{url('')}}"> Add Holliday Type</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">

<div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mx-auto">
                <div class="card">
                    <div class="card-header text-dark card-info card-outline border-bottom">Holiday Type Details</div>
                        <div class="card-body text-dark">
                        <form action="{{('')}}" method="post">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="role">Holiday Type Name</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="Holiday Type Name" name="holiday_type_name" class="form-control" id="role">
                                               
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="role">Description </label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                             <textarea name="holiday_type_desc" id="" cols="3" rows="2" class="form-control"></textarea>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                            <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                                            <a href="{{ url('/hollidaytype') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                                    </div>
                                    
                                </div>
                            </div>
                        </form>
                    </div>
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
