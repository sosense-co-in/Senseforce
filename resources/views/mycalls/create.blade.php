@extends('layouts.master')
@section('title', 'Add Mycalls')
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
                    <h4 class="test">MyCalls</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('mycalls.index')}}">MyCalls </a> </li>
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
                <form action="{{route('mycalls.store')}}" method="post">
                            @csrf
                <div class="card mb-2">
                    <div class="card-block text-dark">
                        <h6><b>Call Details</b></h6><br>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="call_date">Call Date</label>
                                    <span class="text-danger">*</span>
                                    <input type="text" placeholder="Call Date" name="call_date" class="form-control datepicker" id="call_date" value="{{ old('call_date') }}">
                                    @if ($errors->has('call_date'))
                                        <p class="text-danger">{{ $errors->first('call_date') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                <label for="role">Call Type</label>
                                    <select class="form-control" id="call_type" name="call_type">
                                        <option value="" {{old('call_type')? 'selected': '' }} >Select Type</option>
                                        <option value="Cold" {{old('call_type')? 'selected': '' }}>Cold</option>
                                        <option value="Warm" {{old('call_type')? 'selected': '' }}>Warm</option>
                                        <option value="Hot/Lead" {{old('call_type')? 'selected': '' }}>Hot/Lead</option>

                                    </select>
                                    @if ($errors->has('call_type'))
                                        <p class="text-danger">{{ $errors->first('call_type') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::label('call_status', 'Opportunities') !!}
                                    <span class="text-danger">*</span>
                                    {!! Form::select('call_status', $callstatus, null, ['class'=>'form-control','placeholder' => 'Please Select']) !!}
                                    @if ($errors->has('call_status'))
                                    <span class="text-danger">
                                        {{$errors->first('call_status')}}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="visit_type">Visit Type</label>
                                    <select class="form-control" id="visit_type" name="visit_type">
                                        <option value="" {{old('visit_type')? 'selected': '' }} >Select Type</option>
                                        <option value="Telephone" {{old('visit_type')? 'selected': '' }}>Telephone</option>
                                        <option value="Visit" {{old('visit_type')? 'selected': '' }}>Visit</option>
                                        <option value="Inward Call" {{old('visit_type')? 'selected': '' }}>Inward Call</option>

                                    </select>
                                    @if ($errors->has('visit_type'))
                                        <p class="text-danger">{{ $errors->first('visit_type') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="role">Subject <span class="text-danger">*</span></label>
                                <input type="text" placeholder="Subject" name="subject" class="form-control" value="{{ old('subject') }}" id="role">
                                    @if ($errors->has('subject'))
                                        <p class="text-danger">{{ $errors->first('subject') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group row">
                                    <label for="hours" class="col-sm-12">Duration(Hours:Minutes)</label>
                                <input type="text" placeholder="Hours"  name="hours" class="form-control col-sm-5 ml-2"  id="hours"  value="{{ old('hours') }}">
                                <input type="text" placeholder="Minutes"  name="minute" class="form-control col-sm-5 ml-2"  id="minute"  value="{{ old('minute') }}">

                                <!-- {!!Form::select('minute',['1'=>'15','2'=>'30','3'=>'45'], old('minutes'),['class'=>'form-control ml-2 col-sm-5 d-inline', 'placeholder'=>'Select Minute', 'id'=>'minute'])!!} -->
                                    {{-- <select id="my-select" class="form-control ml-2 col-sm-5 d-inline" name="minutes">
                                        <option value="" {{ old('minutes')? 'selected' : '' }}>Minutes</option>
                                        <option value="1" {{ old('minutes')? 'selected' : '' }}> 5</option>
                                        <option value="2" {{ old('minutes')? 'selected' : '' }}>10</option>
                                    </select> --}}
                                    @if ($errors->has('minutes'))
                                        <p class="text-danger">{{ $errors->first('minutes') }}</p>
                                    @endif
                                    @if ($errors->has('hours'))
                                        <p class="text-danger">{{ $errors->first('hours') }}</p>
                                    @endif
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::label('related_to', 'Related To') !!}
                                    <span class="text-danger">*</span>
                                    {!! Form::select('related_to', $relatedto, old('related_to'), ['class'=>'form-control','placeholder' => 'Please Select']) !!}
                                    @if ($errors->has('related_to'))
                                    <span class=" text-danger">
                                        {{$errors->first('related_to')}}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="followup_date">FollowUp Date</label>
                                <input type="text" placeholder="FollowUp Date" name="followup_date" class="form-control followup" id="followup_date" value="{{ old('followup_date') }}">
                                    @if ($errors->has('followup_date'))
                                        <p class="text-danger">{{ $errors->first('followup_date') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product">Products to be Pitched</label>
                                <textarea id="product" class="form-control" rows="3" name="product">{{ old('product') }}</textarea>
                                    @if ($errors->has('product'))
                                        <p class="text-danger">{{ $errors->first('product') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role">Call Description</label>
                                <textarea id="description" class="form-control" rows="3" name="description">{{ old('description') }}</textarea>
                                    @if ($errors->has('description'))
                                        <p class="text-danger">{{ $errors->first('description') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h6><b>Customer Details</b></h6><br>

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-radio">

                                    <div class="radio radio-inline">
                                        <label>
                                            <input type="radio"  {{(old('radio') == '0') ? 'checked' : ''}}  class="cust" id="new"  name="radio" value="0" checked>
                                            <i class="helper"></i>New Customer
                                        </label>
                                    </div>
                                    <div class="radio radio-inline">
                                        <label>
                                            <input type="radio" id="existing" name="radio" class="cust" {{(old('radio') == '1') ? 'checked' : ''}}  value="1">
                                            <i class="helper"></i>Existing Customer
                                        </label>
                                    </div>

                                </div>

                            </div>
                            <div class="col-sm-4 mt-4 d-none" id="search-cust">
                                <div class="form-group">
                                    {!! Form::label('customer', 'Search Company or Customer Name') !!}
                            <span class="text-danger">*</span>
                            {!! Form::select('customer', [''=>'Company or Customer Name'], null, ['class'=>'form-control search-customer','id'=>'search-customer','data-desc'=>'perm']) !!}
                                    @if ($errors->has('customer')) <p class="text-danger">{{ $errors->first('customer') }}</p> @endif
                                </div>

                            </div>
                        </div>
                        <div class="row" id="new-cust">
                            <div class="col-md-4 mt-2">
                                <div class="form-group">
                                    <label for="role">Company Name</label>
                                    <span class="text-danger">*</span>
                                    <input type="text" placeholder="Company Name" name="company_name" class="form-control" id="role" value="{{old('company_name')}}">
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
                                    <label for="customer_type">Customer Type</label>
                                    <select class="form-control" id="customer_type" name="customer_type">
                                        <option value="" {{old('customer_type')? 'selected': '' }} >Select Type</option>
                                        <option value="Contractor" {{old('customer_type')? 'selected': '' }}>Contractor</option>
                                        <option value="Consultant" {{old('customer_type')? 'selected': '' }}>Consultant</option>
                                        <option value="End Customer" {{old('customer_type')? 'selected': '' }}>End Customer</option>

                                    </select>
                                    @if ($errors->has('customer_type'))
                                        <p class="text-danger">{{ $errors->first('customer_type') }}</p>
                                    @endif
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
                                    <label for="role">Contact Person name</label>
                                    <span class="text-danger">*</span>
                                    <input type="text" placeholder="Contact Person name" name="contact_name" class="form-control" id="role" value="{{old('contact_name')}}" >
                                    @if ($errors->has('contact_name'))
                                        <p class="text-danger">{{ $errors->first('contact_name') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="role">Email</label>
                                    <input type="text" placeholder="Email" name="email_id" class="form-control" id="role" value="{{old('email_id')}}">
                                    @if ($errors->has('email_id'))
                                        <p class="text-danger">{{ $errors->first('email_id') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="role">Contact No.</label>
                                    <span class="text-danger">*</span>
                                    <input type="text" placeholder="Contact Number" name="mobile_no" class="form-control" id="role" value="{{old('mobile_no')}}">

                                    @if ($errors->has('mobile_no'))
                                        <p class="text-danger">{{ $errors->first('mobile_no') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="landline_no">LandLine No.</label>
                                    <input type="text" placeholder="LandLine Number" name="landline_no" class="form-control" id="landline_no" value="{{old('landline_no')}}">
                                </div>
                            </div>
                            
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

                                        <label for="address">Address </label><span class="text-muted"> ( full address )</span>
                                        <span class="text-danger">*</span>
                                        <textarea id="address" class="form-control" rows="3" name="address">{{old('address')}}</textarea>
                                        @if ($errors->has('address'))
                                            <p class="text-danger">{{ $errors->first('address') }}</p>
                                        @endif
                                    </div>
                            </div> --}}
                        </div>
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                            <a href="{{ route('mycalls.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                        </div>
                    </div>
                </div>

            </form>
            </div>
        </div>
    </div>
</div>

@section('scripts')
    <script>
    let d = new Date;

console.log(d.getMonth() + '/' + d.getDate() + '/' + d.getFullYear());

    $('.followup').datepicker({
        autoclose: true,
        format: 'yyyy-mm-dd',
        startDate: d
        });

    </script>

@endsection
@endsection
