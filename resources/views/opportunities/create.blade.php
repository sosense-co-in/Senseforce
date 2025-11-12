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
                <form action="{{route('opportunities.store')}}" method="post">
                            @csrf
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
                                    <input type="text" placeholder="Name" name="name" class="form-control" id="name" value="{{ old('name') }}">
                                    @if ($errors->has('name'))
                                        <p class="text-danger">{{ $errors->first('name') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="account">Account</label>
                                <span class="text-danger">*</span>
                                <div class="form-group">
                                    <select name="account_id" id="search-account" class="form-control" >
                                    </select>
                                @if ($errors->has('account_id')) <p class="text-danger">{{ $errors->first('account_id') }}</p> @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="stage">Stage</label>
                                    <span class="text-danger">*</span>
                                    <select class="form-control" id="stage" name="stage">
                                        <option value="" {{old('stage')? 'selected': '' }} >Select Stage</option>
                                        <option value="Universe" {{(old('stage') == 'Universe')? 'selected': '' }}>Universe</option>
                                        <option value="Market" {{old('stage') == 'Market' ? 'selected': '' }}>Market</option>
                                        <option value="Working" {{old('stage') == 'Working' ? 'selected': '' }}>Working</option>
                                        <option value="Buying" {{old('stage') == 'Buying' ? 'selected': '' }}>Buying</option>
                                    </select>
                                    @if ($errors->has('stage'))
                                        <p class="text-danger">{{ $errors->first('stage') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="amount">Amount (Rs.)</label>
                                    
                                    <input type="text" placeholder="Amount" name="amount" class="form-control" id="role" value="{{old('amount')}}">

                                    @if ($errors->has('amount'))
                                        <p class="text-danger">{{ $errors->first('amount') }}</p>
                                    @endif
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="role">Contact No.</label>
                                    {{-- <span class="text-danger">*</span> --}}
                                    <input type="text" placeholder="Contact Number" name="mobile_no" class="form-control" id="role" value="{{old('mobile_no')}}">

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
                                    <input type="text" placeholder="Probability(%)" name="probability" class="form-control" id="probability" value="{{old('probability')}}">
                                    @if ($errors->has('probability')) <p class="text-danger">{{ $errors->first('probability') }}</p> @endif

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select name="type" id="type" class="form-control">
                                        <option value="" {{old('type')? 'selected': '' }}>--none--</option>
                                        <option value="Existing Business" {{(old('type') == 'Existing Business')? 'selected': '' }}>Existing Business</option>
                                        <option value="New Business" {{(old('type') == 'New Business' )? 'selected': '' }}>New Business</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="closed_date">Close Date</label>
                                    <input type="text" placeholder="Close Date" name="closed_date" class="form-control datepicker" id="closed_date" value="{{old('closed_date')}}">

                                    @if ($errors->has('closed_date'))
                                        <p class="text-danger">{{ $errors->first('closed_date') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="loss_reason">Loss Reason</label>
                                    <select name="loss_reason" id="loss_reason" class="form-control">
                                        <option value="" {{old('loss_reason')? 'selected': '' }}>--none--</option>
                                        <option value="Lost Competitor" {{old('loss_reason')? 'selected': '' }}>Lost to Competitor</option>
                                        <option value="No Budget/Lost Funding" {{old('loss_reason')? 'selected': '' }}>No Budget/Lost Funding</option>
                                        <option value="No Decision/Non-Responsive" {{old('loss_reason')? 'selected': '' }}>No Decision/Non-Responsive</option>
                                        <option value="Price" {{old('loss_reason')? 'selected': '' }}>Price</option>
                                        <option value="Other" {{old('loss_reason')? 'selected': '' }}>Other</option>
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
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

@section('scripts')
    <script>

    </script>

@endsection
@endsection
