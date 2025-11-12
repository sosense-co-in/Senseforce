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
                    <div class="card-header text-dark card-info card-outline border-bottom">Update Customer Details</div>
                        <div class="card-body text-dark">
                              {!! Form::model($customer, ['route' => ['customerList.updatecustomer', $customer->id], 'method' => 'patch']) !!}
                                @method('PUT') @csrf


                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Company Name</label><span class="text-danger">*</span>

                                                {{Form::text('company_name',null,['class'=>'form-control' ,'id' =>'Comp Name', 'placeholder' => 'Company Name'])}}

                                                @if ($errors->has('company_name'))
                                                    <p class="text-danger">
                                                        {{ $errors->first('company_name') }} </p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Type of Company</label>

                                                {{Form::text('type_of_company',null,['class'=>'form-control' ,'id' =>'type_of_company', 'placeholder' => 'Type of Company'])}}

                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Department</label>

                                                {{Form::text('department',null,['class'=>'form-control' ,'id' =>'department', 'placeholder' => 'Department'])}}

                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Contact Person name</label><span class="text-danger">*</span>

                                                {{Form::text('contact_PersonName',null,['class'=>'form-control' ,'id' =>'PersonName', 'placeholder' => 'Person name'])}}

                                                @if ($errors->has('contact_PersonName'))
                                                    <p class="text-danger">
                                                        {{ $errors->first('contact_PersonName') }} </p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Contact No.</label><span class="text-danger">*</span>

                                                {{Form::text('mobile_no',null,['class'=>'form-control' ,'id' =>'number', 'placeholder' => 'Person number'])}}

                                                @if ($errors->has('mobile_no'))
                                                    <p class="text-danger"> {{ $errors->first('mobile_no') }} </p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Email</label><span class="text-danger">*</span>

                                                {{Form::text('email_id',null,['class'=>'form-control' ,'id' =>'email', 'placeholder' => 'Enter Email'])}}

                                                @if ($errors->has('email_id'))
                                                    <p class="text-danger"> {{ $errors->first('email_id') }} </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                       
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Address Line 1 </label> <span class="text-danger">*</span>
                                                <input type="text" placeholder="Address Line 1" name="addr1" class="form-control" id="role" value="{{ $customer->address_line1 }}">
                                                @if ($errors->has('addr1'))
                                                    <p class="text-danger">{{ $errors->first('addr1') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="role">Address Line 2</label>
                                                <input type="text" placeholder="Address Line 2" name="addr2" class="form-control" id="role" value="{{ $customer->address_line2 }}">
                                                @if ($errors->has('addr2'))
                                                    <p class="text-danger">{{ $errors->first('addr2') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        {{-- <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="address">Address</label><span class="text-danger">*</span>
                                                    <textarea id="address" class="form-control" rows="3" name="address">{{ $customer->address }}</textarea>
                                                    @if ($errors->has('address'))
                                                        <p class="text-danger">{{ $errors->first('address') }}</p>
                                                    @endif
                                                </div>
                                            </div> --}}
                                    </div>

                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                                        <a href="{{ route('mycalls.customers') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                                    </div>
                            </div>
                    {!!Form::close()!!}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
