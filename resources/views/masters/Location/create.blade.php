@extends('layouts.master')

@section('title', 'Create')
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
                    <li class="breadcrumb-item"><a href="{{route('location.index')}}">State</a> </li>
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
                        <div class="card-header card-info card-outline border-bottom"> Add Location Details</div>
                            <div class="card-body">
                            <form action="{{route('location.store')}}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="role">City Name</label>
                                            </div>
                                            <div class="col-md-8">
                                                    <div class="form-group">
                                                            {!! Form::select('city', $city,null, ['class'=>'form-control','placeholder'=>'Select city']) !!}
                                                            @if ($errors->has('name')) <p class="help-block">{{ $errors->first('name') }}</p> @endif


                                                    </div>

                                            </div>



                                            <div class="col-md-4">
                                                <label for="role">Location Name</label>
                                            </div>
                                            <div class="col-md-8">
                                                    <div class="form-group">
                                                        <input type="text" placeholder="Location" name="name" class="form-control" id="role">
                                                        @if ($errors->has('name')) <p class="help-block">{{ $errors->first('name') }}</p> @endif
                                                    </div>
                                            </div>

                                        </div>
                                        <div class="col-sm-12">
                                                <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                                <a href="{{route('location.index')}}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endsection

