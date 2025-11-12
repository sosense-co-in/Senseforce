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
                    <h4 class="test">Lead</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('lead.index')}}">Lead</a> </li>
                    <li class="breadcrumb-item"><a href="#">{{ $lead->first_name }}</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<div class="page-body">
    <div class="container-fluid">
        <div class="card mb-2">
            <div class="card-header border-bottom bg-teal">
                <div class="btn-group float-right" role="group" aria-label="Button group">
                    <button data-toggle="modal" data-target="#activity-form" class="btn btn-sm btn-secondary btn-mat"><i class="fa fa-phone"></i> Call</button>
                    <a href="{{ route('lead.edit',$lead->id) }}" class="btn btn-sm btn-warning btn-mat">Edit</a>
                    <a href="{{ url('lead/delete',$lead->id) }}" class="btn btn-sm btn-danger btn-mat">Delete</a>
                </div>
                <h4>{{ $lead->salutation }} {{ $lead->first_name }} {{$lead->last_name}}</h4>
            </div>
            <div class="card-body pb-0">
                <div class="row">
                    <div class="col-sm-3">
                        <h6>Title : </h6>
                        <p class="text-inverse font-weight-bold">{{$lead->title}}</p>
                    </div>
                    <div class="col-sm-3">
                        <h6>Company Name : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ $lead->company_name }}
                        </p>
                    </div>
                    <div class="col-sm-3">
                        <h6>Phone : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ $lead->phone }}
                        </p>
                    </div>
                    {{-- <div class="col-sm-3">
                        <h6>Email : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ $lead->email_id }}
                        </p>
                    </div> --}}
                    <div class="col-sm-3">
                        <h6>Lead Owner : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ $lead->owner['first_name'] }} {{ $lead->owner['last_name'] }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-2">
            <div class="card-body">
                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                    <label class="btn btn-primary lead-status {{ ($lead->lead_status == 'Unqualified')? 'active': '' }}" data-status="Unqualified">
                      <input type="radio" name="options" id="option1" autocomplete="off"> Unqualified
                    </label>
                    <label class="btn btn-primary lead-status {{ ($lead->lead_status == 'New')? 'active': '' }}" data-status="New">
                      <input type="radio" name="options" id="option2" autocomplete="off"> New
                    </label>
                    <label class="btn btn-primary lead-status {{ ($lead->lead_status == 'In Process')? 'active': '' }}" data-status="In Process">
                      <input type="radio" name="options" id="option3" autocomplete="off"> In Process
                    </label>
                    <label class="btn btn-primary lead-status {{ ($lead->lead_status == 'Converted')? 'active': '' }}" data-status="Converted">
                      <input type="radio" name="options" id="option3" autocomplete="off"> Converted
                    </label>
                    <input type="hidden" name="lead-id" id="lead-id" value="{{ $lead->id }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8 pr-0">
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-tabs md-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#activity" role="tab">Activity</a>
                                <div class="slide"></div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#details" role="tab">Details</a>
                                <div class="slide"></div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#quotes" role="tab">Other</a>
                                <div class="slide"></div>
                            </li>
                        </ul>
                        <div class="tab-content card-block px-0">
                            <div class="tab-pane active" id="activity" role="tabpanel">
                                <div class="card latest-update-card">
                                    <div class="card-header">
                                        <h5>Activity</h5>
                                        <div class="card-header-right">
                                        <ul class="list-unstyled card-option">
                                        {{-- <li><i class="fa fa fa-wrench open-card-option"></i></li> --}}
                                        <li><i class="fa fa-window-maximize full-card"></i></li>
                                        <li><i class="fa fa-minus minimize-card"></i></li>
                                        <li><i class="fa fa-refresh reload-card"></i></li>
                                        {{-- <li><i class="fa fa-trash close-card"></i></li> --}}
                                        </ul>
                                        </div>
                                    </div>
                                    <div class="card-block p-1">
                                        <div class="latest-update-box">
                                            @foreach ($lead->calls as $item)
                                            <div class="row p-b-15">
                                                <div class="col-auto text-right update-meta">
                                                    <i class="feather icon-phone bg-simple-c-pink update-icon"></i>
                                                </div>
                                                <div class="col">
                                                    <a href="/calls/{{ $item->id }}"><h6>{{ $item->subject }}</h6></a>
                                                    <p class="text-muted m-b-0">You Logged a Call with {{ $item->new_callable['first_name'] }}</p>
                                                    <p class="text-muted m-b-0 d-inline">{{ $item->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        <div class="text-center">
                                        <a href="#!" class="b-b-primary text-primary">View all </a>
                                        </div>
                                    </div>
                                    </div>

                            </div>
                            <div class="tab-pane" id="details" role="tabpanel">
                                <table class="table table-responsive m-b-0">
                                    <tr>
                                        <th class="social-label b-none ">Lead Status
                                        </th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->lead_status }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Name
                                        </th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->salutation }} {{ $lead->first_name }} {{$lead->last_name}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Suffix
                                        </th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->suffix }} </td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Phone</th>
                                        <td class="social-user-name b-none text-muted">{{ $lead->phone }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Email</th>
                                        <td class="social-user-name b-none text-muted">{{ $lead->email_id }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Mobile</th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->mobile }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Website</th>
                                        <td class="social-user-name b-none text-muted">{{ $lead->website }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Company Name</th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->company_name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Title</th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->title }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Lead Source</th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->lead_source }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Industry</th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->industry }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">No. of Employees</th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->no_of_emp }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Rating</th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->rating }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Description</th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->description }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Contact Owner</th>
                                        <td class="social-user-name b-none  text-muted">{{ $lead->owner['first_name'] }} {{ $lead->owner['last_name'] }}</td>
                                    </tr>
                                </table><hr>
                                <h5 class="card-title">
                                    <i class="fa fa-users"></i>
                                    Address Information ()
                                </h5><hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="border-bottom">Mailing Address</h6>
                                        <p>{{ $lead->addr }}, {{ $lead->city }}, {{ $lead->state }}, {{ $lead->country }}, {{ $lead->zip }} </p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="quotes" role="tabpanel">
                                <div class="card">
                                    <div class="card-header border-bottom py-1">
                                        <h5 class="card-title">System Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <h6>Created On <span class="text-purple">{{ date('d / m / Y h:i a',strtotime($lead->created_at)) }}</span> By <span class="text-purple">{{ $lead->owner['first_name'] }} {{ $lead->owner['last_name'] }}</span> </h6>
                                        <h6>Modified On <span class="text-purple">{{ date('d / m / Y h:i a',strtotime($lead->updated_at)) }}</span> By <span class="text-purple">{{ $lead->modefied_by['first_name'] }} {{ $lead->modefied_by['last_name'] }}</span> </h6>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feed-card">
                    <div class="card-header">
                        <h5>Upcoming & Overdue</h5>
                        <div class="card-header-right">
                            <ul class="list-unstyled card-option">
                                {{-- <li><i class="fa fa fa-wrench open-card-option"></i></li> --}}
                                <li><i class="fa fa-window-maximize full-card"></i></li>
                                <li><i class="fa fa-minus minimize-card"></i></li>
                                <li><i class="fa fa-refresh reload-card"></i></li>
                                {{-- <li><i class="fa fa-trash close-card"></i></li> --}}
                            </ul>
                        </div>
                    </div>
                    <div class="card-block">
                        @foreach ($upcomings as $item)

                        <div class="row m-b-25">
                            <div class="col-auto">
                                <i class="{{ isset($item->location) ? 'fa fa-lg fa-calendar pt-3 text-info' : 'icofont icofont-ui-note text-success' }}"></i>
                            </div>
                            <div class="col">
                                {{-- <input id="my-input" class="form-check-input" type="checkbox" name="" value="true"> --}}
                                <a href="{{ isset($item->location) ? '/meetings/'. $item->id  :'/tasks/'. $item->id }}"><h6 class="m-b-5">{{ $item->subject }}</h6></a>
                                <p class="text-c-pink m-b-0">{{ isset($item->location) ? date('d/m/Y h:i a',strtotime($item->start)) : 'Due on '.date('d/m/Y',strtotime($item->due_date)) }}</p>
                            </div>
                        </div>
                        @endforeach
                        <div class="text-center">
                            <a href="#!" class="b-b-primary text-primary">View all</a>
                        </div>
                    </div>
                </div>
                    <div class="card ">
                    <div class="card-header">
                     <h5>Quick Links</h5>
                    {{-- <div class="card-header-right">
                    <ul class="list-unstyled card-option">
                    <li><i class="fa fa fa-wrench open-card-option"></i></li>
                    <li><i class="fa fa-window-maximize full-card"></i></li>
                    <li><i class="fa fa-minus minimize-card"></i></li>
                    <li><i class="fa fa-refresh reload-card"></i></li>
                    <li><i class="fa fa-trash close-card"></i></li>
                    </ul>
                    </div> --}}
                    </div>
                    <div class="card-block p-1">

                    <div class="text-center">
                    <a href="#!" class="b-b-primary text-primary">View all</a>
                    </div>
                    </div>
                    </div>

            </div>
        </div>
    </div>
</div>
<div id="lead-convert" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg "  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Convert Lead</h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"> <i class="fa fa-times"></i> </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mail-body-content">
                    <div class="row">
                        <div class="col-sm-4">
                            <h5>Account</h5><hr>
                        </div>
                        <div class="col-sm-4">
                            <label for="">Account Name</label>
                            <div class="form-group">
                                <input id="acc_name" class="form-control" type="text" name="" value="{{ $lead->company_name }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <h5>Contact</h5><hr>
                        </div>
                        <div class="col-sm-8">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="">Salutation</label>
                                        <select name="salutation" id="contact_sal" class="form-control" >
                                            <option value="" {{old('salutation')? 'selected': '' }}>--none--</option>
                                            <option value="Mr." {{ ($lead->salutation == 'Mr.')? 'selected': '' }}>Mr.</option>
                                            <option value="Ms." {{ ($lead->salutation == 'Ms.')? 'selected': '' }}>Ms.</option>
                                            <option value="Mrs." {{ ($lead->salutation == 'Mrs.')? 'selected': '' }}>Mrs.</option>
                                            <option value="Dr." {{ ($lead->salutation == 'Dr.')? 'selected': '' }}>Dr.</option>
                                            <option value="Prof." {{ ($lead->salutation == 'Prof.')? 'selected': '' }}>Prof.</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="">First Name</label>
                                    <div class="form-group">
                                    <input id="contact_fname" class="form-control" type="text" name="" value="{{ $lead->first_name }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="">Middle Name</label>
                                    <div class="form-group">
                                        <input id="contact_mname" class="form-control" type="text" name="" value="{{ $lead->middle_name }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="">Last Name</label>
                                    <div class="form-group">
                                        <input id="contact_lname" class="form-control" type="text" name="" value="{{ $lead->last_name }}">
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <label for="">Suffix</label>
                                    <div class="form-group">
                                        <input id="contact_suffix" class="form-control" type="text" name="" value="{{ $lead->suffix }}" >
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-sm-4">
                            <h5>Opportunity</h5><hr>
                        </div>
                        <div class="col-sm-8">
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label for="lead_status">Opportunity Name</label>
                                    <span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="oppt_name" value="{{ $lead->company_name }}- 01">

                                    @if ($errors->has('lead_status'))
                                     <p class="text-danger">{{ $errors->first('lead_status') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <h5>lead</h5><hr>
                        </div>
                        <div class="col-sm-8">
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label for="lead_status">Converted Status</label>
                                    <span class="text-danger">*</span>

                                    <select name="lead_status" id="lead_status" class="form-control">
                                        <option value="Qualified" selected>Qualified</option>
                                    </select>
                                    @if ($errors->has('lead_status'))
                                     <p class="text-danger">{{ $errors->first('lead_status') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" id="lead-convert-submit" class="btn btn-primary btn-sm">Convert</button>
              </div>
        </div>
    </div>
</div>
<div id="lead-converted" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">

                <div class="row">
                    <div class="col-sm-12 text-center mb-4">
                        <h3>Your lead has been convrted </h3>
                        <i class="fa fa-flag p-3 fa-4x text-warning"></i>
                    </div>
                    <div class="col-sm-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Account</h5><hr>
                                <h6>Name : {{ $lead->company_name }}</h6>
                                <h6>Phone : {{ $lead->phone }}</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Contact</h5><hr>
                                <h6 class="card-text">Name : {{  $lead->salutation  }} {{ $lead->first_name }} {{$lead->last_name}}</h6>
                                <h6 class="card-text">Title : {{  $lead->title  }} </h6>
                                <h6 class="card-text">Mobile : {{  $lead->mobile  }} </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Opportunity</h5><hr>
                                <h6>Name : {{ $lead->company_name }}-01</h6>
                                <h6>Stage : Universe</h6>
                                <h6>Amount : --</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col sm-12 text-right">
                        <a href="/lead" class="btn btn-sm btn-primary">Go to leads</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="activity-form" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="my-modal-title">Activities</h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs  tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#call" role="tab">New Call</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#task" role="tab">New Task</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#meeting" role="tab">New Meeting</a>
                    </li>
                </ul>

                <div class="tab-content tabs card-block">
                    <div class="tab-pane active" id="call" role="tabpanel">
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="subject">Subject</label> <span class="text-danger">*</span>
                                    <input id="call_subject" class="form-control" type="text" name="subject">
                                    <span class="form-text text-danger " id="subject-err"></span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="status">Status</label> <span class="text-danger">*</span>
                                    <select class="form-control" id="call_status" name="status">
                                        <option value="" >Select status</option>
                                        <option value="Planned">Planned</option>
                                        <option value="Held">Held</option>
                                        <option value="Not Held">Not Held</option>
                                    </select>
                                    <span class="form-text text-danger " id="status-err"></span>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="account">Contact</label>
                                <div class="form-group">
                                    <select name="" class="form-control" id="call_contact_id" data-info="lead">
                                        {{-- @foreach ($account->contacts as $item) --}}
                                        <option value="{{ $lead->id }}">{{ $lead->salutation }} {{ $lead->first_name }} {{ $lead->last_name }}</option>
                                        {{-- @endforeach --}}
                                    </select>
                                    <span class="form-text text-danger " id="contact-err"></span>

                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select class="form-control" id="call_type" name="type">
                                        <option value="" >Select type</option>
                                        <option value="Inbound">Inbound</option>
                                        <option value="Outbound">Outbound</option>
                                    </select>
                                    @if ($errors->has('type'))
                                        <p class="text-danger">{{ $errors->first('type') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="duration">Duration (in minutes)</label>
                                    <input id="call_duration" class="form-control" type="text" name="duration">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="description">Call Description</label>
                                <textarea id="call_description" class="form-control" rows="3" name="description">{{ old('description') }}</textarea>
                                    @if ($errors->has('description'))
                                        <p class="text-danger">{{ $errors->first('description') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <hr>
                                <button type="submit" class="btn mx-2 btn-primary float-right btn-sm" id="submit-call">Submit</button>
                                <button type="button" class="btn float-right btn-default btn-sm" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="task" role="tabpanel">
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="subject">Subject</label> <span class="text-danger">*</span>
                                    <input id="task_subject" class="form-control" type="text" name="subject">
                                    <span class="form-text text-danger " id="task-subject-err"></span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="task_status">Status</label><span class="text-danger">*</span>
                                    <select class="form-control" id="task_status" name="task_status">
                                        <option value="">Select Status</option>
                                        <option value="Open">Open</option>
                                        <option value="Completed">Completed</option>
                                    </select>
                                    <span class="form-text text-danger " id="task-status-err"></span>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="account">Contact</label>
                                <div class="form-group">
                                    <select name="" class="form-control" id="task_contact_id" data-info="lead">
                                        {{-- @foreach ($account->contacts as $item) --}}
                                        <option value="{{ $lead->id }}">{{ $lead->salutation }} {{ $lead->first_name }} {{ $lead->last_name }}</option>
                                        {{-- @endforeach --}}
                                    </select>
                                    <span class="form-text text-danger " id="task-contact-err"></span>

                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="priority">Priority</label>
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
                                    <label for="dua_date">Due Date</label>
                                    <input id="dua_date" class="form-control datepicker" type="text" name="dua_date">

                                    @if ($errors->has('dua_date'))
                                        <p class="text-danger">{{ $errors->first('dua_date') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="description">Task Description</label>
                                    <textarea id="task_description" class="form-control" rows="3" name="task_description">{{ old('task_description') }}</textarea>
                                    @if ($errors->has('task_description'))
                                        <p class="text-danger">{{ $errors->first('task_description') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <h5>Additional Information</h5>
                            </div><br><br>
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input id="reminder" class="form-check-input" type="checkbox" name="reminder" value="true">
                                    <label for="my-input" class="form-check-label">Set Reminder</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rem_date">Date</label>
                                    <input id="rem_date" class="form-control datepicker" type="text" name="rem_date">

                                    @if ($errors->has('rem_date'))
                                        <p class="text-danger">{{ $errors->first('rem_date') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rem_time">Time</label>
                                    <input id="rem_time" class="form-control timepicker" type="text" name="rem_time">

                                    @if ($errors->has('rem_time'))
                                        <p class="text-danger">{{ $errors->first('rem_time') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <hr>
                                <button type="submit" class="btn mx-2 btn-primary float-right btn-sm" id="submit-task">Submit</button>
                                <button type="button" class="btn float-right btn-default btn-sm" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="meeting" role="tabpanel">
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="subject">Subject</label> <span class="text-danger">*</span>
                                    <input id="meeting_subject" class="form-control" type="text" name="subject">
                                    <span class="form-text text-danger " id="meeting-subject-err"></span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="meeting_status">Status</label><span class="text-danger">*</span>
                                    <select class="form-control" id="meeting_status" name="meeting_status">
                                        <option value="" >Select status</option>
                                        <option value="Planned">Planned</option>
                                        <option value="Held">Held</option>
                                        <option value="Not Held">Not Held</option>
                                    </select>
                                    <span class="form-text text-danger " id="meeting-status-err"></span>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="account">Contact</label>
                                <div class="form-group">
                                    <select name="" class="form-control" id="meeting_contact_id" data-info="lead">
                                        {{-- @foreach ($account->contacts as $item) --}}
                                        <option value="{{ $lead->id }}">{{ $lead->salutation }} {{ $lead->first_name }} {{ $lead->last_name }}</option>
                                        {{-- @endforeach --}}
                                    </select>
                                    <span class="form-text text-danger " id="meeting-contact-err"></span>

                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="account">Related To</label>
                                <div class="form-group">
                                    <select name="account" id="search-account" class="form-control" >
                                    </select>

                                    @if ($errors->has('account'))
                                        <p class="text-danger">{{ $errors->first('account') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="meeting_location">Location</label>
                                    <input id="meeting_location" class="form-control" type="text" name="meeting_location">

                                    @if ($errors->has('meeting_location'))
                                        <p class="text-danger">{{ $errors->first('meeting_location') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-12">
                                <h6><strong> Start </strong></h6>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date">Date</label>
                                    <input id="start_date" class="form-control datepicker" type="text" name="start_date">

                                    @if ($errors->has('start_date'))
                                        <p class="text-danger">{{ $errors->first('start_date') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_time">Time</label>
                                    <input id="start_time" class="form-control timepicker" type="text" name="start_time" value="{{date('h:i a')}}">

                                    @if ($errors->has('start_time'))
                                        <p class="text-danger">{{ $errors->first('start_time') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-12">
                                <h6><strong> End </strong></h6>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date">Date</label>
                                    <input id="end_date" class="form-control datepicker" type="text" name="end_date">

                                    @if ($errors->has('end_date'))
                                        <p class="text-danger">{{ $errors->first('end_date') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_time">Time</label>
                                    <input id="end_time" class="form-control timepicker" type="text" name="end_time" value="{{date('h:i a')}}">

                                    @if ($errors->has('end_time'))
                                        <p class="text-danger">{{ $errors->first('end_time') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea id="meeting_description" class="form-control" rows="3" name="meeting_description">{{ old('meeting_description') }}</textarea>
                                    @if ($errors->has('meeting_description'))
                                        <p class="text-danger">{{ $errors->first('meeting_description') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <h5>Additional Information</h5>
                            </div><br><br>
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input id="meeting_reminder" class="form-check-input" type="checkbox" name="meeting_reminder" value="true">
                                    <label for="my-input" class="form-check-label">Set Reminder</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="meeting_rem_date">Date</label>
                                    <input id="meeting_rem_date" class="form-control datepicker" type="text" name="meeting_rem_date">

                                    @if ($errors->has('meeting_rem_date'))
                                        <p class="text-danger">{{ $errors->first('meeting_rem_date') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="meeting_rem_time">Time</label>
                                    <input id="meeting_rem_time" class="form-control timepicker" type="text" name="meeting_rem_time">

                                    @if ($errors->has('meeting_rem_time'))
                                        <p class="text-danger">{{ $errors->first('meeting_rem_time') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <hr>
                                <button type="submit" class="btn mx-2 btn-primary float-right btn-sm" id="submit-meeting">Submit</button>
                                <button type="button" class="btn float-right btn-default btn-sm" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@section('scripts')
    <script>
    </script>

@endsection
@endsection
