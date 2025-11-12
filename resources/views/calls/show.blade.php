@extends('layouts.master')
@section('title', 'calls')
@section('style')

@endsection
@section('content')

<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Calls</h4>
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
                    <a href="{{ route('calls.edit',$calls->id) }}" class="btn btn-sm btn-warning btn-mat">Edit</a>
                    <a href="{{ url('call/delete',$calls->id) }}" class="btn btn-sm btn-danger btn-mat">Delete</a>
                </div>
                <h4>{{ $calls->subject}}</h4>
            </div>
            <div class="card-body pb-0">
                <div class="row">
                    <div class="col-sm-3">
                        <h6>Contact Name : </h6>
                        <p class="text-inverse font-weight-bold">
                            @if ($calls->new_callable_type == 'App\Lead')
                            <a href="/lead/{{ $calls->new_callable['id'] }}">{{$calls->new_callable['salutation']}} {{$calls->new_callable['first_name']}} {{$calls->new_callable['last_name']}}</a>
                            @else
                            <a href="/contact/{{ $calls->new_callable['id'] }}">{{$calls->new_callable['salutation']}} {{$calls->new_callable['first_name']}} {{$calls->new_callable['last_name']}}</a>
                            @endif
                        </p>

                    </div>
                    <div class="col-sm-3">
                        <h6>Contact No : </h6>
                        <p class="text-inverse font-weight-bold">
                        {{$calls->new_callable['mobile']}}
                        </p>
                    </div>
                    <div class="col-sm-3">
                        <h6>Companay : </h6>
                        <p class="text-inverse font-weight-bold">
                        {{($calls->new_callable_type == 'App\Lead') ? $calls->new_callable['company_name'] : $calls->new_callable->account['name']}}
                        </p>
                    </div>
                    <div class="col-sm-3">
                        <h6>Call Owner : </h6>
                        <p class="text-inverse font-weight-bold">
                        {{$calls->owner['first_name']}}  {{$calls->owner['last_name']}}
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
                                        <td class="social-user-name b-none p-t-0 text-muted">{{$calls->subject}}</td>
                                    </tr>

                                    <tr>
                                        <th class="social-label b-none ">Contact Name</th>
                                        <td class="social-user-name b-none  text-muted">{{$calls->new_callable['salutation']}} {{$calls->new_callable['first_name']}} {{$calls->new_callable['last_name']}}</td>
                                    </tr>

                                    <tr>
                                        <th class="social-label b-none ">Type</th>
                                        <td class="social-user-name b-none  text-muted">{{$calls->type}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Status</th>
                                        <td class="social-user-name b-none  text-muted">{{$calls->status}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Call Date</th>
                                        <td class="social-user-name b-none  text-muted">
                                            {{ $calls->call_date ? \Carbon\Carbon::parse($calls->call_date)->format('Y-m-d') : '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Duration</th>
                                        <td class="social-user-name b-none  text-muted">{{$calls->duration}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Description</th>
                                        <td class="social-user-name b-none  text-muted">{{$calls->description}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none ">Call Owner</th>
                                        <td class="social-user-name b-none  text-muted">  {{$calls->owner['first_name']}}  {{$calls->owner['last_name']}}</td>
                                    </tr>
                                </table><hr>
                                <!-- <h5 class="card-title">
                                    <i class="fa fa-users"></i>
                                    Additional Information ()
                                </h5><hr>
                                <div class="row">

                                </div> -->


                            </div>
                            <div class="tab-pane" id="other" role="tabpanel">
                                <h5 class="card-title">
                                    <i class="fa fa-users"></i>
                                    System Information ()
                                </h5><hr>
                                <h6>Created at</h6>
                                <p>{{$calls->created_at}}</p>
                                <h6>Modified at</h6>
                                <p>{{$calls->updated_at}}</p>
                            </div>
                            <a href="{{ route('calls.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>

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
