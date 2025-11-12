@extends('layouts.master')
@section('title', 'Conveyance')
@section('style')
<style>
    /* Animation Classes */
    .fade-in {
        animation: fadeIn 0.6s ease-in;
    }
    .slide-up {
        animation: slideUp 0.5s ease-out;
    }
    .pulse-badge {
        animation: pulse 2s infinite;
    }

    /* Keyframes */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideUp {
        from { transform: translateY(15px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.4); }
        70% { box-shadow: 0 0 0 8px rgba(0, 123, 255, 0); }
        100% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
    }

    /* Color Enhancements */
    .card-header-enhanced {
        background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
        color: white;
    }
    /* .info-card {
        transition: all 0.3s ease;
        border-left: 4px solid #4e4376;
    }
    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    } */
</style>
@endsection

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header slide-up">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Conveyance</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('contact.index')}}">Contracts</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->
<div class="page-body fade-in">
    @if (Session::has('msg'))
    <div class="alert alert-success alert-dismissible fade show slide-up">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Success!</strong> {{ Session::get('msg') }}.
    </div>
    @endif
    <div class="container-fluid">
        <div class="card mb-2 info-card">
            <div class="card-header border-bottom card-header-enhanced">
                <h4>Conveyance Date : <span class="badge badge-primary text-white pulse-badge">{{ Carbon\Carbon::parse($conveyance->date)->format('d-M-Y') }}</span></h4>
            </div>
            <div class="card-body pb-0">
                <div class="row">
                    <div class="col-sm-3">
                        <h6>Employee Name : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ $conveyance->user->first_name }} {{ $conveyance->user->last_name }}
                        </p>
                    </div>
                    <div class="col-sm-3">
                        <h6>Designation : </h6>
                        <p class="text-inverse font-weight-bold">
                            Service Engineer
                        </p>
                    </div>
                    <div class="col-sm-2">
                        <h6>Companay : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ $conveyance->company_name }}
                        </p>
                    </div>
                    <div class="col-sm-2">
                        <h6>Status : </h6>
                        @if ($conveyance->status == 0)
                        <p class="text-inverse font-weight-bold">
                            <span class="badge badge-danger">Pending</span>
                        </p>
                            @else
                            <p class="text-inverse font-weight-bold">
                                <span class="badge badge-success">Approved</span>
                            </p>
                            @endif
                    </div>
                    <div class="col-sm-2">
                        <h6>Contact No : </h6>
                        <p class="text-inverse font-weight-bold">
                            {{ $conveyance->user->mobile }}
                        </p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-sm-12">
                    <div class="card info-card">
                        <h5 class="card-header shadow-sm card-header-enhanced">
                            Conveyance Information
                        </h5>
                            <div class="card-body">
                                @php
                                    $sr =1;
                                    $total = ceil($conveyance->total);
                                @endphp
                                <h4 class="text-primary"> Location Details:</h4>
                                       @if ($conveyance->from_locations && $conveyance->to_locations != null)
                                       <div class="row border mb-1 bg-light">
                                        <div class="col-md-2 border">
                                            <b>From Location</b>
                                            <p>{{ $conveyance->from_locations }}</p>
                                        </div>
                                        <div class="col-md-2 border">
                                            <b>To Location</b>
                                            <p>{{ $conveyance->to_locations }}</p>
                                        </div>
                                        <div class="col-md-2 border">
                                            <b>2-From Location</b>
                                            <p>{{ $conveyance->from_locations }}</p>
                                        </div>
                                        <div class="col-md-2 border">
                                            <b>2-To Location</b>
                                            <p>{{ $conveyance->to_locations }}</p>
                                        </div>

                                        <div class="col-md-2 border">
                                            <b>Company name</b>
                                            <p>{{ $conveyance->company_name }}</p>
                                        </div>
                                        <div class="col-md-3 border">
                                            <b>Route</b>
                                            <p>{{ $conveyance->route }}</p>
                                        </div>
                                        <div class="col-md-3 border">
                                            <b>Purpose</b>
                                            <p>{{ $conveyance->purpose }}</p>
                                        </div>
                                    </div>
                                        @endif

                                @foreach ($conveyance->conveyance_locs as $item)
                                    <div class="row border mb-1 bg-light">
                                        <div class="col-md-2 border">
                                            <b>{{ $sr++ }}-From Location</b>
                                            <p>{{ $item->from_location }}</p>
                                        </div>
                                        <div class="col-md-2 border">
                                            <b>To Location</b>
                                            <p>{{ $item->to_location }}</p>
                                        </div>
                                        <div class="col-md-2 border">
                                            <b>Company name</b>
                                            <p>{{ $item->company_name }}</p>
                                        </div>
                                        <div class="col-md-3 border">
                                            <b>Route</b>
                                            <p>{{ $item->route }}</p>
                                        </div>
                                        <div class="col-md-3 border">
                                            <b>Purpose</b>
                                            <p>{{ $item->purpose }}</p>
                                        </div>
                                    </div>
                                    @endforeach
                                    @php
                                    $st =  date("H:i:s", strtotime($conveyance->approx_starting_time));
                                    $end =  date("H:i:s", strtotime($conveyance->approx_ending_time));

                                    $startTime = \carbon\Carbon::parse( $st);
                                    $endTime = \carbon\Carbon::parse( $end);
                                    $totalDuration = $endTime->diffInHours($startTime);
                                @endphp

                                <h4 class="text-primary mt-4">Readings & Timing:</h4>
                                    <div class="row border bg-light">
                                        @if ($conveyance->opening_reading &&  $conveyance->closing_reading != null)
                                        <div class="col-md-2 border">
                                            <b>Opening Reading</b>
                                            <p>{{ $conveyance->opening_reading }} KM</p>
                                        </div>
                                        <div class="col-md-2 border">
                                            <b>Closing Reading</b>
                                            <p>{{ $conveyance->closing_reading }} KM</p>
                                        </div>
                                        @else
                                        <div class="col-md-2 border">
                                            <b>Manual Reading</b>
                                            <p>{{ $conveyance->opt_km }} KM</p>
                                        </div>
                                        @endif
                                        <div class="col-md-2 border">
                                            <b>Approx Starting Time:</b>
                                            <p>{{ $conveyance->approx_starting_time}}</p>
                                        </div>
                                        <div class="col-md-3 border">
                                            <b>Approx Ending Time</b>
                                            <p>{{ $conveyance->approx_ending_time}}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <b>Call Time Duration:</b>
                                            <p>{{  $totalDuration }} HRS</p>
                                        </div>
                                    </div>
                                    <h4 class="text-primary mt-4">Amount & KM</h4>
                                    <div class="row border bg-light">
                                        <div class="col-md-2 ">
                                            <b>Amount Claimed:</b>
                                            <p class="font-weight-bold text-success" style="font-size: 1.5rem;">RS - {{ $total }}/- </p>
                                        </div>
                                        @if ($conveyance->km == 0)
                                        <div class="col-md-2 border">
                                            <b>Manual Distance In KM:</b>
                                            <p>{{ $conveyance->opt_km }} KM </p>
                                        </div>
                                        @else
                                        <div class="col-md-2 border">
                                            <b>Meter Reading (KM):</b>
                                            <p>{{ $conveyance->km }} KM</p>
                                        </div>
                                        @endif
                                    </div>
                            </div>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>
</div>
@endsection
