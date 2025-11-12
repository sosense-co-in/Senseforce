@extends('layouts.master')

@section('title', 'Employee Education')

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

                    <h4 class="test">Employee Education</h4>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="page-header-breadcrumb">

                <ul class="breadcrumb-title">

                    <li class="breadcrumb-item">

                        <a href="/home"> <i class="feather icon-home"></i> </a>

                    </li>

                    <li class="breadcrumb-item"><a href="{{route('educations.index')}}">Employee Education</a> </li>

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

                    <div class="card-header text-dark card-info card-outline border-bottom"><h5> Add Education Details</h5></div>

                        <div class="card-body text-dark">

                        <form action="{{route('educations.store')}}" method="post">

                            @csrf

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="row">

                                        <div class="col-md-4">

                                            <label for="role">Education Name</label>

                                        </div>

                                        <div class="col-md-8">

                                            <div class="form-group">

                                                <input type="text" placeholder="Education" name="name" class="form-control" id="role">

                                                 @if ($errors->has('name')) <p class="text-danger">{{ $errors->first('name') }}</p> @endif

                                               

                                            </div>

                                        </div>

                                        <div class="col-md-4">

                                            <label for="role">Description </label>

                                        </div>

                                        <div class="col-md-8">

                                            <div class="form-group">

                                             <textarea name="description" id="" cols="3" rows="2" class="form-control" placeholder="Description"></textarea>

                                             @if ($errors->has('description')) <p class="text-danger">{{ $errors->first('description') }}</p> @endif

                                        </div>

                                    </div>

                                    <div class="col-sm-12">

                                            <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>

                                            <a href="{{ url('/educations') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>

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

