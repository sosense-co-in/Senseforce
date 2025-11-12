@extends('layouts.master')
@section('title', 'Calls')
@section('style')

@endsection
@section('content')

<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Add Call</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('calls.index')}}">Calls</a> </li>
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
                <form action="{{route('calls.store')}}" method="post">
                            @csrf
                <div class="card mb-2">
                    <div class="card-header">
                        <div class="card-title">
                            <h5>Call Information</h5>
                        </div>
                    </div>
                    <div class="card-block text-dark">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="subject">Subject</label>
                                    <input type="text" placeholder="Subject" name="subject" class="form-control" id="subject" value="{{ old('subject') }}">
                                    @if ($errors->has('subject'))
                                        <p class="text-danger">{{ $errors->first('subject') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="call_date">Call Date</label>
                                    <input id="call_date" class="form-control datepicker" type="text" name="call_date" value="{{ old('call_date') }}" placeholder="Call Date">
                                    @if ($errors->has('call_date'))
                                        <p class="text-danger">{{ $errors->first('call_date') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="" {{old('status')? 'selected': '' }} >Select status</option>
                                        <option value="Planned" {{old('status')? 'selected': '' }}>Planned</option>
                                        <option value="Held" {{old('status')? 'selected': '' }}>Held</option>
                                        <option value="Not Held" {{old('status')? 'selected': '' }}>Not Held</option>
                                    </select>
                                    @if ($errors->has('status'))
                                        <p class="text-danger">{{ $errors->first('status') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="call_type">Type</label>
                                    <select class="form-control" id="call_type" name="call_type">
                                        <option value="" {{old('type')? 'selected': '' }} >Select type</option>
                                        <option value="Inbound" {{old('type')? 'selected': '' }}>Inbound</option>
                                        <option value="Outbound" {{old('type')? 'selected': '' }}>Outbound</option>
                                    </select>
                                    @if ($errors->has('type'))
                                        <p class="text-danger">{{ $errors->first('type') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="duration">Duration (in minutes)</label>
                                    <input id="duration" class="form-control" type="text" name="duration">

                                    @if ($errors->has('duration'))
                                        <p class="text-danger">{{ $errors->first('duration') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="rating">Rating</label>
                                    <select id="rating" class="form-control" name="rating">
                                        <option value="" {{old('rating')? 'selected': '' }}>--none--</option>
                                        <option value="Hot" {{old('rating')? 'selected': '' }}>Hot</option>
                                        <option value="Warm" {{old('rating')? 'selected': '' }}>Warm</option>
                                        <option value="Cold" {{old('rating')? 'selected': '' }}>Cold</option>
                                    </select>
                                    @if ($errors->has('rating'))
                                        <p class="text-danger">{{ $errors->first('rating') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="description">Call Description</label>
                                    <textarea id="description" class="form-control" rows="3" name="description">{{ old('description') }}</textarea>
                                    @if ($errors->has('description'))
                                        <p class="text-danger">{{ $errors->first('description') }}</p>
                                    @endif
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
                <div class="card mb-2">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="custom-control custom-checkbox">
                                    <input id="is_followup" class="term custom-control-input" type="checkbox" name="is_followup"  value="true" {{ old('is_followup') == true ? 'checked': '' }}>
                                    <label for="is_followup" class="custom-control-label">Followup</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="custom-control custom-checkbox">
                                    <input id="is_meeting" class="term custom-control-input" type="checkbox" name="is_meeting"  value="true" {{ old('is_meeting') == true ? 'checked': '' }}>
                                    <label for="is_meeting" class="custom-control-label">Meeting</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="custom-control custom-checkbox">
                                    <input id="is_task" class="term custom-control-input" type="checkbox" name="is_task"  value="true" {{ old('is_task') == true ? 'checked': '' }}>
                                    <label for="is_task" class="custom-control-label">Task</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4" id="form-container">
                        <div class="row">
                            <div class="col-md-6" >
                                <div class="card border" id="followup-inputs">
                                    <div class="card-header">
                                        <h5>Folloup Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="followup-date">Followup Date</label>
                                                    <input id="followup-date" class="form-control datepicker" type="text" name="followup_date" value="{{ old('followup_date') }}" placeholder="Followup Date">
                                                    @error('followup_date')
                                                     <p class="text-danger">{{ $errors->first('followup_date') }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="followup-time">Followup Time</label>
                                                    <input id="followup-time" class="form-control timepicker" type="text" name="followup_time" value="{{ old('followup_time') }}" placeholder="Followup time">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card border" id="task-inputs">
                                    <div class="card-header">
                                        <h5>Task Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="task-subject">Task Subject</label><span class="text-danger">*</span>
                                                    <input type="text" placeholder="Subject" name="task_subject" class="form-control" id="task-subject" value="{{ old('task_subject') }}">
                                                    @if ($errors->has('task_subject'))
                                                        <p class="text-danger">{{ $errors->first('task_subject') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="priority">Priority</label><span class="text-danger">*</span>
                                                    <select class="form-control" id="priority" name="priority">
                                                        <option value="" {{old('priority')? 'selected': '' }} >Select priority</option>
                                                        <option value="Low" {{old('priority')? 'selected': '' }}>Low</option>
                                                        <option value="High" {{old('priority')? 'selected': '' }}>High</option>
                                                        <option value="Normal" {{old('priority')? 'selected': '' }}>Normal</option>
                                                    </select>
                                                    @if ($errors->has('priority'))
                                                        <p class="text-danger">{{ $errors->first('priority') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="dua_date">Due Date</label><span class="text-danger">*</span>
                                                    <input id="dua_date"  class="form-control datepicker" type="text" name="dua_date" placeholder="Due Date">
                                                    @if ($errors->has('dua_date'))
                                                        <p class="text-danger">{{ $errors->first('dua_date') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6" id="meeting-inputs">
                                <div class="card border">
                                    <div class="card-header">
                                        <h5>Meeting Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="meeting-subject">Meeting Subject</label><span class="text-danger">*</span>
                                                    <input type="text" placeholder="Meeting Subject" name="meeting_subject" class="form-control" id="meeting-subject" value="{{ old('meeting_subject') }}">
                                                    @if ($errors->has('meeting_subject'))
                                                        <p class="text-danger">{{ $errors->first('meeting_subject') }}</p>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <h6><strong>Meeting Start </strong></h6>
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label for="start_date">Date</label>
                                                        <input id="start_date" class="form-control datepicker" type="text" name="start_date" placeholder="Start Date" value="{{ old('start_date') }}">

                                                        @if ($errors->has('start_date'))
                                                        <p class="text-danger">{{ $errors->first('start_date') }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label for="start_time">Time</label>
                                                        <input id="start_time" class="form-control timepicker" type="text" name="start_time" value="{{date('h:i a')}}">

                                                        @if ($errors->has('start_time'))
                                                        <p class="text-danger">{{ $errors->first('start_time') }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <h6><strong>Meeting End </strong></h6>
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label for="end_date">Date</label>
                                                        <input id="end_date" class="form-control datepicker" type="text" name="end_date" value="{{ old('end_date') }}" placeholder="End Date">

                                                        @if ($errors->has('end_date'))
                                                        <p class="text-danger">{{ $errors->first('end_date') }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label for="end_time">Time</label>
                                                        <input id="end_time" class="form-control timepicker" type="text" name="end_time" value="{{date('h:i a')}}">

                                                        @if ($errors->has('end_time'))
                                                        <p class="text-danger">{{ $errors->first('end_time') }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="location">Location</label>
                                                    <input id="location" class="form-control" type="text" placeholder="Location" value="{{ old('location') }}" name="location">

                                                    @if ($errors->has('location'))
                                                        <p class="text-danger">{{ $errors->first('location') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-2">
                    <div class="card-header">
                        <div class="card-title">
                            <h5>Contact Information</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-radio mb-2">
                                    <div class="radio radio-inline">
                                        <label>
                                            <input type="radio"  {{(old('is_existing') == '0') ? 'checked' : ''}}  class="cust" id="new"  name="is_existing" value="0" checked>
                                            <i class="helper"></i>New Customer
                                        </label>
                                    </div>
                                    <div class="radio radio-inline">
                                        <label>
                                            <input type="radio" id="existing" name="is_existing" class="cust" {{(old('is_existing') == '1') ? 'checked' : ''}}  value="1">
                                            <i class="helper"></i>Existing Customer
                                        </label>
                                    </div>

                                </div>

                            </div>
                            <div class="col-sm-12" id="search-cust">
                                <label for="contact_id">Search Contact</label>
                                <span class="text-danger">*</span>
                                <div class="form-group">
                                    <select name="contact_id" id="search-contacts" class="form-control" >
                                    </select>
                                @if ($errors->has('contact_id')) <p class="help-block">{{ $errors->first('contact_id') }}</p> @endif
                                </div>
                            </div>
                            <div class="col-sm-12" id="new-cust">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="salutation">Salutation</label><span class="text-danger">*</span>
                                            <select name="salutation" id="" class="form-control">
                                                <option value="" >--none--</option>
                                                <option value="Mr." {{ (old('salutation') == 'Mr.')?'selected':'' }}>Mr.</option>
                                                <option value="Ms." {{ (old('salutation') == 'Ms.')?'selected':'' }}>Ms.</option>
                                                <option value="Mrs." {{ (old('salutation') == 'Mrs.')?'selected':'' }}>Mrs.</option>
                                                <option value="Dr." {{ (old('salutation') == 'Dr.')?'selected':'' }}>Dr.</option>
                                                <option value="Prof." {{ (old('salutation') == 'Prof.')?'selected':'' }}>Prof.</option>
                                            </select>
                                            @if ($errors->has('salutation'))
                                                <p class="text-danger help-block">{{ $errors->first('salutation') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="first_name">First Name</label> <span class="text-danger">*</span>
                                            <input id="first_name" class="form-control" placeholder="First Name" type="text" name="first_name" value="{{old('first_name')}}">
                                            @if ($errors->has('first_name'))
                                                <p class="help-block text-danger">{{ $errors->first('first_name') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="middle_name">Middle Name</label>
                                            <input id="middle_name" class="form-control" placeholder="Middle Name" type="text" name="middle_name" value="{{old('middle_name')}}">
                                        </div>

                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="last_name">Last Name</label> <span class="text-danger">*</span>
                                            <input id="last_name" class="form-control" placeholder="Last Name" type="text" name="last_name" value="{{old('last_name')}}">
                                            @if ($errors->has('last_name'))
                                                <p class="text-danger">{{ $errors->first('last_name') }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="company_name">Company Name</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" id="company_name" class="form-control" name="company_name" value="{{ old('company_name') }}">
                                            @if ($errors->has('company_name'))
                                                <p class="text-danger">{{ $errors->first('company_name') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="title">Designation</label>
                                            <input id="title" class="form-control" placeholder="Designation" type="text" name="title" value="{{old('title')}}">
                                            @if ($errors->has('title'))
                                                <p class="text-danger">{{ $errors->first('title') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="department">Department</label>
                                            <input id="department" class="form-control" placeholder="Department" type="text" name="department" value="{{old('department')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="phone">Phone</label>
                                            <input type="text" placeholder="Phone Number" name="phone" class="form-control" id="phone" value="{{old('phone')}}">

                                            @if ($errors->has('phone'))
                                            <p class="text-danger">{{ $errors->first('phone') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="fax_no">Fax No.</label>
                                            <input type="text" placeholder="Fax No." name="fax_no" class="form-control" id="fax_no" value="{{old('fax_no')}}">

                                            @if ($errors->has('fax_no'))
                                                <p class="text-danger">{{ $errors->first('fax_no') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="email_id">Email Id</label>
                                            <input type="text" placeholder="Email Id" name="email_id" class="form-control" id="email_id" value="{{old('email_id')}}">

                                            @if ($errors->has('email_id'))
                                                <p class="text-danger">{{ $errors->first('email_id') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="mobile">Mobile</label>
                                            <input type="text" placeholder="mobile" name="mobile" class="form-control" id="mobile" value="{{old('mobile')}}">

                                            @if ($errors->has('mobile'))
                                                <p class="text-danger">{{ $errors->first('mobile') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="website">Website</label>
                                            <input type="text" placeholder="Website" name="website" class="form-control" id="website" value="{{old('website')}}">

                                            @if ($errors->has('website'))
                                                <p class="text-danger">{{ $errors->first('website') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="type">Type</label>
                                            <select id="type" class="form-control" name="cust_type">
                                                <option value="">--none--</option>
                                                <option value="Analyst">Analyst</option>
                                                <option value="Competitor">Competitor</option>
                                                <option value="Customer">Customer</option>
                                                <option value="Investor">Investor</option>
                                                <option value="Partner">Partner</option>
                                                <option value="Prospect">Prospect</option>
                                                <option value="Reseller">Reseller</option>
                                                <option value="Integrator">Integrator</option>
                                                <option value="Other">Other</option>
                                            </select>
                                            @if ($errors->has('type'))
                                                <p class="text-danger">{{ $errors->first('type') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="industry">Industry</label>
                                            <input type="text" placeholder="Industry" name="industry" class="form-control" id="industry" value="{{old('industry')}}">

                                            @if ($errors->has('industry'))
                                                <p class="text-danger">{{ $errors->first('industry') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="employees">Employees</label>
                                            {{-- <span class="text-danger">*</span> --}}
                                            <input type="text" placeholder="No of Employees" name="employees" class="form-control" id="employees" value="{{old('employees')}}">

                                            @if ($errors->has('employees'))
                                                <p class="text-danger">{{ $errors->first('employees') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="sales_turnover">Sales Turnover</label>
                                            {{-- <span class="text-danger">*</span> --}}
                                            <input type="text" placeholder="Sales Turnover" name="sales_turnover" class="form-control" id="sales_turnover" value="{{old('sales_turnover')}}">

                                            @if ($errors->has('sales_turnover'))
                                                <p class="text-danger">{{ $errors->first('sales_turnover') }}</p>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="card mb-2" id="address-block">
                    <div class="card-header">
                        <div class="card-title">
                            <h5>Address Information</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <h6>Mailing Address</h6><hr>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="mail_addr">Mailing Street</label>
                                            <textarea id="mail_addr" class="form-control" name="mail_addr" rows="3">{{old('mail_addr')}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label for="mail_city">Mailing City</label>
                                            <input type="text" placeholder="Mailing City" name="mail_city" class="form-control" id="mail_city" value="{{old('mail_city')}}">
                                            @if ($errors->has('mail_city'))
                                                <p class="text-danger">{{ $errors->first('mail_city') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="mail_state">Mailing State</label>
                                            <input type="text" placeholder="Mailing State" name="mail_state" class="form-control" id="mail_state" value="{{old('mail_state')}}" >
                                            @if ($errors->has('mail_state'))
                                                <p class="text-danger">{{ $errors->first('mail_state') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label for="mail_country">Mailing Country</label>
                                            <input type="text" placeholder="Mailing Country" name="mail_country" class="form-control" id="mail_country" value="{{old('mail_country')}}">
                                            @if ($errors->has('mail_country'))
                                                <p class="text-danger">{{ $errors->first('mail_country') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="mail_zip">Mailing Zip/Postal Code</label>
                                            <input type="text" placeholder="Mailing Zip" name="mail_zip" class="form-control" id="mail_zip" value="{{old('mail_zip')}}">
                                            @if ($errors->has('mail_zip'))
                                                <p class="text-danger">{{ $errors->first('mail_zip') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5>Additional Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-check">
                                    <input id="create-oppt" class="form-check-input" type="checkbox" name="is_oppt" value="true" {{ old('is_oppt') == true ? 'checked': '' }}>
                                    <label for="create-oppt" class="form-check-label">Create Opportunity</label>
                                </div>
                            </div>
                            <div class="col-sm-12" id="oppt-inputs">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="name">Opportunity Name</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" placeholder="Name" name="name" class="form-control" id="name" value="{{ old('name') }}">
                                            @if ($errors->has('name'))
                                                <p class="text-danger">{{ $errors->first('name') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="stage">Stage</label>
                                            <span class="text-danger">*</span>
                                            <select class="form-control" id="stage" name="stage">
                                                <option value="" {{old('stage')? 'selected': '' }} >Select Stage</option>
                                                <option value="Universe" {{old('stage')? 'selected': '' }}>Universe</option>
                                                <option value="Market" {{old('stage')? 'selected': '' }}>Market</option>
                                                <option value="Working" {{old('stage')? 'selected': '' }}>Working</option>
                                                <option value="Buying" {{old('stage')? 'selected': '' }}>Buying</option>
                                            </select>
                                            @if ($errors->has('stage'))
                                                <p class="text-danger">{{ $errors->first('stage') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="amount">Amount (Rs.)</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" placeholder="Amount" name="amount" class="form-control" id="amount" value="{{old('amount')}}">

                                            @if ($errors->has('amount'))
                                                <p class="text-danger">{{ $errors->first('amount') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="probability">Probability(%)</label>
                                            <input type="text" placeholder="Probability(%)" name="probability" class="form-control" id="probability" value="{{old('probability')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="type">Business Type</label>
                                            <select name="busi_type" id="business_type" class="form-control">
                                                <option value="" {{old('type')? 'selected': '' }}>--none--</option>
                                                <option value="Existing Business" {{old('type')? 'selected': '' }}>Existing Business</option>
                                                <option value="New Business" {{old('type')? 'selected': '' }}>New Business</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="closed_date">Close Date</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" placeholder="Close Date" name="closed_date" class="form-control datepicker" id="closed_date" value="{{old('closed_date')}}">

                                            @if ($errors->has('closed_date'))
                                                <p class="text-danger">{{ $errors->first('closed_date') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-sm-8">
                                        <div class="form-group">
                                            <label for="opp-desc">Opportunity Description</label>
                                            <textarea id="opp-desc" class="form-control" name="opp_desc" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                <a href="{{ route('calls.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                            </div>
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
$(function(){
        var date=new Date();
    $('#closed_date').datepicker({
            format: 'yyyy-mm-dd',
            language: 'en',
            // startDate : new Date('2015-01-01'),
            endDate :  date,
            autoclose:true,
            todayHighlidht:true,
            clearBtn: true,
            // todayBtn: true

        });

    // Initialize call_date datepicker
    $('#call_date').datepicker({
            format: 'yyyy-mm-dd',
            language: 'en',
            endDate : date,
            autoclose:true,
            todayHighlidht:true,
            clearBtn: true
        });

});
    </script>

@endsection
@endsection
