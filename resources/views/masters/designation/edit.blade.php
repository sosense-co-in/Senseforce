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
                    <h4>Designation</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('designations.index')}}">designation</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
 <!-- /.content-header -->
<section class="content">
    <div class="container-fluid px-2">
        <div class="row">
            <div class="col-md-12 mx-auto">
                <div class="card">
                     <div class="card-header card-info card-outline border-bottom"><h5>Update Designation Details</h5>
                    </div>
                    <div class="card-body">
                         <form action="{{ route('designations.update',$designation->id) }}" method="post">
                            @method('PUT') @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="role"> Designation Name <span class="text-danger">*</span></label>
                                        </div>
                                                    <div class="col-md-8">
                                                        <div class="form-group">

                                                    <input type="text" placeholder="" name="name" class="form-control" value="{{ $designation->name }}">
                                                    @if ($errors->has('name')) <p class="text-danger">{{ $errors->first('name') }}</p> @endif

                                                        </div>
                                                    </div>

                                        <div class="col-md-4">
                                            <label for="role">Description</label>
                                        </div>
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <textarea id="my-input" class="form-control" rows="3" name="description">{{ $designation->description }}</textarea>

                                                        @if ($errors->has('description')) <p class="text-danger">{{ $errors->first('description') }}</p> @endif
                                                    </div>
                                                </div>
                                            </div>


                                             <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                                                <a href="{{ url('/designations') }}" class="btn btn-sm btn-secondary m-r-5 float-right">Back</a>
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

