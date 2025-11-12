@extends('layouts.master')

@section('title', 'followup')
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
                    <h4>Follow up</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('mycalls.customers')}}">Customer</a></li>
                    <li class="breadcrumb-item"><a href="{{route('mycalls.viewcust',$id)}}">Customer Details</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">

    <div class="row">
        <div class="col-md-12 mx-auto">
            <div class="card">
                 <div class="card-header border-bottom">
                     <h6>Follow up call</h6>
                 </div>

    <div class="card-body">
        <form action="{{route('mycalls.postfollowUp',$id)}}" method="post">
            @csrf


    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
               <label for="role">Call Date</label><span class="text-danger">*</span>
                <input type="text" placeholder="Call Date" name="call_date" class="form-control datepicker" id="role" value="{{ old('call_date') }}">
                @if ($errors->has('call_date'))
                    <p class="text-danger"> {{ $errors->first('call_date') }}
                    </p>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Call Type</label>
                <select class="form-control" id="call_type" name="call_type">
                    <option value="">Select Type</option>
                    <option value="Inbound">Inbound</option>
                    <option value="Outbound">Outbound</option>
                </select>

                @if ($errors->has('call_type'))
                    <p class="text-danger"> {{ $errors->first('call_type') }} </p>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                {!! Form::label('call_status', 'Call Status') !!}
                <span class="text-danger">*</span>

                {!! Form::select('call_status', $callstatus, null, ['class'=>'form-control','placeholder' => 'Please Select']) !!}

                @if ($errors->has('call_status'))
                    <p class="text-danger"> {{ $errors->first('call_status') }} </p>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Subject </label> <span class="text-danger">*</span>
                <input type="text" placeholder="Subject" name="subject" class="form-control" id="role">

                @if ($errors->has('subject'))
                    <p class="text-danger"> {{ $errors->first('subject') }} </p>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group row">
                <label for="role" class="col-sm-12">Duration(Hours:Minutes)</label>
                <input type="text" placeholder="Hours"  name="hours" class="form-control col-sm-5 ml-2"  id="role" >



                <select id="my-select" class="form-control ml-2 col-sm-5 d-inline" name="minutes">
                     <option value="">Minutes</option>
                     <option value="1">5</option>
                     <option value="2">10</option>
                </select>

                @if ($errors->has('minutes'))
                    <p class="text-danger"> {{ $errors->first('minutes') }}
                    </p>
                @endif
                @if ($errors->has('hours'))
                    <p class="text-danger"> {{ $errors->first('hours') }} </p>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                {!! Form::label('related_to', 'Related To') !!}
                <span class="text-danger">*</span>
                {!! Form::select('related_to', $relatedto, null, ['class'=>'form-control','placeholder' => 'Please Select']) !!}
                @if ($errors->has('related_to'))
                <span class=" text-danger">
                    {{$errors->first('related_to')}}</span>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="role">FollowUp Date</label>
                <input type="text" placeholder="FollowUp Date" name="followup_date" class="form-control datepicker" id="role">

                @if ($errors->has('followup_date'))
                    <p class="text-danger">
                        {{ $errors->first('followup_date') }} </p>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="role"> Description</label>
                <textarea id="description" class="form-control" rows="3" name="followup_disc"></textarea>

                @if ($errors->has('followup_disc'))
                    <p class="text-danger"> {{ $errors->first('followup_disc') }} </p>
                @endif
            </div>
        </div>

    </div>

        <div class="col-sm-12">
            <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
            <a href="{{route('mycalls.viewcust',$id)}}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
        </div>
        </form>
    </div>
    </div>
    </div>
</div>

@endsection
