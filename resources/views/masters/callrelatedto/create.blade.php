@extends('layouts.master')

@section('title', 'CallRelatedTo')

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Call Related To</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="{{route('callrelatedto.index')}}">Call Related To</a> </li>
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
                    <div class="card-header card-info card-outline border-bottom">Add Call Related To Details</div>
                    <div class="card-body">

                           <form action="{{route('callrelatedto.store')}}" method="post">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="row">

                                                        <div class="col-md-4">
                                                            <label for="role">Call Related To</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">

                                                            <input type="text" placeholder="Call Related To" name="name" class="form-control" value="{{ old('name') }}">
                                                                @if ($errors->has('name')) <p class="text-danger">{{ $errors->first('name') }}</p> @endif
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <label for="role">Description</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">

                                                                <textarea id="my-input" class="form-control" rows="3" name="description"></textarea>

                                                                @if ($errors->has('description')) <p class="text-danger">{{ $errors->first('description') }}</p> @endif
                                                            </div>
                                                        </div>


                                                    </div>
                                                    <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                                    <a href="{{ route('callrelatedto.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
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

