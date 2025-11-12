@extends('layouts.master')



@section('title', 'Show')

@section('style')

<style>

    label{

        font-weight:600;

    }
    td {
  word-break: break-all;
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

                    <h4>Call Details</h4>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="page-header-breadcrumb">

                <ul class="breadcrumb-title">

                    <li class="breadcrumb-item">

                        <a href="/home"> <i class="feather icon-home"></i> </a>

                    </li>

                    <li class="breadcrumb-item"><a href="{{ route('mycalls.index') }}">My Calls</a> </li>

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
                    <h5>Call Information</h5> 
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
                                        <th class="social-label b-none p-t-0">Call Date</th>
                                        <td class="social-user-name b-none p-t-0 ">:{{$data->call_date}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Call Type</th>
                                        <td class="social-user-name b-none ">:{{$data->call_type}}</td>
                                        </tr>
                                    <tr>
                                        <th class="social-label b-none">Opportunities</th>
                                        <td class="social-user-name b-none ">:{{$data->callstatus->callStatus}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Subject</th>
                                        <td class="social-user-name b-none ">:{{$data->subject}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Visit Type</th>
                                        <td class="social-user-name b-none ">:{{$data->visit_type}}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-lg-6">
                                <table class="table table-responsive m-b-0">
                                    <tr>
                                        <th class="social-label b-none p-t-0">Call Related To</th>
                                        <td class="social-user-name b-none p-t-0 ">: {{$data->relatedto->relatedTo}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">FollowUp Date</th>
                                        <td class="social-user-name b-none ">: {{$data->followup_date}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Products to be Pitched</th>
                                        <td class="social-user-name b-none ">: {{$data->pitched_product}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Call Description</th>
                                        <td class="social-user-name b-none ">: {{$data->discription}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Created at</th>
                                        <td class="social-user-name b-none ">: {{ date('d-M-Y, h:i a',strtotime($data->created_at)) }}</td>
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
    <div class="card">
        <h5 class="card-header">
            <a data-toggle="collapse" href="#customer-info" aria-expanded="true" aria-controls="customer-info" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                    <h5>Customer Information</h5> 
            </a>
        </h5>
        <div id="customer-info" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div id="view-info">
                        <div class="row">
                            <div class="col-lg-6">
                                <table class="table table-responsive m-b-0">
                                    <tr>
                                        <th class="social-label b-none p-t-0">Contact Person Name</th>
                                        <td class="social-user-name b-none p-t-0 ">:{{$data->customer->contact_PersonName}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Contact No.</th>
                                        <td class="social-user-name b-none ">:{{$data->customer->mobile_no}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Customer Type</th>
                                        <td class="social-user-name b-none ">:{{$data->customer->type_of_customer}}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-lg-6">
                                <table class="table table-responsive m-b-0">
                                    <tr>
                                        <th class="social-label b-none p-t-0">Email</th>
                                        <td class="social-user-name b-none p-t-0 ">: {{$data->customer->email_id}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">LandLine Number:</th>
                                        <td class="social-user-name b-none ">: {{$data->customer->landline_no}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Company Name:</th>
                                        <td class="social-user-name b-none ">: {{$data->customer->company_name}}</td>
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
    <div class="col-sm-12">

            <a href="{{ route('mycalls.index') }}" class="btn btn-secondary float-right">Back</a>

        </div>
    </div>

    

</div>

@endsection