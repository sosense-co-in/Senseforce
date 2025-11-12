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
                    <h4>States</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('state.index')}}">State</a> </li>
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
                        <div class="card-header card-info card-outline border-bottom">Update State Details</div>
                            <div class="card-body">
                            <form action="{{ route('state.update',$state->id) }}" method="post">
                                    @method('PUT')   @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="role">Country Name</label>
                                            </div>
                                            <div class="col-md-8">
                                                    <div class="form-group">

                                                                    {!! Form::select('country', $country,$state->fk_country_id, ['class'=>'form-control','placeholder'=>'Select Country']) !!}
                                                                    @if ($errors->has('name')) <p class="help-block">{{ $errors->first('name') }}</p> @endif

                                                                </div>
                                                    </div>
                                            {{-- <div class="col-md-8">
                                                    <div class="form-group">
                                                        <input type="text" placeholder="" name="country_name" class="form-control" id="role">
                                                        @if ($errors->has('country_name')) <p class="help-block">{{ $errors->first('country_name') }}</p> @endif
                                                    </div>
                                            </div> --}}



                                            <div class="col-md-4">
                                                <label for="role">State Name</label>
                                            </div>
                                            <div class="col-md-8">
                                                    <div class="form-group">
                                                        <input type="text" placeholder="" name="name" class="form-control" id="role" value="{{$state->name }}">
                                                        @if ($errors->has('name')) <p class="help-block">{{ $errors->first('name') }}</p> @endif
                                                    </div>
                                            </div>

                                        </div>
                                        <div class="col-sm-12">
                                                <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                                                <a href="{{route('state.index')}}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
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

