@extends('layouts.master')
@section('title', 'Add City')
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
                    <h4 class="test">City</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('city.index')}}">City </a> </li>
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
                    <div class="card-header text-dark card-info card-outline border-bottom">Add City Details</div>
                        <div class="card-body text-dark">
                        <form action="{{route('city.store')}}" method="post">
                         @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="role"> State Name</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                    {!! Form::select('state', $state,null, ['class'=>'form-control','placeholder'=>'Select state']) !!}
                                                    @if ($errors->has('name')) <p class="help-block">{{ $errors->first('name') }}</p> @endif


                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="role">City Name</label>
                                        </div>
                                        <div class="col-md-8">
                                                <div class="form-group">
                                                        <input type="text" placeholder="city" name="name" class="form-control" id="role">
                                                        @if ($errors->has('name')) <p class="help-block">{{ $errors->first('name') }}</p> @endif
                                                    </div>
                                    </div>
                                    <div class="col-sm-12">
                                            <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                            <a href="{{ route('city.index') }}" class="btn btn-sm btn-dark float-right m-r-5">Back</a>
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
