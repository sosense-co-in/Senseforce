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
        <form action="{{route('lead.store')}}" method="post">
            @csrf
            <div class="card mb-2">
                <div class="card-body text-dark">
                    <h6><b>Lead Information</b></h6><br>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="lead_status">Lead Status</label><span class="text-danger">*</span>
                                <select name="lead_status" id="lead_status" class="form-control">
                                    <option value="" >--none--</option>
                                    <option value="Unqualified" >Unqualified</option>
                                    <option value="New" selected>New</option>
                                    <option value="In Process" >In Process</option>
                                    
                                    
                                </select>
                                @if ($errors->has('lead_status'))
                                 <p class="text-danger">{{ $errors->first('lead_status') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="salutation">Salutation</label><span class="text-danger">*</span>
                                <select name="salutation" id="salutation" class="form-control">
                                    <option value="" {{old('salutation')? 'selected': '' }}>--none--</option>
                                    <option value="Mr." {{old('salutation')? 'selected': '' }}>Mr.</option>
                                    <option value="Ms." {{old('salutation')? 'selected': '' }}>Ms.</option>
                                    <option value="Mrs." {{old('salutation')? 'selected': '' }}>Mrs.</option>
                                    <option value="Dr." {{old('salutation')? 'selected': '' }}>Dr.</option>
                                    <option value="Prof." {{old('salutation')? 'selected': '' }}>Prof.</option>
                                </select>
                                @if ($errors->has('salutation'))
                                 <p class="text-danger">{{ $errors->first('salutation') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="fname">First Name</label><span class="text-danger">*</span>
                                <input id="fname" class="form-control" placeholder="First Name" type="text" name="fname" value="{{ old('fname') }}">
                                
                                @if ($errors->has('fname'))
                                 <p class="text-danger">{{ $errors->first('fname') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="mname">Middle Name</label>
                                <input id="mname" class="form-control" placeholder="Middle Name" type="text" name="mname" value="{{ old('mname') }}">
                            </div>

                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="lname">Last Name</label>
                                <input id="lname" class="form-control" placeholder="Last Name" type="text" name="lname" value="{{ old('lname') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="suffix">Suffix</label>
                                <input id="suffix" class="form-control" placeholder="Suffix" type="text" name="suffix" value="{{ old('suffix') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                                <input id="company_name" class="form-control" placeholder="Company Name" type="text" name="company_name" value="{{ old('company_name') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input id="title" class="form-control" placeholder="Title" type="text" name="title" value="{{ old('title') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="role">Phone</label>
                                <input type="text" placeholder="Phone Number" name="phone" class="form-control" id="role" value="{{old('phone')}}">

                                @if ($errors->has('phone'))
                                <p class="text-danger">{{ $errors->first('phone') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="website">Website</label>
                                <input type="text" placeholder="Website" name="website" class="form-control" id="role" value="{{old('website')}}">
                                <label for="website" class="text-warning">eg. https://www.abc.com</label>
                                @if ($errors->has('website'))
                                    <p class="text-danger">{{ $errors->first('website') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="email">Email Id</label>
                                <input type="text" placeholder="Email Id" name="email" class="form-control" id="role" value="{{old('email')}}">

                                @if ($errors->has('email'))
                                    <p class="text-danger">{{ $errors->first('email') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="mobile">Mobile</label>
                                <input type="text" placeholder="mobile" name="mobile" class="form-control" id="role" value="{{old('mobile')}}">

                                @if ($errors->has('mobile'))
                                    <p class="text-danger">{{ $errors->first('mobile') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="source">Lead Source</label>
                                <select id="source" class="form-control" name="source">
                                    <option value="" {{old('source')? 'selected': '' }}>--none--</option>
                                    <option value="Advertisement" {{old('source')? 'selected': '' }}>Advertisement</option>
                                    <option value="Customer Event" {{old('source')? 'selected': '' }}>Customer Event</option>
                                    <option value="Employee Referral" {{old('source')? 'selected': '' }}>Employee Referral</option>
                                    <option value="Other" {{old('source')? 'selected': '' }}>Other</option>
                                    <option value="Partner" {{old('source')? 'selected': '' }}>Partner</option>
                                    <option value="Purchase List" {{old('source')? 'selected': '' }}>Purchase List</option>
                                    <option value="Website" {{old('source')? 'selected': '' }}>Website</option>
                                    <option value="Webinar" {{old('source')? 'selected': '' }}>Webinar</option>
                                </select>
                                @if ($errors->has('source'))
                                    <p class="text-danger">{{ $errors->first('source') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="industry">Industry</label>
                                <input type="text" placeholder="Industry" name="industry" class="form-control" id="industry" value="{{old('industry')}}">

                                @if ($errors->has('industry'))
                                    <p class="text-danger">{{ $errors->first('industry') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="employees">No. of Employees</label>
                                <input type="text" placeholder="No of Employees" name="employees" class="form-control" id="role" value="{{old('employees')}}">

                                @if ($errors->has('employees'))
                                    <p class="text-danger">{{ $errors->first('employees') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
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
                                <label for="desc">Description</label>
                            <textarea id="desc" class="form-control" name="desc" rows="3">{{ old('desc') }}</textarea>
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
                                    <textarea id="lead_addr" class="form-control" name="lead_addr" rows="3">{{ old('lead_addr') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="lead_city">City</label>
                                        <input type="text" placeholder="City" name="lead_city" class="form-control" id="lead_city" value="{{old('lead_city')}}">
                                        @if ($errors->has('lead_city'))
                                            <p class="text-danger">{{ $errors->first('lead_city') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="lead_state">State</label>
                                        <input type="text" placeholder="State" name="lead_state" class="form-control" id="lead_state" value="{{old('lead_state')}}">
                                        @if ($errors->has('lead_state'))
                                            <p class="text-danger">{{ $errors->first('lead_state') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="lead_country">Country</label>
                                        <input type="text" placeholder="Country" name="lead_country" class="form-control" id="lead_country" value="{{old('lead_country')}}">
                                        @if ($errors->has('lead_country'))
                                            <p class="text-danger">{{ $errors->first('lead_country') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="lead_zip">Zip/Postal Code</label>
                                        <input type="text" placeholder="Zip" name="lead_zip" class="form-control" id="lead_zip" value="{{old('lead_zip')}}">
                                        @if ($errors->has('lead_zip'))
                                            <p class="text-danger">{{ $errors->first('lead_zip') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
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
