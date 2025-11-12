@extends('layouts.master')

@section('title', 'organization')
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
                    <h4>Organization Information</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{url('organizations')}}">organization</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="page-body">

 
    <div class="row">
    <div class="col-sm-12">
    <div class="card">
        <h5 class="card-header">
            <a data-toggle="collapse" href="#call-info" aria-expanded="true" aria-controls="call-info" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                    <h5>Organization Information</h5> 
            </a>
        </h5>
        <div id="call-info" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div id="view-info">
                        <div class="row">
                            <div class="col-lg-6">
                                <table class="table table-responsive m-b-0">
                                    <tr>
                                        <th class="social-label b-none p-t-0">Organization Name</th>
                                        <td class="social-user-name b-none p-t-0 ">: {{$data->org_name}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Email</th>
                                        <td class="social-user-name b-none ">: {{$data->email}}</td> 
                                        </tr>
                                    <tr>
                                        <th class="social-label b-none">Address</th>
                                        <td class="social-user-name b-none ">:{{isset($data->address_line1) ? $data->address_line1.',' : ''}}  {{ $data->address_line2 }}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">City</th>
                                        <td class="social-user-name b-none ">:{{$data->city['name']}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">State</th>
                                        <td class="social-user-name b-none ">:{{$data->state['name']}}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-lg-6">
                                <table class="table table-responsive m-b-0">
                                    <tr>
                                        <th class="social-label b-none p-t-0">Organization Type</th>
                                        <td class="social-user-name b-none p-t-0 ">: {{$data->org_type['name']}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Mobile No</th>
                                        <td class="social-user-name b-none ">: {{$data->mobile_no}}</td> 
                                        </tr>
                                    <tr>
                                        <th class="social-label b-none">Location</th>
                                        <td class="social-user-name b-none ">: {{$data->location['name']}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Zip Code</th>
                                        <td class="social-user-name b-none ">: {{$data->zipcode}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Country</th>
                                        <td class="social-user-name b-none ">: {{$data->country['name']}}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>  
                        </div>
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