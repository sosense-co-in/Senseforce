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
                    <h4 class="test">Update Meeting</h4>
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
                <form action="{{route('meetings.update',$meeting->id)}}" method="post">
                     @method('PUT')       @csrf
                <div class="card mb-2">
                    <div class="card-header">
                        <div class="card-title">
                            <h5>Meeting Information</h5>
                        </div>
                    </div>
                    <div class="card-block text-dark">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="subject">Subject</label><span class="text-danger">*</span>
                                    <input type="text" placeholder="Subject" name="subject" class="form-control" id="subject" value="{{ $meeting->subject}}">
                                    @if ($errors->has('subject'))
                                        <p class="text-danger">{{ $errors->first('subject') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status">Status</label><span class="text-danger">*</span>
                                    <select class="form-control" id="status" name="status">
                                        <option value=""  >Select status</option>
                                        <option value="Planned" {{ "Planned" == $meeting->status ? 'selected' : ''}}>Planned</option>
                                        <option value="Held" {{ "Held" == $meeting->status ? 'selected' : ''}}>Held</option>
                                        <option value="Not Held" {{ "Not Held" == $meeting->status ? 'selected' : ''}}>Not Held</option>
                                    </select>
                                    @if ($errors->has('status'))
                                        <p class="text-danger">{{ $errors->first('status') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="account">Contact</label><span class="text-danger">*</span>
                                <div class="form-group">
                                    <select name="contact" id="" class="form-control">
                                        <option value="">Search contact</option>
                                        @foreach($contacts as $contact)
                                        <option value="{{ $contact->id }}" {{ $contact->id == $meeting->meetingable_id ? 'selected' : ''}} > {{ $contact->first_name}}</option>
                                        @endforeach

                                        @if ($errors->has('contact'))
                                        <p class="text-danger">{{ $errors->first('contact') }}</p>
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="account">Related To</label>
                                <div class="form-group">
                                    <select name="account" id="" class="form-control">
                                        <option value="">Search account</option>
                                        @foreach($accounts as $account)
                                        <option value="{{ $account->id }}" {{ $account->id == $meeting->account_id ? 'selected' : ''}} > {{ $account->name}}</option>
                                        @endforeach

                                        @if ($errors->has('account'))
                                        <p class="text-danger">{{ $errors->first('account') }}</p>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="location">Location</label>
                                    <input id="location" class="form-control" type="text" name="location" value="{{$meeting->location}}">

                                    @if ($errors->has('location'))
                                        <p class="text-danger">{{ $errors->first('location') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6><strong> Start </strong></h6>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="start_date">Date</label>
                                        <input id="start_date" class="form-control datepicker" type="text" name="start_date" value="{{ ($meeting->start != null) ? date('Y-m-d',strtotime($meeting->start)) : ''}}">

                                        @if ($errors->has('start_date'))
                                        <p class="text-danger">{{ $errors->first('start_date') }}</p>
                                        @endif
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="start_time">Time</label>
                                        <input id="start_time" class="form-control timepicker" type="text" name="start_time" value="{{ ($meeting->start != null) ? date('h:i A',strtotime($meeting->start)) : ''}}">

                                        @if ($errors->has('start_time'))
                                        <p class="text-danger">{{ $errors->first('start_time') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <h6><strong> End </strong></h6>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="end_date">Date</label>
                                        <input id="end_date" class="form-control datepicker" type="text" name="end_date" value="{{ ($meeting->end != null) ? date('Y-m-d',strtotime($meeting->end)) : ''}}">

                                        @if ($errors->has('end_date'))
                                        <p class="text-danger">{{ $errors->first('end_date') }}</p>
                                        @endif
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="end_time">Time</label>
                                        <input id="end_time" class="form-control timepicker" type="text" name="end_time" value="{{ ($meeting->end != null) ? date('h:i A',strtotime($meeting->end)) : ''}}">

                                        @if ($errors->has('end_time'))
                                        <p class="text-danger">{{ $errors->first('end_time') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                <textarea id="description" class="form-control" rows="3" name="description">{{ $meeting->description }}</textarea>
                                    @if ($errors->has('description'))
                                        <p class="text-danger">{{ $errors->first('description') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <h5>Additional Information</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input id="meeting_reminder" class="form-check-input" type="checkbox" name="meeting_reminder" value="true">
                                    <label for="my-input" class="form-check-label">Set Reminder</label>
                                </div>
                                <div class="form-group meeting_date" style="display:none">
                                    <label for="rem_date">Date</label>
                                    <input id="rem_date" class="form-control datepicker" type="text" name="rem_date" value="{{$meeting->date}}">

                                    @if ($errors->has('rem_date'))
                                        <p class="text-danger">{{ $errors->first('rem_date') }}</p>
                                    @endif
                                </div>

                                <div class="form-group meeting_time" style="display:none">
                                    <label for="rem_time">Time</label>
                                    <input id="rem_time" class="form-control timepicker" type="text" name="rem_time" value="{{$meeting->time}}">

                                    @if ($errors->has('rem_time'))
                                        <p class="text-danger">{{ $errors->first('rem_time') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                                <a href="{{ route('meetings.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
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
});
    </script>

@endsection
@endsection
