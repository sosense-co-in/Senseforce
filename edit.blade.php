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
                    <h4>Edit Price List</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('priceLists.index')}}">Price List</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
 <!-- /.content-header -->
<section class="content">
    <div class="container-fluid px-2">
        <div class="card">
            <div class="card-header card-info card-outline border-bottom">
                <h5>Update Price List Details</h5>
            </div>
            <div class="card-body">
                <form action="{{route('priceLists.update',$price->id )}}" method="post" enctype="multipart/form-data">
                                    @csrf @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="name">Product Title</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <input type="text" placeholder="Product Title" name="name" class="form-control" value="{{ $price->name }}">
                                        @if ($errors->has('name')) <p class="help-block">{{ $errors->first('name') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="category">Product Categories</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        {!! Form::select('category', $categories, $price->category_id, ['class'=>'form-control','placeholder'=>'Select Category']) !!}
                                        @if ($errors->has('category')) <p class="help-block">{{ $errors->first('category') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="type">Product Type</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        {!! Form::select('type', $types, $price->product_type_id, ['class'=>'form-control','placeholder'=>'Select Type']) !!}
                                        @if ($errors->has('type')) <p class="help-block">{{ $errors->first('type') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="brand">Company Name</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        {!! Form::select('brand', $brands, $price->brand_name_id, ['class'=>'form-control','placeholder'=>'Select Company Name']) !!}
                                        @if ($errors->has('brand')) <p class="help-block">{{ $errors->first('brand') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="voltageTypes">Voltage Category</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        {!! Form::select('voltageTypes',$voltageTypes, $price->voltage_id, ['class'=>'form-control','placeholder'=>'Select Voltage type']) !!}
                                        @if ($errors->has('voltageTypes')) <p class="help-block">{{ $errors->first('voltageTypes') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="catalogue">Price List</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <input type="file" placeholder="Select File" name="catalogue" class="form-control" value="{{ old('catalogue') }}">
                                        @if ($errors->has('catalogue')) <p class="help-block">{{ $errors->first('catalogue') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="brochure">Product Catalogue</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <input type="file" placeholder="Product Title" name="brochure" class="form-control" value="{{ old('brochure') }}">
                                        @if ($errors->has('brochure')) <p class="help-block">{{ $errors->first('brochure') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="brochure">Product Manual</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <input type="file" placeh   older="Product Title" name="manual" class="form-control" value="{{ old('manual') }}">
                                        @if ($errors->has('manual')) <p class="help-block">{{ $errors->first('manual') }}</p> @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="brochure">Product Drawing</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <input type="file" placeholder="Product Title" name="drawing" class="form-control" value="{{ old('drawing') }}">
                                        @if ($errors->has('drawing')) <p class="help-block">{{ $errors->first('drawing') }}</p> @endif
                                    </div>
                                </div>
                                {{-- <div class="col-md-4">
                                    <label for="role">Description</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">

                                        <textarea id="my-input" class="form-control" rows="3" name="description"></textarea>

                                        @if ($errors->has('description')) <p class="help-block">{{ $errors->first('description') }}</p> @endif
                                    </div>
                                </div> --}}
                            </div>
                            <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                            <a href="{{ url('/priceLists') }}" class="btn btn-sm btn-secondary m-r-5 float-right">Back</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

