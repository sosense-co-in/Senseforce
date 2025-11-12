@extends('layouts.master')
@section('title', 'Calls')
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
                    <h4 class="test">Update Call</h4>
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
                <form action="{{route('calls.update',$calls->id)}}" method="post">
                @method('PUT')           @csrf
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
                                    <label for="subject">Subject</label><span class="text-danger">*</span>
                                    <input type="text" placeholder="Subject" name="subject" class="form-control" id="subject" value="{{ $calls->subject }}">
                                    @if ($errors->has('subject'))
                                        <p class="text-danger">{{ $errors->first('subject') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status">Status</label><span class="text-danger">*</span>
                                    <select class="form-control" id="status" name="status">
                                        <option value="" >Select status</option>
                                        <option value="Planned" {{ "Planned" == $calls->status ? 'selected' : ''}} >Planned</option>
                                        <option value="Held" {{"Held" == $calls->status ? 'selected' : '' }} >Held</option>
                                        <option value="Not Held" {{"Not Held" == $calls->status ? 'selected' : '' }} >Not Held</option>
                                    </select>
                                    @if ($errors->has('status'))
                                        <p class="text-danger">{{ $errors->first('status') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="call_date">Call Date</label><span class="text-danger">*</span>
                                    <input id="call_date" class="form-control datepicker" type="text" name="call_date"
                                           value="{{ $calls->call_date ? \Carbon\Carbon::parse($calls->call_date)->format('Y-m-d') : '' }}">
                                    @if ($errors->has('call_date'))
                                        <p class="text-danger">{{ $errors->first('call_date') }}</p>
                                    @endif
                                </div>
                           </div>
                            <div class="col-md-4">
                                <label for="contact_id">Contact</label>
                                <span class="text-danger">*</span>
                                <div class="form-group">
                                    <select name="contact_id" id="search-contacts" class="form-control" >
                                    </select>
                                @if ($errors->has('contact_id')) <p class="help-block">{{ $errors->first('contact_id') }}</p> @endif
                                </div>
                                <input type="hidden" name="" id="selected-contact-id" value="{{ $calls->new_callable['id'] }}" data-contact-name="{{ $calls->new_callable['salutation'].' '. $calls->new_callable['first_name'].' '. $calls->new_callable['last_name'] }}">
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select class="form-control" id="type" name="type">
                                        <option value="" >Select type</option>
                                        <option value="Inbound" {{ "Inbound" == $calls->type ? 'selected' : ''}}>Inbound</option>
                                        <option value="Outbound" {{ "Outbound" == $calls->type ? 'selected' : ''}}>Outbound</option>
                                    </select>
                                    @if ($errors->has('type'))
                                        <p class="text-danger">{{ $errors->first('type') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="duration">Duration (in minutes)</label>
                                    <input id="duration" class="form-control" type="text" name="duration" value="{{ $calls->duration }}">

                                    @if ($errors->has('duration'))
                                        <p class="text-danger">{{ $errors->first('duration') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="description">Call Description</label>
                                    <textarea id="description" class="form-control" rows="3" name="description">{{ $calls->description }}</textarea>
                                    @if ($errors->has('description'))
                                        <p class="text-danger">{{ $errors->first('description') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                                <a href="{{ route('calls.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                            </div>

                        </div>
                    </div>
                </div>
                {{-- <div class="card">
                    <div class="card-body">
                        <h6><b>Additional Information</b></h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="next_step">Next Step</label>
                                    <input id="next_step" class="form-control" type="text" name="next_step">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="source">Lead Source</label>
                                    <select id="source" class="form-control" name="source">
                                        <option value="">--none--</option>
                                        <option value="Advertisement">Advertisement</option>
                                        <option value="Customer Event">Customer Event</option>
                                        <option value="Employee Referral">Employee Referral</option>
                                        <option value="Other">Other</option>
                                        <option value="Partner">Partner</option>
                                        <option value="Purchase List">Purchase List</option>
                                        <option value="Website">Website</option>
                                        <option value="Webinar">Webinar</option>
                                    </select>
                                    @if ($errors->has('source'))
                                        <p class="text-danger">{{ $errors->first('source') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                <textarea id="description" class="form-control" rows="3" name="description">{{ old('description') }}</textarea>
                                    @if ($errors->has('description'))
                                        <p class="text-danger">{{ $errors->first('description') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                <a href="{{ route('opportunities.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                            </div>
                        </div>
                    </div>
                </div> --}}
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
    // Initialize call_date datepicker in edit form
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
