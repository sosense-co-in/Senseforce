@extends('layouts.master')

@section('title', 'update')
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
 <!-- /.content-header -->
<section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mx-auto">
                  <div class="card">
                        <div class="card-header card-info card-outline border-bottom">Update Employee Type</div>
                        <div class="card-body">

                               <form action="" method="post">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="row">

                                                            <div class="col-md-4">
                                                                <label for="role">Employee Type Name</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <div class="form-group">

                                                                <input type="text" placeholder="" name="emptype_name" class="form-control" value="{{ old('emptype_name') }}">
                                                                    @if ($errors->has('emptype_name')) <p class="help-block">{{ $errors->first('emptype_name') }}</p> @endif
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="role">Description</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <div class="form-group">

                                                                    <textarea id="my-input" class="form-control" rows="3" name="emptype_desc"></textarea>

                                                                    @if ($errors->has('emptype_desc')) <p class="help-block">{{ $errors->first('emptype_desc') }}</p> @endif
                                                                </div>
                                                            </div>


                                                        </div>
                                                        <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                                                <a href="{{ url('emptype') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
    </section>
@endsection

