@extends('layouts.master')
@section('title', 'Opportunity')
@section('style')

@endsection
@section('content')

<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Opportunity</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('opportunities.index')}}">Opportunity</a> </li>
                    <li class="breadcrumb-item"><a href="#">{{ $oppt->name }}</a> </li>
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
                    <a href="{{ route('opportunities.edit',$oppt->id) }}" class="btn btn-sm btn-warning btn-mat">Edit</a>
                    <a href="{{ url('/oppt/delete',$oppt->id) }}" class="btn btn-sm btn-danger btn-mat">Delete</a>
                </div>
                <h4>{{ $oppt->name }}</h4>
            </div>
            <div class="card-body pb-0">
                <div class="row">
                    <div class="col-sm-3">
                        <h6>Account Name : </h6>
                        <p class="text-inverse font-weight-bold">
                            <a href="/account/{{ $oppt->account['id'] }}">{{ $oppt->account['name'] }}</a>
                        </p>

                    </div>
                    <div class="col-sm-3">
                        <h6>Close Date : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ date('d-M-Y',strtotime($oppt->close_date)) }}
                        </p>
                    </div>
                    <div class="col-sm-3">
                        <h6>Amount : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ $oppt->amount }}
                        </p>
                    </div>
                    <div class="col-sm-3">
                        <h6>Opportunity Owner : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ $oppt->owner['first_name'] }} {{ $oppt->owner['last_name'] }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-2">
            <div class="card-body">
                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                    <label class="btn btn-primary oppt-status {{ ($oppt->stage == 'Universe')? 'active':'' }}" data-status="Universe">
                      <input type="radio" name="options" id="option1" autocomplete="off" > Universe
                    </label>
                    <label class="btn btn-primary oppt-status {{ ($oppt->stage == 'Market')? 'active':'' }}" data-status="Market">
                      <input type="radio" name="options" id="option2" autocomplete="off"> Market
                    </label>
                    <label class="btn btn-primary oppt-status {{ ($oppt->stage == 'Working')? 'active':'' }}" data-status="Working">
                      <input type="radio" name="options" id="option3" autocomplete="off"> Working
                    </label>
                    <label class="btn btn-primary oppt-status {{ ($oppt->stage == 'Buying')? 'active':'' }}" data-status="Buying">
                      <input type="radio" name="options" id="option3" autocomplete="off"> Buying
                    </label>
                    <input type="hidden" name="oppt_id" id="oppt-id" value="{{ $oppt->id }}">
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
                                <a class="nav-link" data-toggle="tab" href="#quotes" role="tab">Quotes</a>
                                <div class="slide"></div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#other" role="tab">Other</a>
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
                                            @foreach ($calls as $item)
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
                                        <th class="social-label b-none p-t-0">Opportunity Name
                                        </th>
                                        <td class="social-user-name b-none p-t-0 text-muted">{{ $oppt->name}}</td>
                                    </tr>

                                    <tr>
                                        <th class="social-label b-none ">Account Name</th>
                                        <td class="social-user-name b-none  text-muted">{{ $oppt->account['name']}}</td>
                                    </tr>

                                    <tr>
                                        <th class="social-label b-none ">Stage</th>
                                        <td class="social-user-name b-none  text-muted">{{ $oppt->stage}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Probability %</th>
                                        <td class="social-user-name b-none  text-muted">{{ $oppt->probability}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Amount</th>
                                        <td class="social-user-name b-none  text-muted">{{ $oppt->amount }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Type</th>
                                        <td class="social-user-name b-none  text-muted">{{ $oppt->type }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Loss Reason</th>
                                        <td class="social-user-name b-none  text-muted">{{ $oppt->loss_reason }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Opportunity Owner</th>
                                        <td class="social-user-name b-none  text-muted">{{ $oppt->owner['first_name'] }} {{ $oppt->owner['last_name'] }}</td>
                                    </tr>
                                </table><hr>
                                <h5 class="card-title">
                                    <i class="fa fa-users"></i>
                                    Additional Information ()
                                </h5><hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="border-bottom">Next Step</h6>
                                        <p>{{ $oppt->next_step }}</p>

                                        <h6 class="border-bottom">Description</h6>
                                        <p>{{ $oppt->description }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="border-bottom">Lead Source</h6>
                                        <p>{{ $oppt->lead_source }}</p>
                                    </div>
                                </div>


                            </div>
                            <div class="tab-pane" id="quotes" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            @foreach ($oppt->quotes as $quote)
                                            <div class="col-md-6">
                                                <div class="card b-l-success business-info services m-b-20">
                                                    <div class="card-header">
                                                        <div class="service-header">
                                                            <a href="/quotations/{{ $quote->id }}">
                                                                <h5 class="card-header-text text-purple">{{ $quote->quotation_no }}</h5>
                                                            </a>
                                                        </div>
                                                        <span class="dropdown-toggle addon-btn text-muted f-right service-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" role="tooltip">
                                                        </span>
                                                        <div class="dropdown-menu dropdown-menu-right b-none services-list">
                                                        <a class="dropdown-item" href="{{ route('quotations.edit',$quote->id) }}"><i class="icofont icofont-edit"></i> Edit</a>
                                                        <a class="dropdown-item" href="/quotation/delete/{{ $quote->id }}"><i class="icofont icofont-ui-delete"></i> Delete</a>
                                                        <a class="dropdown-item" href="#!"><i class="icofont icofont-eye-alt"></i> View</a>
                                                        </div>
                                                    </div>
                                                    <div class="card-block">
                                                        <h6 class="text-truncate">Subject : {{ $quote->subject }}</h6>
                                                        <h6>Status : {{ $quote->status }}</h6>
                                                        <h6>Amount : {{ $quote->items->sum('total_cost') }}</h6>
                                                        <h6>Validity : {{ $quote->date }}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- <div class="col-sm-6">
                                                <div class="card my-0">
                                                    <div class="card-body">
                                                        <a href="/opportunities/{{ $item->id }}"><h6 class="card-title mb-2 border-bottom"> {{ $item->name }}</h6></a>
                                                        <h6>Stage : {{ $item->stage }}</h6>
                                                        <h6>Amount : {{ $item->amount }}</h6>
                                                        <h6>Close Date : {{ $item->close_date }}</h6>

                                                    </div>
                                                </div>
                                            </div> --}}
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="other" role="tabpanel">
                                <div class="card">
                                    <div class="card-header border-bottom py-1">
                                        <h5 class="card-title">System Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <h6>Created On <span class="text-purple">{{ date('d / m / Y h:s a',strtotime($oppt->created_at)) }}</span> By <span class="text-purple">{{ $oppt->owner['first_name'] }} {{ $oppt->owner['last_name'] }}</span> </h6>
                                        @if ($oppt->modefied_by !=null)
                                        <h6>Modified On <span class="text-purple">{{ date('d / m / Y h:s a',strtotime($oppt->updated_at)) }}</span> By <span class="text-purple">{{ $oppt->modefied_by['first_name'] }} {{ $oppt->modefied_by['last_name'] }}</span> </h6>
                                        @endif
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
                                <p class="text-c-pink m-b-0">{{ isset($item->location) ? date('d/m/Y h:s a',strtotime($item->start)) : 'Due on '.date('d/m/Y',strtotime($item->due_date)) }}</p>
                            </div>
                        </div>
                        @endforeach
                        <div class="text-center">
                            <a href="#" class="b-b-primary text-primary">View all</a>
                        </div>
                    </div>
                </div>
                {{-- <div class="card mb-2">
                    <div class="card-header">
                        <h5>Quick Links</h5>
                    </div>
                    <div class="card-block p-1">
                        <div class="text-center">
                            <a href="#!" class="b-b-primary text-primary">View all</a>
                        </div>
                    </div>
                </div> --}}
                <div class="card mb-2">
                    <div class="card-header">
                        <h5><i class="fa fa-address-card"></i> Contacts ({{count($oppt->account->contacts)}})</h5>
                    </div>
                    <div class="card-block">
                        @if (count($oppt->account->contacts) > 0)

                        @foreach ($oppt->account->contacts as $item)
                        <h6 class="border-bottom"><a href="/contact/{{ $item->id }}"> {{ $item->salutation }} {{ $item->first_name }} {{ $item->last_name }} </a></h6>
                        <p class="mb-0">title: {{ $item->title }}</p>
                        <p class="mb-0">Email: {{ $item->email_id }}</p>
                        @endforeach
                        @endif

                        <div class="text-center">
                            <a href="#!" class="b-b-primary text-primary">View all</a>
                        </div>
                    </div>
                </div>
                <div class="card mb-2">
                    <div class="card-header">
                        <h5>Quotes (1)</h5>
                    </div>
                    <div class="card-block p-1">
                        <div class="text-center">
                            <a href="#!" class="b-b-primary text-primary">View all</a>
                        </div>
                    </div>
                </div>

                <div class="card mb-2">
                    <div class="card-header">
                        <h5>Notes (1)</h5>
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
                                    <select name="" class="form-control" id="call_contact_id" data-info="">
                                        @foreach ($oppt->account->contacts as $item)
                                        <option value="{{ $item->id }}">{{ $item->salutation }} {{ $item->first_name }} {{ $item->last_name }}</option>
                                        @endforeach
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
                                    <select name="" class="form-control" id="task_contact_id" data-info="">
                                        @foreach ($oppt->account->contacts as $item)
                                        <option value="{{ $item->id }}">{{ $item->salutation }} {{ $item->first_name }} {{ $item->last_name }}</option>
                                        @endforeach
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
                                    <select name="" class="form-control" id="meeting_contact_id" data-info="">
                                        @foreach ($oppt->account->contacts as $contact)
                                        <option value="{{ $contact->id }}">{{ $contact->salutation }} {{ $contact->first_name }} {{ $contact->last_name }}</option>
                                        @endforeach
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

@endsection
@endsection
