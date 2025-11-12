@extends('layouts.master')
@section('title', 'Lead')
@section('style')

@endsection
@section('content')

<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">New Lead</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('lead.index')}}">Leads</a> </li>
                    <li class="breadcrumb-item"><a href="#">New Lead</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<div class="page-body">
    <div class="container-fluid">
        <form action="{{route('lead.update',$lead->id)}}" method="post" enctype="multipart/form-data">
        @method('PUT')   @csrf
            <div class="card mb-2">
                <div class="card-body text-dark">
                    <h6><b>Lead Information</b></h6>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="lead_status">Lead Status</label>
                                <span class="text-danger">*</span>

                                <select name="lead_status" id="lead_status" class="form-control">
                                    <option value="" {{ ($lead->lead_status == '')? 'selected': '' }}>--none--</option>
                                    <option value="Unqualified" {{ ($lead->lead_status == 'Unqualified')? 'selected': '' }}>Unqualified</option>
                                    <option value="New" {{ ($lead->lead_status == 'New')? 'selected': 'selected' }}>New</option>
                                    <option value="In Process" {{ ($lead->lead_status == 'In Progress')? 'selected': '' }}>In Process</option>
                                    <option value="Converted" {{ ($lead->lead_status == 'Converted')? 'selected': '' }}>Converted</option>
                                    <option value="Qualified" {{ ($lead->lead_status == 'Qualified')? 'selected': '' }}>Qualified</option>
                                </select>
                                @if ($errors->has('lead_status'))
                                 <p class="text-danger">{{ $errors->first('lead_status') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="salutation">Salutation</label>
                                <span class="text-danger">*</span>
                                <select name="salutation" id="salutation" class="form-control" >
                                    <option value="" {{old('salutation')? 'selected': '' }}>--none--</option>
                                    <option value="Mr." {{ ($lead->salutation == 'Mr.')? 'selected': '' }}>Mr.</option>
                                    <option value="Ms." {{ ($lead->salutation == 'Ms.')? 'selected': '' }}>Ms.</option>
                                    <option value="Mrs." {{ ($lead->salutation == 'Mrs.')? 'selected': '' }}>Mrs.</option>
                                    <option value="Dr." {{ ($lead->salutation == 'Dr.')? 'selected': '' }}>Dr.</option>
                                    <option value="Prof." {{ ($lead->salutation == 'Prof.')? 'selected': '' }}>Prof.</option>
                                </select>

                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="fname">First Name</label>
                                <span class="text-danger">*</span>
                                <input id="fname" class="form-control" placeholder="First Name" type="text" name="fname" value="{{ $lead->first_name}}">
                                @if ($errors->has('fname'))
                                 <p class="text-danger">{{ $errors->first('fname') }}</p>
                                @endif
                            </div>

                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="mname">Middle Name</label>
                                <input id="mname" class="form-control" placeholder="Middle Name" type="text" name="mname" value="{{ $lead->middle_name}}">
                                @if ($errors->has('mname'))
                                 <p class="text-danger">{{ $errors->first('mname') }}</p>
                                @endif
                            </div>

                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="lname">Last Name</label>
                                <input id="lname" class="form-control" placeholder="Last Name" type="text" name="lname" value="{{ $lead->last_name}}">
                                @if ($errors->has('lname'))
                                 <p class="text-danger">{{ $errors->first('lname') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="suffix">Suffix</label>
                                <input id="suffix" class="form-control" placeholder="Suffix" type="text" name="suffix" value="{{ $lead->suffix}}">
                                @if ($errors->has('suffix'))
                                 <p class="text-danger">{{ $errors->first('suffix') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                                <span class="text-danger">*</span>
                                <input id="company_name" class="form-control" placeholder="Company Name" type="text" name="company_name" value="{{ $lead->company_name}}">
                                @if ($errors->has('company_name'))
                                    <p class="text-danger">{{ $errors->first('company_name') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input id="title" class="form-control" placeholder="Title" type="text" name="title" value="{{ $lead->title}}">
                            </div>
                            @if ($errors->has('title'))
                                    <p class="text-danger">{{ $errors->first('title') }}</p>
                                @endif
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="role">Phone</label>
                                <input type="text" placeholder="Phone Number" name="phone" class="form-control" id="role" value="{{$lead->phone}}">

                                @if ($errors->has('phone'))
                                <p class="text-danger">{{ $errors->first('phone') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="website">Website</label>
                                <input type="text" placeholder="Website" name="website" class="form-control" id="role" value="{{$lead->website}}">
                                <label for="website" class="text-warning">eg. https://www.abc.com</label>
                                @if ($errors->has('website'))
                                    <p class="text-danger">{{ $errors->first('website') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="email">Email Id</label>
                                <input type="text" placeholder="Email Id" name="email" class="form-control" id="role" value="{{$lead->email_id}}">

                                @if ($errors->has('email'))
                                    <p class="text-danger">{{ $errors->first('email') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="mobile">Mobile</label>
                                <input type="text" placeholder="mobile" name="mobile" class="form-control" id="role" value="{{$lead->mobile}}">

                                @if ($errors->has('mobile'))
                                    <p class="text-danger">{{ $errors->first('mobile') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="source">Lead Source</label>
                                <select id="source" class="form-control" name="source">
                                    <option value="" {{ ($lead->lead_source == '')? 'selected': '' }}>--none--</option>
                                    <option value="Advertisement" {{ ($lead->lead_source == 'Advertisement')? 'selected': '' }}>Advertisement</option>
                                    <option value="Customer Event" {{ ($lead->lead_source == 'Customer Event')? 'selected': '' }}>Customer Event</option>
                                    <option value="Employee Referral" {{ ($lead->lead_source == 'Employee Referral')? 'selected': '' }}>Employee Referral</option>
                                    <option value="Other" {{ ($lead->lead_source == 'Other')? 'selected': '' }}>Other</option>
                                    <option value="Partner" {{ ($lead->lead_source == 'Partner')? 'selected': '' }}>Partner</option>
                                    <option value="Purchase List" {{ ($lead->lead_source == 'Purchase List')? 'selected': '' }}>Purchase List</option>
                                    <option value="Website" {{ ($lead->lead_source == 'Website')? 'selected': '' }}>Website</option>
                                    <option value="Webinar" {{ ($lead->lead_source == 'Webinar')? 'selected': '' }}>Webinar</option>
                                </select>
                                @if ($errors->has('source'))
                                    <p class="text-danger">{{ $errors->first('source') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="industry">Industry</label>
                                <input type="text" placeholder="Industry" name="industry" class="form-control" id="industry" value="{{$lead->industry}}">

                                @if ($errors->has('industry'))
                                    <p class="text-danger">{{ $errors->first('industry') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="employees">No. of Employees</label>
                                <input type="text" placeholder="No of Employees" name="employees" class="form-control" id="role" value="{{$lead->no_of_emp}}">

                                @if ($errors->has('employees'))
                                    <p class="text-danger">{{ $errors->first('employees') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="rating">Rating</label>
                                <select id="rating" class="form-control" name="rating">
                                    <option value="" {{ ($lead->rating == '' ) ? 'selected': '' }}>--none--</option>
                                    <option value="Hot" {{ ($lead->rating == 'Hot' ) ? 'selected': '' }}>Hot</option>
                                    <option value="Warm" {{ ($lead->rating == 'Warm' ) ? 'selected': '' }}>Warm</option>
                                    <option value="Cold" {{ ($lead->rating == 'Cold' ) ? 'selected': '' }}>Cold</option>
                                </select>
                                @if ($errors->has('rating'))
                                    <p class="text-danger">{{ $errors->first('rating') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="desc">Description</label>
                                <textarea id="desc" class="form-control" name="desc" rows="3">{{$lead->description}}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h6><b>Address Information</b></h6>
                    <div class="row">
                        <div class="col-sm-6 mt-2 p-4">
                            <h6>Address</h6><hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="lead_addr">Street</label>
                                        <textarea id="lead_addr" class="form-control" name="lead_addr" rows="3">{{$lead->addr}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="lead_city">City</label>
                                        <input type="text" placeholder="City" name="lead_city" class="form-control" id="lead_city" value="{{$lead->city}}">
                                        @if ($errors->has('lead_city'))
                                            <p class="text-danger">{{ $errors->first('lead_city') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="lead_state">State</label>
                                        <input type="text" placeholder="State" name="lead_state" class="form-control" id="lead_state" value="{{$lead->state}}">
                                        @if ($errors->has('lead_state'))
                                            <p class="text-danger">{{ $errors->first('lead_state') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="lead_country">Country</label>
                                        <input type="text" placeholder="Country" name="lead_country" class="form-control" id="lead_country" value="{{$lead->country}}">
                                        @if ($errors->has('lead_country'))
                                            <p class="text-danger">{{ $errors->first('lead_country') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="lead_zip">Zip/Postal Code</label>
                                        <input type="text" placeholder="Zip" name="lead_zip" class="form-control" id="lead_zip" value="{{$lead->zip}}">
                                        @if ($errors->has('lead_zip'))
                                            <p class="text-danger">{{ $errors->first('lead_zip') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                        <a href="{{ route('lead.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@section('scripts')
    <script>
    </script>

@endsection
@endsection
