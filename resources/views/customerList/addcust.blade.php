@extends('layouts.master')
@section('title', 'Sales')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Customer</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Customer</a> </li>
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
                    <div class="card-header text-dark card-info card-outline border-bottom">Add Customer Details</div>
                        <div class="card-body text-dark">
                            <form action="{{url('customers/store')}}" method="post">
                            @csrf
                            <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="company_name">Company Name</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" placeholder="Company Name" name="company_name" class="form-control" id="company_name" value="{{old('company_name')}}">
                                            @if ($errors->has('company_name')) <p class="text-danger">{{ $errors->first('company_name') }}</p> @endif
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="role">Type of Company</label>
                                            <input type="text" placeholder="Type of Company" name="type_of_company" class="form-control" id="role" value="{{old('type_of_company')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="role">Department</label>
                                            <input type="text" placeholder="Department" name="department" class="form-control" id="role" value="{{old('department')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="contact_name">Contact Person name</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" placeholder="Contact Person name" name="contact_name" class="form-control" id="contact_name" value="{{old('contact_name')}}">
                                            @if ($errors->has('contact_name'))
                                                <p class="text-danger">{{ $errors->first('contact_name') }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="mobile_no">Contact No.</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" placeholder="Contact Number" name="mobile_no" class="form-control" id="mobile_no" value="{{old('mobile_no')}}">

                                            @if ($errors->has('mobile_no'))
                                                <p class="text-danger">{{ $errors->first('mobile_no') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="email_id">Email</label> <span class="text-danger">*</span>
                                                <input type="text" placeholder="Email" name="email_id" class="form-control" id="email_id" value="{{old('email_id')}}">
                                                @if ($errors->has('email_id'))
                                                    <p class="text-danger">{{ $errors->first('email_id') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                </div>
                                <div class="row">
                                        
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Address Line 1 </label> <span class="text-danger">*</span>
                                                <input type="text" placeholder="Address Line 1" name="addr1" class="form-control" id="role" value="{{old('addr1')}}">
                                                @if ($errors->has('addr1'))
                                                    <p class="text-danger">{{ $errors->first('addr1') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Address Line 2</label>
                                                <input type="text" placeholder="Address Line 2" name="addr2" class="form-control" id="role" value="{{old('addr2')}}">
                                                @if ($errors->has('addr2'))
                                                    <p class="text-danger">{{ $errors->first('addr2') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        {{-- <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="address">Address</label> <span class="text-danger">*</span>
                                                    <textarea id="address" class="form-control" rows="3" name="address">{{{ old('address') }}}</textarea>
                                                    @if ($errors->has('address'))
                                                        <p class="text-danger">{{ $errors->first('address') }}</p>
                                                    @endif
                                                </div>
                                            </div> --}}
                                            <div class="col-sm-12">
                                            <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                            <a href="{{ route('mycalls.customers') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                                            </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<div>
@endsection
