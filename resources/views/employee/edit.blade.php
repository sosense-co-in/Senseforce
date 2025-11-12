@extends('layouts.master')
@section('title', 'Organizations')
@section('style')
<style>
.card-header .fa {
  transition: .3s transform ease-in-out;
}

.card-header .collapsed .fa {
  transform: rotate(90deg);
}
.card{
    margin-bottom: 10px;
}
.card .card-header{
    padding: 20px 20px;
    border-bottom: 1px solid #f1f1f1;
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
                    <h4 class="test">Update Employee Profile</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('employees.index')}}">Employees</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
<form action="{{ route('employees.update',$emp->id) }}" method="post" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="card">
        <h5 class="card-header">
            <a data-toggle="collapse" href="#basic-info" aria-expanded="true" aria-controls="basic-info" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                    <h5>Basic Information</h5>
            </a>
        </h5>
        <div id="basic-info" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
            {{-- @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <ul>
                            <li>
                                {{ $error }}
                            </li>
                        </ul>
                    @endforeach
            @endif --}}
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="first_name">First Name <span class="text-danger">*</span> </label>
                        <input id="first_name" class="form-control" type="text" name="first_name" value="{{ $emp->first_name }}">
                            @if ($errors->has('first_name'))
                            <span class=" text-danger">{{$errors->first('first_name')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="middle_name">Middle Name</label>
                            <input id="middle_name" class="form-control" type="text" name="middle_name" value="{{ $emp->middle_name }}">
                            @if ($errors->has('middle_name'))
                            <span class=" text-danger">{{$errors->first('middle_name')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="last_name">Last Name <span class="text-danger">*</span></label>
                            <input id="last_name" class="form-control" type="text" name="last_name" value="{{ $emp->last_name }}">
                            @if ($errors->has('last_name'))
                            <span class=" text-danger">{{$errors->first('last_name')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="email">Email Id <span class="text-danger">*</span></label>
                            <input id="email" class="form-control" type="text" name="email" value="{{ $emp->email }}">
                            @if ($errors->has('email'))
                            <span class=" text-danger">{{$errors->first('email')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="mobile">Mobile Number <span class="text-danger">*</span></label>
                            <input id="mobile" class="form-control" type="text" name="mobile" value="{{ $emp->mobile }}">
                            @if ($errors->has('mobile'))
                            <span class=" text-danger">{{$errors->first('mobile')}}</span>
                            @endif
                        </div>
                    </div>
                    {{-- <div class="col-sm-3">
                        <div class="form-group">
                            <label for="system_id">System Id <span class="text-danger">*</span></label>
                            <input id="system_id" class="form-control" type="text" name="system_id" value="{{ $emp->system_id }}">
                            @if ($errors->has('system_id'))
                            <span class=" text-danger">{{$errors->first('system_id')}}</span>
                            @endif
                        </div>
                    </div> --}}
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="profile_pic">Profile Image </label>
                            <input id="profile_pic" class="form-control" type="file" name="profile_pic" value="{{ old('profile_pic') }}">
                            @if ($errors->has('profile_pic'))
                            <span class=" text-danger">{{$errors->first('profile_pic')}}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <a data-toggle="collapse" href="#employment" aria-expanded="true" aria-controls="employment" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                <h5>Work Details</h5>
            </a>
        </div>
        <div id="employment" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3">
                        {!! Form::label('organization', 'Organization') !!}
                        <span class="text-danger">*</span>
                        {!! Form::select('organization', $org, $emp->fk_org_id, ['class'=>'form-control','placeholder' => 'Please Select']) !!}
                        @if ($errors->has('organization'))
                        <span class=" text-danger">{{$errors->first('organization')}}</span>
                        @endif
                    </div>
                    <div class="col-sm-3">
                        {!! Form::label('department', 'Department') !!}
                        <span class="text-danger">*</span>
                        {!! Form::select('department', $dept, $emp->fk_department_id, ['class'=>'form-control','placeholder' => 'Please Select']) !!}
                        @if ($errors->has('department'))
                        <span class=" text-danger">{{$errors->first('department')}}</span>
                        @endif
                    </div>
                    <div class="col-sm-3">
                        {!! Form::label('designation', 'Designation') !!}
                        <span class="text-danger">*</span>
                        {!! Form::select('designation', $designations,  $emp->fk_designation_id, ['class'=>'form-control','placeholder' => 'Please Select']) !!}
                        @if ($errors->has('designation'))
                        <span class=" text-danger">{{$errors->first('designation')}}</span>
                        @endif
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="date_of_joining">Data Of Joining</label>
                            <span class="text-danger">*</span>
                            <input id="date_of_joining" class="form-control datepicker" type="text" name="date_of_joining" value="{{ $emp->date_of_joining }}">
                            @if ($errors->has('date_of_joining'))
                            <span class=" text-danger">{{$errors->first('date_of_joining')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        {!! Form::label('source_of_hire', 'Source Of Hire') !!}
                        {!! Form::select('source_of_hire',$sourceofhires , $emp->fk_source_of_hire_id, ['class'=>'form-control','placeholder' => 'Please Select']) !!}
                    </div>
                    <div class="col-sm-3">
                        {!! Form::label('status', 'Employee Status') !!}
                        <span class="text-danger">*</span>
                        {!! Form::select('status', $empStatus, $emp->fk_emp_status_id, ['class'=>'form-control','placeholder' => 'Please Select']) !!}
                        @if ($errors->has('status'))
                        <span class=" text-danger">{{$errors->first('status')}}</span>
                        @endif
                    </div>
                    <div class="col-sm-3">
                        {!! Form::label('role', 'Role') !!}
                        <span class="text-danger">*</span>
                        {!! Form::select('roles[]', $roles,explode(',',$emp->roles), ['class'=>'form-control','multiple'=>'true','id'=>'roles']) !!}
                        @if ($errors->has('roles'))
                        <span class=" text-danger">{{$errors->first('roles')}}</span>
                        @endif
                    </div>

                    <div class="col-sm-3">
                        {!! Form::label('Managers', 'Managers') !!}
                        <span class="text-danger">*</span>
                        {!! Form::select('managers[]', [], $emp->managers, ['class'=>'form-control','multiple'=>'true','id'=>'managers']) !!}
                        <input type="hidden" name="emp_id" id="emp_id" value="{{ $emp->id }}">
                        @if ($errors->has('managers'))
                        <span class=" text-danger">{{$errors->first('managers')}}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <h5 class="card-header">
            <a data-toggle="collapse" href="#personal" aria-expanded="true" aria-controls="personal" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                <h5>Personal Details</h5>
            </a>
        </h5>
        <div id="personal" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="father_name">Father Name</label>
                            <input id="father_name" class="form-control" type="text" name="father_name" value="{{ $emp->father_name }}">
                            @if ($errors->has('father_name'))
                            <span class=" text-danger">{{$errors->first('father_name')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="mother_name">Mother Name</label>
                            <input id="mother_name" class="form-control" type="text" name="mother_name" value="{{ $emp->mother_name }}">
                            @if ($errors->has('mother_name'))
                            <span class=" text-danger">{{$errors->first('mother_name')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="alt_mobile">Alternate Mobile No</label>
                            <input id="alt_mobile" class="form-control" type="text" name="alt_mobile" value="{{ $emp->alt_mobile_no ?? old('alt_email') }}">
                            @if ($errors->has('alt_mobile'))
                            <span class=" text-danger">{{$errors->first('alt_mobile')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="alt_email">Alternate Email Id</label>
                            <input id="alt_email" class="form-control" type="text" name="alt_email" value="{{ $emp->alt_email_id ?? old('alt_email') }}">
                            @if ($errors->has('alt_email'))
                            <span class=" text-danger">{{$errors->first('alt_email')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="date_of_birth">Date Of Birth</label> <span class="text-danger">*</span>
                            <input id="date_of_birth" class="form-control datepicker" type="text" name="date_of_birth" value="{{ $emp->date_of_birth }}">
                            @if ($errors->has('date_of_birth'))
                            <span class=" text-danger">{{$errors->first('date_of_birth')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        {!! Form::label('gender', 'Gender') !!}
                        {!! Form::select('gender', [''=>'Select Gendor','Male'=>'Male','Female'=>'Female'], $emp->gender, ['class'=>'form-control']) !!}
                        @if ($errors->has('gender'))
                        <span class=" text-danger">{{$errors->first('gender')}}</span>
                        @endif
                    </div>
                    <div class="col-sm-3">
                        {!! Form::label('marital_status', 'Marital Status') !!}
                        {!! Form::select('marital_status', [''=>'Select Marital Status','Single'=>'Single','Married'=>'Married'], $emp->marital_status, ['class'=>'form-control']) !!}

                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="spouse_name">Spouse Name</label>
                            <input id="spouse_name" class="form-control" type="text" name="spouse_name" value="{{ $emp->spouse_name }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card-header">
                                <h5 class="">Permanent Address</h5>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="permanent_addr1">Address Line1</label>
                                    <input id="permanent_addr1" class="form-control" type="text" name="permanent_addr1" value="{{ $emp->permanent_addr1 }}">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="permanent_addr2">Address Line2</label>
                                    <input id="permanent_addr2" class="form-control" type="text" name="permanent_addr2" value="{{ $emp->permanent_addr2 }}">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    {!! Form::label('fk_country_id1', 'Country') !!}
                                    {!! Form::select('fk_country_id1', $countries, $emp->fk_country1_id, ['class'=>'form-control','placeholder'=>'Select Country','id'=>'country-perm']) !!}
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    {!! Form::label('fk_state1_id', 'State') !!}
                                    {!! Form::select('fk_state1_id', [''=>'Select State'], $emp->fk_state1_id, ['class'=>'form-control search-state','id'=>'state-perm','data-desc'=>'perm']) !!}
                                    @if($emp->state)
                                        <input type="hidden" name="perm_state_id" id="perm_state_id" value="{{ $emp->state->id }}">
                                        <input type="hidden" name="perm_state_name" id="perm_state_name" value="{{ $emp->state->name }}">
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    {!! Form::label('fk_city1_id', 'City') !!}
                                    {!! Form::select('fk_city1_id', [''=>'Select City'], $emp->fk_city1_id, ['class'=>'form-control select-city','data-desc'=>'perm','id'=>'city-perm']) !!}
                                    
                                    @if($emp->state)
                                        <input type="hidden" name="perm_city_id" id="perm_city_id" value="{{ $emp->city->id }}">
                                        <input type="hidden" name="perm_city_name" id="perm_city_name" value="{{ $emp->city->name }}">
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="permanent_pincode">Pin Code</label>
                                    <input id="permanent_pincode" class="form-control" type="text" name="permanent_pincode" value="{{ $emp->permanent_pincode ?? old('permanent_pincode') }}">
                                    @if ($errors->has('permanent_pincode'))
                                    <span class=" text-danger">{{$errors->first('permanent_pincode')}}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="card-header">
                            <h5 class=" ">Correspondence Address</h5>
                            <div class="custom-control custom-checkbox ml-5 d-inline-block">
                            <input id="same-address" class="custom-control-input" type="checkbox" name="is_permanent" value="true" @if ($emp->same_as_permanent == 1) checked @endif>
                                <label for="same-address" class="custom-control-label" style="cursor:pointer">Same as Permanent</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="temp_addr1">Address Line1</label>
                                    <input id="temp_addr1" class="form-control" type="text" name="temp_addr1" value="{{ $emp->temp_addr1 }}">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="temp_addr2">Address Line2</label>
                                    <input id="temp_addr2" class="form-control" type="text" name="temp_addr2" value="{{ $emp->temp_addr2 }}">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    {!! Form::label('fk_country2_id', 'Country') !!}
                                    {!! Form::select('fk_country2_id', $countries, $emp->fk_country2_id, ['class'=>'form-control','placeholder'=>'Select Country','id'=>'country-temp']) !!}
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    {!! Form::label('fk_state2_id', 'State') !!}
                                    {!! Form::select('fk_state2_id', [''=>'Select State'], null, ['class'=>'form-control search-state','id'=>'state-temp','data-desc'=>'temp']) !!}
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    {!! Form::label('fk_city2_id', 'City') !!}
                                    {!! Form::select('fk_city2_id', [''=>'Select City','Single'=>'Single','Married'=>'Married'], null, ['class'=>'form-control select-city','data-desc'=>'temp','id'=>'city-temp']) !!}
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="temp_pincode">Pin Code</label>
                                    <input id="temp_pincode" class="form-control" type="text" name="temp_pincode" value="{{ $emp->temp_pincode }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <a data-toggle="collapse" href="#work-history" aria-expanded="true" aria-controls="work-history" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                <h5>Work History</h5>
            </a>
        </div>
        <div id="work-history" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div id="work-history-form" class="demo-wrap">
                    {{-- <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="job_title">Job Title</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="to_date">To Date</label>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="description">Description</label>
                            </div>
                        </div>
                    </div> --}}
                    @if (!empty($emp->workHistories))
                    @foreach ($emp->workHistories as $item)
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                            <input id="company_name" class="form-control" type="text" name="company_name[]" value="{{ $item->company_name }}" placeholder="Company Name">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="job_title" class="form-control test" type="text" name="job_title[]" value="{{ $item->job_title }}" placeholder="Job Title">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="from_date" class="form-control datepicker" type="text" name="from_date[]" value="{{ $item->from_date }}"  placeholder="From Date">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="to_date" class="form-control datepicker" type="text" name="to_date[]" value="{{ $item->to_date }}"  placeholder="To Date">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <textarea name="description[]" id="" cols="3" rows="1" class="form-control" value="" placeholder="Something about job">{{ $item->description }}</textarea>
                            </div>
                        </div>

                            {{-- <a href="#" class="clone"><i class="fa fa-plus"></i></a> --}}
                            <a href="{{ url('/delete-work-history/'.$item->id) }}" class="mx-2"><i class="fa fa-trash"></i> </a>

                    </div>
                    @endforeach
                    @endif

                    <div class="row toclone">
                        <div class="col-sm-2">
                            <div class="form-group">
                            <input id="company_name" class="form-control" type="text" name="company_name[]" value="{{ old('company_name[]') }}" placeholder="Company Name">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="job_title" class="form-control test" type="text" name="job_title[]" value="{{ old('job_title[]') }}" placeholder="Job Title">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="from_date" class="form-control datepicker" type="text" name="from_date[]" value="{{ old('from_date[]') }}"  placeholder="From Date">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="to_date" class="form-control datepicker" type="text" name="to_date[]" value="{{ old('to_date[]') }}"  placeholder="To Date">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <textarea name="description[]" id="" cols="3" rows="1" class="form-control" value="{{ old('description[]') }}" placeholder="Something about job"></textarea>
                            </div>
                        </div>

                            <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                            <a href="#" class="delete mx-2"><i class="fa fa-minus"></i> </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <a data-toggle="collapse" href="#education" aria-expanded="true" aria-controls="education" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                    <h5>Education</h5>
            </a>
        </div>
        <div id="education" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div id="education-form" class="demo-wrap">
                    {{-- <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="job_title">Job Title</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="to_date">To Date</label>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="description">Description</label>
                            </div>
                        </div>
                    </div> --}}
                    @if (!empty($emp->education))
                    @foreach ($emp->education as $item)
                    <div class="row ">
                        <div class="col-sm-2">
                            <div class="form-group">
                            {!! Form::select('education[]', $degrees, $item->education_id, ['class'=>'form-control']) !!}
                            {{-- <input id="company_name" class="form-control" type="text" name="company_name[]" value="{{ old('company_name[]') }}" placeholder="Company Name"> --}}
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="school_name" class="form-control test" type="text" name="school_name[]" value="{{ $item->school_name }}" placeholder="School Name">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="field_of_study" class="form-control" type="text" name="field_of_study[]" value="{{ $item->field_of_study }}"  placeholder="Field of Study">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="date_of_completion" class="form-control" type="text" name="date_of_completion[]" value="{{ $item->date_of_completion }}"  placeholder="Year of Passing">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <textarea name="additional_note[]" id="" cols="3" rows="1" class="form-control" value="" placeholder="Something about education">{{ $item->additional_note }}</textarea>
                            </div>
                        </div>
                            {{-- <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                            <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a> --}}
                            <a href="{{ url('/delete-education/'.$item->id) }}" class="mx-2"><i class="fa fa-trash"></i> </a>
                    </div>
                    @endforeach
                    @endif

                    <div class="row toclone">
                        <div class="col-sm-2">
                            <div class="form-group">
                            {!! Form::select('education[]', $degrees, null, ['class'=>'form-control','placeholder'=>'Select Degree']) !!}
                            {{-- <input id="company_name" class="form-control" type="text" name="company_name[]" value="{{ old('company_name[]') }}" placeholder="Company Name"> --}}
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="school_name" class="form-control test" type="text" name="school_name[]" value="{{ old('school_name[]') }}" placeholder="School Name">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="field_of_study" class="form-control" type="text" name="field_of_study[]" value="{{ old('field_of_study[]') }}"  placeholder="Field of Study">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="date_of_completion" class="form-control" type="text" name="date_of_completion[]" value="{{ old('date_of_completion[]') }}"  placeholder="Year of Passing">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <textarea name="additional_note[]" id="" cols="3" rows="1" class="form-control" value="{{ old('additional_note[]') }}" placeholder="Something about education"></textarea>
                            </div>
                        </div>
                            <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                            <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <a data-toggle="collapse" href="#dependant" aria-expanded="true" aria-controls="dependant" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                    <h5>Dependant</h5>
            </a>
        </div>
        <div id="dependant" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div id="dependant-form" class="demo-wrap">
                    {{-- <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="job_title">Job Title</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="to_date">To Date</label>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="description">Description</label>
                            </div>
                        </div>
                    </div> --}}
                    @if (!empty($emp->dependants))
                    @foreach ($emp->dependants as $item)
                    <div class="row ">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input id="full_name" class="form-control" type="text" name="full_name[]" value="{{ $item->name }}" placeholder="Full Name">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <input id="ralation" class="form-control test" type="text" name="ralation[]" value="{{ $item->ralation }}" placeholder="Relation">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="rel_birth_date" class="form-control datepicker" type="text" name="rel_birth_date[]" value="{{ $item->date_of_birth }}"  placeholder="Date of Birth">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="rel_contact_no" class="form-control" type="text" name="rel_contact_no[]" value="{{ $item->contact_no }}"  placeholder="Contact No">
                            </div>
                        </div>

                            {{-- <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                            <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a> --}}
                            <a href="{{ url('/delete-dependants/'.$item->id) }}" class="mx-2"><i class="fa fa-trash"></i> </a>
                    </div>
                    @endforeach
                    @endif
                    <div class="row toclone">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input id="full_name" class="form-control" type="text" name="full_name[]" value="{{ old('full_name[]') }}" placeholder="Full Name">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <input id="ralation" class="form-control test" type="text" name="ralation[]" value="{{ old('ralation[]') }}" placeholder="Relation">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="rel_birth_date" class="form-control datepicker" type="text" name="rel_birth_date[]" value="{{ old('rel_birth_date[]') }}"  placeholder="Date of Birth">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="rel_contact_no" class="form-control" type="text" name="rel_contact_no[]" value="{{ old('rel_contact_no[]') }}"  placeholder="Contact No">
                            </div>
                        </div>

                            <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                            <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <a data-toggle="collapse" href="#contact" aria-expanded="true" aria-controls="contact" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                    <h5>Emergency Contact</h5>
            </a>
        </div>
        <div id="contact" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div id="emer-contact-form" class="demo-wrap">
                    {{-- <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="job_title">Job Title</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="to_date">To Date</label>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="description">Description</label>
                            </div>
                        </div>
                    </div> --}}
                    @if (!empty($emp->emergency))
                    @foreach ($emp->emergency as $item)
                    <div class="row ">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input id="emer_full_name" class="form-control" type="text" name="emer_full_name[]" value="{{ $item->name }}" placeholder="Full Name">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="emr_ralation" class="form-control test" type="text" name="emr_ralation[]" value="{{ $item->ralation }}" placeholder="Relation">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="emer_contact_no" class="form-control" type="text" name="emer_contact_no[]" value="{{ $item->contact_no }}"  placeholder="Contact No">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <textarea name="emer_address[]" id="" cols="3" rows="2" class="form-control" value="" placeholder="Address">{{ $item->address }}</textarea>
                            </div>
                        </div>
                            {{-- <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                            <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a> --}}
                            <a href="{{ url('/delete-emergency/'.$item->id) }}" class="mx-2"><i class="fa fa-trash"></i> </a>
                    </div>
                    @endforeach
                    @endif

                    <div class="row toclone">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input id="emer_full_name" class="form-control" type="text" name="emer_full_name[]" value="{{ old('emer_full_name[]') }}" placeholder="Full Name">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="emr_ralation" class="form-control test" type="text" name="emr_ralation[]" value="{{ old('emr_ralation[]') }}" placeholder="Relation">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="emer_contact_no" class="form-control" type="text" name="emer_contact_no[]" value="{{ old('emer_contact_no[]') }}"  placeholder="Contact No">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <textarea name="emer_address[]" id="" cols="3" rows="2" class="form-control" value="{{ old('emer_address[]') }}" placeholder="Address"></textarea>
                            </div>
                        </div>
                            <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                            <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <a data-toggle="collapse" href="#bank-details" aria-expanded="true" aria-controls="bank-details" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                    <h5>Bank Details</h5>
            </a>
        </div>
        <div id="bank-details" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="bank_name">Bank Name  </label>
                        <input id="bank_name" class="form-control" type="text" name="bank_name" value="{{ $emp->bank_name }}">
                            @if ($errors->has('bank_name'))
                            <span class=" text-danger">{{$errors->first('bank_name')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="account_no">Account No</label>
                            <input id="account_no" class="form-control" type="text" name="account_no" value="{{ $emp->account_no }}">
                            @if ($errors->has('account_no'))
                            <span class=" text-danger">{{$errors->first('account_no')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="branch_name">Branch Name </label>
                            <input id="branch_name" class="form-control" type="text" name="branch_name" value="{{ $emp->branch_name }}">
                            @if ($errors->has('branch_name'))
                            <span class=" text-danger">{{$errors->first('branch_name')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="ifsc_code">IFSC Code </label>
                            <input id="ifsc_code" class="form-control" type="text" name="ifsc_code" value="{{ $emp->ifsc_code }}">
                            @if ($errors->has('ifsc_code'))
                            <span class=" text-danger">{{$errors->first('ifsc_code')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="pan_no">PAN No </label>
                            <input id="pan_no" class="form-control" type="text" name="pan_no" value="{{ $emp->pan_no }}">
                            @if ($errors->has('pan_no'))
                            <span class=" text-danger">{{$errors->first('pan_no')}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="adhar_no">Adhar No </label>
                            <input id="adhar_no" class="form-control" type="text" name="adhar_no" value="{{ $emp->adhar_no }}">
                            @if ($errors->has('adhar_no'))
                            <span class=" text-danger">{{$errors->first('adhar_no')}}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <button class="btn btn-primary float-right">Submit</button>
        <a href="{{ route('employees.index') }}" class="btn btn-default mx-2 float-right">Cancel</a>
        </div>
    </div>
    </form>
</div>
@endsection
@section('scripts')

@endsection
