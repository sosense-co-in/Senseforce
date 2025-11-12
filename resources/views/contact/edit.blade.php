@extends('layouts.master')
@section('title', 'Contact')
@section('style')

@endsection
@section('content')

<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Contact</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('contact.index')}}">Contact</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<div class="page-body">
    <div class="container-fluid">
        <form action="{{route('contact.update',$contact->id)}}"  method="post" enctype="multipart/form-data">
            @csrf     @method('PUT')
            <div class="card mb-2">
                <div class="card-body text-dark">
                    <h6><b>Contact Information</b></h6><br>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="salutation">Salutation</label><span class="text-danger">*</span>
                                <select name="salutation" id="" class="form-control">
                                    <option value="" >--none--</option>
                                    <option value="Mr." {{ ($contact->salutation == 'Mr.')?'selected':'' }}>Mr.</option>
                                    <option value="Ms." {{ ($contact->salutation == 'Ms.')?'selected':'' }}>Ms.</option>
                                    <option value="Mrs." {{ ($contact->salutation == 'Mrs.')?'selected':'' }}>Mrs.</option>
                                    <option value="Dr." {{ ($contact->salutation == 'Dr.')?'selected':'' }}>Dr.</option>
                                    <option value="Prof." {{ ($contact->salutation == 'Prof.')?'selected':'' }}>Prof.</option>
                                </select>
                                @if ($errors->has('salutation'))
                                    <p class="text-danger">{{ $errors->first('salutation') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="first_name">First Name</label> <span class="text-danger">*</span>
                                <input id="first_name" class="form-control" placeholder="First Name" type="text" name="first_name" value="{{ $contact->first_name }}">
                            
                            @if ($errors->has('first_name'))
                                <p class="text-danger">{{ $errors->first('first_name') }}</p>
                            @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="middle_name">Middle Name</label>
                                <input id="middle_name" class="form-control" placeholder="Middle Name" type="text" name="middle_name" value="{{ $contact->middle_name }}">
                            </div>

                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="last_name">Last Name</label> <span class="text-danger">*</span>
                                <input id="last_name" class="form-control" placeholder="Last Name" type="text" name="last_name" value="{{$contact->last_name}}">
                           
                            @if ($errors->has('last_name'))
                                <p class="text-danger">{{ $errors->first('last_name') }}</p>
                            @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="suffix">Suffix</label>
                                <input id="suffix" class="form-control" placeholder="Suffix" type="text" name="suffix" value="{{ $contact->suffix }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="account_id">Account Name</label>
                                <span class="text-danger">*</span>
                                <select name="account_id" id="search-account" class="form-control" >
                                </select>
                                @if ($errors->has('account_id'))
                                    <p class="text-danger">{{ $errors->first('account_id') }}</p>
                                @endif
                                <input type="hidden" name="selected_account" id="account" data-account-name="{{ $contact->account['name'] }}" value="{{ $contact->account['id'] }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="title">Title</label><span class="text-danger">*</span>
                                <input id="title" class="form-control" placeholder="Title" type="text" name="title" value="{{ $contact->title }}">
                                @if ($errors->has('title'))
                                    <p class="text-danger">{{ $errors->first('title') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="department">Department</label>
                                <input id="department" class="form-control" placeholder="Department" type="text" name="department" value="{{ $contact->department }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" placeholder="Phone Number" name="phone" class="form-control" id="role" value="{{ $contact->phone }}">

                                @if ($errors->has('phone'))
                                <p class="text-danger">{{ $errors->first('phone') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fax_no">Fax No.</label>
                                <input type="text" placeholder="Fax No." name="fax_no" class="form-control" id="role" value="{{ $contact->fax_no }}">

                                @if ($errors->has('fax_no'))
                                    <p class="text-danger">{{ $errors->first('fax_no') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email_id">Email Id</label>
                                <input type="text" placeholder="Email Id" name="email_id" class="form-control" id="role" value="{{ $contact->email_id }}">

                                @if ($errors->has('email_id'))
                                    <p class="text-danger">{{ $errors->first('email_id') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="mobile">Mobile</label>
                                <input type="text" placeholder="mobile" name="mobile" class="form-control" id="mobile" value="{{ $contact->mobile }}">

                                @if ($errors->has('mobile'))
                                    <p class="text-danger">{{ $errors->first('mobile') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" class="form-control" name="description" rows="3">{{ $contact->description }}</textarea>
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
                            <h6>Mailing Address</h6><hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="mail_addr">Mailing Street</label>
                                        <textarea id="mail_addr" class="form-control" name="mail_addr" rows="3">{{ $contact->mail_addr }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="mail_city">Mailing City</label>
                                        <input type="text" placeholder="Mailing City" name="mail_city" class="form-control" id="mail_city" value="{{ $contact->mail_city }}">
                                        @if ($errors->has('mail_city'))
                                            <p class="text-danger">{{ $errors->first('mail_city') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="mail_state">Mailing State</label>
                                        <input type="text" placeholder="Mailing State" name="mail_state" class="form-control" id="mail_state" value="{{ $contact->mail_state }}" >
                                        @if ($errors->has('mail_state'))
                                            <p class="text-danger">{{ $errors->first('mail_state') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="mail_country">Mailing Country</label>
                                        <input type="text" placeholder="Mailing Country" name="mail_country" class="form-control" id="mail_country" value="{{ $contact->mail_country }}">
                                        @if ($errors->has('mail_country'))
                                            <p class="text-danger">{{ $errors->first('mail_country') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="mail_zip">Mailing Zip/Postal Code</label>
                                        <input type="text" placeholder="Mailing Zip" name="mail_zip" class="form-control" id="mail_zip" value="{{ $contact->mail_zip }}">
                                        @if ($errors->has('mail_zip'))
                                            <p class="text-danger">{{ $errors->first('mail_zip') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                        <a href="{{ route('contact.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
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
