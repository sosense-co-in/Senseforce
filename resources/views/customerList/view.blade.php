@extends('layouts.master')

@section('title', 'Customer')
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
                    <h4>Customer Details</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Customer Details</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>


<div class="page-body">
    <div class="card">
        <div class="card-header row pb-0">
            <div class="col-sm-6">
            <h4>{{$cust->company_name}} <span class="label label-inverse d-inline mx-2">{{ $cust->status['callStatus'] ?? 'status' }}</span></h4>
                    <h5>{{$cust->contact_PersonName}}</h5><br>
                    <h5>{{$cust->mobile_no}}</h5><br>
                    <h5>{{$cust->email_id}}</h5><br>
                    <h5>{{$cust->address_line1}}</h5>
                    <h5>{{$cust->address_line2}}</h5>
            </div>
            <div class=" col-sm-6">
                    <a href="{{route('mycalls.followUp',$cust->id)}}" class="btn float-right btn-info btn-sm">Create Call</a>
                    <a href="{{route('mycalls.customers')}}" class="btn float-right btn-secondary btn-sm m-r-5">Back</a>
            </div>

        </div>
        <div class="card-body">
            @if(Session::has('flash_message'))
                <div class="alert alert-dismissable alert-success ">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  {{ Session::get('flash_message') }}
                </div>
            @endif

            <ul class="nav nav-tabs md-tabs " role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#overview" role="tab"><i class="icofont icofont-ui-user"></i> Overview</a>
                    <div class="slide"></div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#call-history" role="tab"><i class="icofont icofont-support "></i> Call History</a>
                    <div class="slide"></div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#quotations" role="tab"><i class="icofont icofont-ui-message"></i>Quotaions</a>
                    <div class="slide"></div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#others" role="tab"><i class="icofont icofont-ui-settings"></i>Other</a>
                    <div class="slide"></div>
                </li>
            </ul>
            <div class="tab-content card-block">
                <div class="tab-pane active" id="overview" role="tabpanel">
                    <div class="card latest-update-card">
                        <div class="card-header">
                            <h5>Latest Updates</h5>
                        </div>
                        <div class="card-block">
                            <div class="latest-update-box">
                            @foreach ($all as $item)
                                <div class="row p-t-20 p-b-30">
                                    <div class="col-auto text-right update-meta">
                                        <p class=" m-b-0 d-inline">{{ (isset($item->quotation_no)) ? $item->created_at->format('d-M-Y') : \Carbon\Carbon::create($item->call_date)->format('d-M-Y')}}</p>
                                        <i class="feather {{ (isset($item->quotation_no))? 'icon-mail bg-inverse': 'icon-phone bg-success' }}  update-icon"></i>
                                    </div>
                                    <div class="col">
                                        <a href="{{ (isset($item->quotation_no))? route('email.read',$item->id): route('mycalls.show',$item->id)}}">
                                            <h6> {{ $item->subject}}</h6>
                                        </a>
                                        @if ((isset($item->quotation_no)))
                                            <p class="text-muted m-b-0">New Quotatition sent.</p>

                                        @else
                                        <p class="text-muted m-b-0">{{isset($item->discription)? $item->discription : 'new Call created'}}</p>

                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            </div>
                            {{-- <div class="text-center">
                            <a href="#!" class="b-b-primary text-primary">View all</a>
                            </div> --}}
                        </div>
                    </div>

                </div>
                <div class="tab-pane" id="call-history" role="tabpanel">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                            <thead>
                            <tr>
                                <th>Sr no.</th>
                                <th>Call Date</th>
                                <th>Call status</th>
                                <th>Follow up date</th>
                                <th>Related to</th>
                                <th>Created at</th>
                                <th>Remark</th>
                            </tr>
                            </thead>

                            <tbody>
                            @php
                                $x = 1;
                            @endphp

                            @foreach($calls as $call)
                                <tr>
                                    <td>{{ $x++ }}</td>
                                    <td>{{$call->call_date}}</td>

                                    @if($call->callStatus)
                                        <td>{{$call->callStatus}}</td>
                                    @else
                                        <td>-----</td>
                                    @endif

                                    @if($call->followup_date)
                                        <td>{{$call->followup_date}}</td>
                                    @else
                                        <td>-----</td>
                                    @endif

                                    @if($call->relatedTo)
                                        <td>{{$call->relatedTo}}</td>
                                    @else
                                        <td>-----</td>
                                    @endif

                                    @if($call->created_at)
                                        <td>{{$call->created_at->format('Y-m-d')}}</td>
                                    @else
                                        <td>-----</td>
                                    @endif

                                    @if($call->discription)
                                        <td>{{$call->discription}}</td>
                                    @else
                                        <td>-----</td>
                                    @endif
                                </tr>
                            @endforeach
                            </tbody>
                            </table>
                </div>
                <div class="tab-pane" id="quotations" role="tabpanel">
                    <table class="table table-light">
                        <thead class="thead-light">
                            @php
                                $y=1;
                            @endphp
                            <tr>
                                <th>#</th>
                                <th>Quotatition No</th>
                                <th>Quotatition Date</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cust->quotations as $item)
                            <tr>
                                <td>{{$y++}}</td>
                                <td>
                                <a href="{{ route('quotations.show',$item->id) }}">
                                        {{ $item->quotation_no}}
                                    </a>
                                </td>
                                <td>{{ $item->date}}</td>
                                <td>{{ $item->items->sum('total_cost')}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane" id="others" role="tabpanel">
                    <h6>Created at : {{ $cust->created_at }}</h6>
                    <h6>Updated at : {{ $cust->updated_at }}</h6>
                </div>
            </div>

</div>
</div>
</div>
@endsection
