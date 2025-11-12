@extends('layouts.master')
@section('title', 'Dashboard')

@section('styles')
{{-- <link rel="stylesheet" href="/vendor/chart/radial/css/radial.css" type="text/css" media="all"> --}}
@endsection
@section('content')
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                <h4>Application Setup</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="fas fa-home"></i> </a>
                    </li>
                {{-- <li class="breadcrumb-item"><a href="#!">D</a> </li> --}}
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="d-block">
            <h6>Organization setup</h6><br>
    </div>
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <a href="{{url('lineofbusiness')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-pen f-30 text-c-lite-primary"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Line Of Business</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{url('state')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-map-marked-alt f-30 text-c-lite-primary"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">States</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{url('city')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-map-pin f-30 text-c-lite-primary"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Cities</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{url('location')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-map-marker-alt f-30 text-c-pink"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Locations</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="d-block">
        <h6>Employee setup</h6>
    </div>
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <a href="{{url('educations')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-graduation-cap f-30 text-c-green"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Education</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{url('sourceofhires')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-globe f-30 text-c-green"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Source of Hire</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{url('empstatus')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-user-check f-30 text-c-green"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Employee Status</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
    <div class="d-block">
        <h6> Sales & Account setup</h6>
    </div>
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <a href="{{url('callstatus')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-phone-alt f-30 text-c-yellow"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Call Status</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{url('user-email-config')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-pen f-30 text-c-lite-primary"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Email Confguration</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{url('callrelatedto')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-phone-volume f-30 text-c-yellow"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Call Related To</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{route('quotationtc.index')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-info-circle f-30 text-c-yellow"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Terms & Cond.</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{route('quotationtemplate.index')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-info-circle f-30 text-c-yellow"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Setup Template.</h6>
                                {{-- <h2 class="m-b-0">379</h2> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="d-block">
        <h6> Price Setup</h6>
    </div>
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <a href="{{route('companybrand.index')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-building f-30 text-c-yellow"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Company Brand</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{route('productcategory.index')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-bars f-30 text-c-yellow"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Product Category</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{route('producttype.index')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-asterisk f-30 text-c-yellow"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Product Type</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{route('voltage.index')}}">
                <div class="card">
                    <div class="card-block">
                        <div class="row align-items-center m-l-0">
                            <div class="col-auto">
                                <i class="fas fa-plug f-30 text-c-yellow"></i>
                            </div>
                            <div class="col-auto">
                                <h6 class=" m-b-10">Voltage</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@section('scripts')

@endsection
@endsection
