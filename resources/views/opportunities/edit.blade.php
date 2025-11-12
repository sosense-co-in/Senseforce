@extends('layouts.master')
@section('title', 'Opportunities')
@section('style')

@endsection
@section('content')

<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">New Opportunities</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('opportunities.index')}}">Opportunities</a> </li>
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
                <form action="{{route('opportunities.update',$opportunities->id)}}" method="post">
                @method('PUT')   @csrf
                <div class="card mb-2">
                    <div class="card-header">
                        <h5>Opportunities Details</h6>
                    </div>
                    <div class="card-block text-dark">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">Opportunity Name</label>
                                    <span class="text-danger">*</span>
                                    <input type="text" placeholder="Name" name="name" class="form-control" id="name" value="{{ $opportunities->name }}">
                                    @if ($errors->has('name'))
                                        <p class="text-danger">{{ $errors->first('name') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="account_id">Account Name</label>
                                    <span class="text-danger">*</span>
                                    <select name="account_id" id="search-account" class="form-control" >
                                    </select>
                                    @if ($errors->has('account_id'))
                                        <p class="text-danger">{{ $errors->first('account_id') }}</p>
                                    @endif
                                    <input type="hidden" name="selected_account" id="account" data-account-name="{{ $opportunities->account['name'] }}" value="{{ $opportunities->account['id'] }}">
                                </div>

                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="stage">Stage</label>
                                    <span class="text-danger">*</span>
                                    <select class="form-control" id="stage" name="stage">
                                        <option value="" {{ ($opportunities->stage == '')? 'selected': '' }} >Select Stage</option>
                                        <option value="Universe" {{ ($opportunities->stage == 'Universe')? 'selected': '' }}>Universe</option>
                                        <option value="Market" {{ ($opportunities->stage == 'Market')? 'selected': '' }}>Market</option>
                                        <option value="Working" {{ ($opportunities->stage == 'Working')? 'selected': '' }}>Working</option>
                                        <option value="Buying" {{ ($opportunities->stage == 'Buying')? 'selected': '' }}>Buying</option>
                                    </select>
                                    @if ($errors->has('stage'))
                                        <p class="text-danger">{{ $errors->first('stage') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="amount">Amount</label>
                                    <input type="text" placeholder="Amount" name="amount" class="form-control" id="role" value="{{$opportunities->amount}}">

                                    @if ($errors->has('amount'))
                                        <p class="text-danger">{{ $errors->first('amount') }}</p>
                                    @endif
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="mobile_no">Contact No.</label>
                                    <input type="text" placeholder="Contact Number" name="mobile_no" class="form-control" id="mobile_no" value="{{$opportunities->contact_no}}">

                                    @if ($errors->has('mobile_no'))
                                        <p class="text-danger">{{ $errors->first('mobile_no') }}</p>
                                    @endif
                                </div>
                            </div>

                            {{-- <div class="col-sm-4">
                                {!! Form::label('source', 'Lead Source') !!}
                                {!! Form::select('source',$source , null, ['class'=>'form-control','placeholder' => 'Please Select']) !!}
                            </div> --}}

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="probability">Probability(%)</label>
                                    <input type="text" placeholder="Probability(%)" name="probability" class="form-control" id="probability" value="{{$opportunities->probability}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select name="type" id="type" class="form-control">
                                        <option value="" {{ ($opportunities->type == '')? 'selected': '' }}>--none--</option>
                                        <option value="Existing Business" {{ ($opportunities->type == '')? 'selected': 'Existing Business' }}>Existing Business</option>
                                        <option value="New Business" {{ ($opportunities->type == '')? 'selected': 'New Business' }}>New Business</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="closed_date">Close Date</label>
                                    <input type="text" placeholder="Close Date" name="closed_date" class="form-control" id="closed_date" value="{{$opportunities->close_date}}">

                                    @if ($errors->has('closed_date'))
                                        <p class="text-danger">{{ $errors->first('closed_date') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="loss_reason">Loss Reason</label>
                                    <select name="loss_reason" id="loss_reason" class="form-control">
                                        <option value="" {{ ($opportunities->loss_reason == '')? 'selected': '' }}>--none--</option>
                                        <option value="Lost Competitor" {{ ($opportunities->loss_reason == 'Lost Competitor')? 'selected': '' }}>Lost to Competitor</option>
                                        <option value="No Budget/Lost Funding" {{ ($opportunities->loss_reason == 'No Budget/Lost Funding')? 'selected': '' }}>No Budget/Lost Funding</option>
                                        <option value="No Decision/Non-Responsive" {{ ($opportunities->loss_reason == 'No Decision/Non-Responsive')? 'selected': '' }}>No Decision/Non-Responsive</option>
                                        <option value="Price" {{ ($opportunities->loss_reason == 'Price')? 'selected': '' }}>Price</option>
                                        <option value="Other" {{ ($opportunities->loss_reason == 'Other')? 'selected': '' }}>Other</option>
                                    </select>
                                    @if ($errors->has('loss_reason'))
                                        <p class="text-danger">{{ $errors->first('loss_reason') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header pb-1">
                        <h5>Additional Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="next_step">Next Step</label>
                                    <input id="next_step" class="form-control" type="text" name="next_step" value="{{$opportunities->next_step}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="source">Lead Source</label>
                                    <select id="source" class="form-control" name="source">
                                        <option value="" {{ ($opportunities->source == '')? 'selected': '' }}>--none--</option>
                                        <option value="Advertisement" {{ ($opportunities->source == 'Advertisement')? 'selected': '' }}>Advertisement</option>
                                        <option value="Customer Event" {{ ($opportunities->source == 'Customer Event')? 'selected': '' }}>Customer Event</option>
                                        <option value="Employee Referral" {{ ($opportunities->source == 'Employee Referral')? 'selected': '' }}>Employee Referral</option>
                                        <option value="Other" {{ ($opportunities->source == 'Other')? 'selected': '' }}>Other</option>
                                        <option value="Partner" {{ ($opportunities->source == 'Partner')? 'selected': '' }}>Partner</option>
                                        <option value="Purchase List" {{ ($opportunities->source == 'Purchase List')? 'selected': '' }}>Purchase List</option>
                                        <option value="Website" {{ ($opportunities->source == 'Website')? 'selected': '' }}>Website</option>
                                        <option value="Webinar" {{ ($opportunities->source == 'Webinar')? 'selected': '' }}>Webinar</option>
                                    </select>
                                    @if ($errors->has('source'))
                                        <p class="text-danger">{{ $errors->first('source') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                <textarea id="description" class="form-control" rows="3" name="description">{{$opportunities->description }}</textarea>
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
