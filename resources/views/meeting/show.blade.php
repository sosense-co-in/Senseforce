@extends('layouts.master')
@section('title', 'Meeting')
@section('style')

@endsection
@section('content')

<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Meeting</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('meetings.index')}}">Meeting</a> </li>
                    {{-- <li class="breadcrumb-item"><a href="#">Account</a> </li> --}}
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
                    <a href="{{ route('meetings.edit',$meeting->id) }}" class="btn btn-sm btn-warning btn-mat">Edit</a>
                    <a href="{{ url('/meeting/delete',$meeting->id) }}" class="btn btn-sm btn-danger btn-mat">Delete</a>
                </div>
                <h4>{{ $meeting->subject }}</h4>
            </div>
            <div class="card-body pb-0">
                <div class="row">
                    <div class="col-sm-3">
                        <h6>Location : </h6>
                        <p class="text-inverse font-weight-bold">
                           {{$meeting->location}}
                        </p>

                    </div>
                    <div class="col-sm-3">
                        <h6>Start : </h6>
                        <p class="text-inverse font-weight-bold">
                           {{($meeting->start != null) ? date('d-m-Y',strtotime($meeting->start)) : ''}}
                        </p>

                    </div>
                    <div class="col-sm-3">
                        <h6>End : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{($meeting->end != null) ? date('d-m-Y',strtotime($meeting->end)) : ''}}
                        </p>

                    </div>
                    <div class="col-sm-3">
                        <h6>Related to : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{$meeting->account['name']}}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 pr-0">
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-tabs md-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#details" role="tab">Details</a>
                                <div class="slide"></div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#other" role="tab">Other</a>
                                <div class="slide"></div>
                            </li>
                        </ul>
                        <div class="tab-content card-block px-0 ">
                            <div class="tab-pane active" id="details" role="tabpanel">
                                <table class="table table-responsive m-b-0">
                                    <tr>
                                        <th class="social-label b-none p-t-0">Subject
                                        </th>
                                        <td class="social-user-name b-none p-t-0 text-muted">{{$meeting->subject}}</td>
                                    </tr>

                                    <tr>
                                        <th class="social-label b-none ">Contact Name</th>
                                        <td class="social-user-name b-none  text-muted">{{$meeting->meetingable['salutation']}} {{$meeting->meetingable['first_name']}} {{$meeting->meetingable['last_name']}}</td>
                                    </tr>

                                    <tr>
                                        <th class="social-label b-none ">Related To</th>
                                        <td class="social-user-name b-none  text-muted">{{$meeting->account['name']}}</td>
                                    </tr>

                                    <tr>
                                        <th class="social-label b-none ">Status</th>
                                        <td class="social-user-name b-none  text-muted">{{$meeting->status}}</td>
                                    </tr>

                                    <tr>
                                        <th class="social-label b-none ">Location</th>
                                        <td class="social-user-name b-none  text-muted">{{$meeting->location}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Start Date</th>
                                        <td class="social-user-name b-none  text-muted">{{($meeting->start != null) ? date('d-m-Y h:i A',strtotime($meeting->start)) : ''}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">End Date</th>
                                        <td class="social-user-name b-none  text-muted">{{($meeting->end != null) ? date('d-m-Y h:i A',strtotime($meeting->end)) : ''}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Description</th>
                                        <td class="social-user-name b-none  text-muted">{{$meeting->description}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Meeting Owner</th>
                                        <td class="social-user-name b-none  text-muted">{{$meeting->owner['first_name']}}  {{$meeting->owner['last_name']}}</td>
                                    </tr>
                                </table><hr>
                                <h5 class="card-title">
                                    <i class="fa fa-users"></i>
                                    Additional Information
                                </h5><hr>
                                <div class="row">
                                    <div class="card-body">
                                        <h6><strong> Reminder Details </strong></h6>
                                        <h6>Date : {{$meeting->date}} </h6>
                                        <h6>Time : {{$meeting->time}}</h6>

                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="other" role="tabpanel">
                                <h5 class="card-title">
                                    <i class="fa fa-users"></i>
                                    System Information ()
                                </h5><hr>
                                <h6>Created at</h6>
                                <p>{{$meeting->created_at}}</p>
                                <h6>Modified at</h6>
                                <p>{{$meeting->updated_at}}</p>
                            </div>
                            <a href="{{ route('meetings.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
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
