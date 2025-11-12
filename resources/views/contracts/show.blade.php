@extends('layouts.master')
@section('title', 'Contract')
@section('style')
<style>
table{
  height:100px;
}
td {
  white-space: normal !important; // To consider whitespace.
}
p{
    margin-bottom: 5px !important;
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
                    <h4 class="test text-dark">AMC Contract</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('contracts.index')}}">Contract</a> </li>
                </ul>

            </div>

        </div>
    </div>

</div>
  <!-- /.content-header -->
<div class="page-body">
        <div class="container px-2">
            @if (Session::has('msg'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>Success!</strong> {{ Session::get('msg') }}.
        </div>
        @endif
            <div class="card mb-2">
                <div class="card-header border-bottom">
                    <div class="btn-group float-right" role="group" aria-label="Button group">
                        @hasrole('Admin')
                        @if ($contract->status == 'In Review')
                        <a  href="{{route('contracts.status',$contract->id)}}" class="btn btn-sm btn-outline-secondary btn-secondary">Approve</a>
                        @endif
                        @endhasrole
                        <a target="_blank" href="{{route('contracts.download',$contract->id)}}" class="btn btn-sm btn-outline-secondary btn-secondary">Download</a>
                        <a href="{{route('contracts.edit',$contract->id )}}" class="btn btn-sm btn-outline-secondary btn-secondary"> Edit</a>
                        <a href="{{ url('/contract/delete',$contract->id ) }}" class="btn btn-sm btn-outline-secondary btn-secondary">Delete</a>
                    </div>
                    <h4>{{ $contract->ref_no }} </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <h6>Account Name : </h6>
                            <p class="text-inverse font-weight-bold">
                                <a href="/account/{{ $contract->account['id'] }}">{{ $contract->account['name'] }}</a>
                            </p>
                        </div>
                        <div class="col-sm-3">
                            <h6>Contract Type : </h6>
                            <p class="text-inverse font-weight-bold">
                                {{ $contract->type  }}
                            </p>
                        </div>
                        <div class="col-sm-3">
                            <h6>Status : </h6>
                            <p class="text-inverse font-weight-bold">
                                {{ $contract->status }}
                            </p>
                        </div>
                        <div class="col-sm-3">
                            <h6>Contract Owner : </h6>
                            <p class="text-inverse font-weight-bold">
                                {{ $contract->owner['first_name'] }} {{ $contract->owner['last_name'] }}
                            </p>
                        </div>
                    </div>

            </div>
        </div>
        <div class="card mb-2">
            <div class="card-body">
                {{-- <div class="col-sm-12 " style="border:2px solid #8a9199;"> --}}
                    <div class="row">
                        <div class="col-md-4">
                            <img src="/images/pv.jpg" style="height: 90px; width:90px;margin-left: 15px;margin-top: 5px">
                        </div>
                        <div class="col-md-8 text-right" style="color:rgb(118,146,60);text-transform:uppercase">
                            <h1 ><strong> POWER VISION </strong></h1>
                            <h3>INFOSERVICES PVT LTD</h3>
                        </div>
                        <div class="col-sm-12 text-center " style="border-top: 2px solid #000;">
                            <p class="pt-2"> 1 whispering wood new DP Road baner Sales off-Plot No 10, Satyamev Society, Behind K.B.K. House, Bavdhan Pune – 411021|Tel: 020-32402046</p>
                        </div>

                        <div class="col-sm-12 text-center">
                            <h6><strong> ANNUAL MAINTAINANCE CONTRACT FOR UPS SYSTEMS</strong></h6>
                        </div>

                        <div class="col-sm-12 mt-4 ">
                            <span class="d-inline-block pb-2" style="width:100px;">  Ref. No.  </span> <span class="px-3">:</span> <span> {{ $contract->ref_no }}</span><br>

                            <span class="d-inline-block pb-2" style="width:100px;">  Model No.  </span> <span class="px-3">:</span> <span> As per Annexure A</span><br>

                            <span class="d-inline-block pb-2" style="width:100px;">  Location  </span> <span class="px-3">:</span> <span> Baner, Pune.</span><br>

                            <span >  The Annual Maintenance Contract is executed between the following parties in respect of the maintenance of the above system.</span><br>
                        </div>
                        <div class="col-sm-12 mt-4">
                            <h6> <strong> Power Vision Infoservices Pvt.Ltd.</strong> </h6>
                            <span class="mb-1 d-inline-block">1st Floor, Whispering Woods, S. No. 66/5, Plot No. 12,</span><br>
                            <span class="mb-1 d-inline-block">New D.P. Road, Opp. Emerald City, Baner Road,</span><br>
                            <span class="mb-1 d-inline-block">Baner, Pune - 411045, India.</span><br>
                            <span class="mb-1 d-inline-block">(Sales Office.) S. NO. 13/3/2, Vrindavan, Plot No. 10, Satyamev Co-op. Hsg. Society,</span><br>
                            <span class="mb-1 d-inline-block">Near Bank of Maharashtra, Bavdhan, Pune - 411021</span><br>
                            <span class="mb-1 d-inline-block">Phone : 020-22952386/22952387</span><br>
                            <span class="mb-1 d-inline-block">Website : www.powervision.net.in</span><br>
                            <span class="mb-1 d-inline-block">GST : 27AAICP4248A1ZL</span><br>

                            <span class="mt-3 mb-2 d-inline-block">Herein after referred to as M/S Power Vision</span><br>
                            <span class="d-inline-block">AND</span><br>

                            <h6 class="mt-2"><strong>{{ $contract->account['name'] }}</strong></h6>
                            <span class="mb-1 d-inline-block">{{ $contract->account['bill_addr'] }}</span><br>
                            <span class="mb-1 d-inline-block">{{ $contract->account['bill_city'] }}, {{ $contract->account['bill_zip'] }} {{ $contract->account['bill_state'] }}, {{ $contract->account['bill_country'] }} </span><br>
                            @if($contract->location != null)
                            <span class="mb-1 d-inline-block">Location : {{ $contract->location }}</span><br>
                            @endif
                            <span class="mt-3 mb-2 d-inline-block">Herein after referred to as ‘The Customer’.</span><br>
                        </div>
                        <div class="col-sm-12 mt-3">
                            <span class="mt-3 mb-2 d-inline-block">The terms and conditions of the Comprehensive AMC are as follows:</span><br>
                            {!! $contract->terms_conditions !!}
                        </div>
                        <div class="col-sm-12 mt-3">
                            <span><strong> KINDLY AVAIL OUR CUSTOMER HELPLINE - 91-20-32402046 </strong></span><br>

                            <span class="mt-3 d-inline-block">M/s Power Vision Authorized Signatory</span><br>

                            <span class="mt-3 d-inline-block">{{ $contract->own_auth_sign_name }} ({{ $contract->own_auth_sign_mobile }})</span><br>
                            <span class="mt-1 d-inline-block">{{ $contract->own_auth_sign_desn }} </span><br>

                            <span class="mt-4 d-inline-block">Customer’s Authorized Signatory</span><br>
                            <span class="mt-3 d-inline-block">Name : {{ $contract->cust_auth_sign_name }} </span><br>
                            <span class="mt-1 d-inline-block">Designation : {{ $contract->cust_auth_sign_desn }} </span><br>
                            <span class="mt-1 d-inline-block">Seal :  </span><br>
                        </div>
                    </div>
                {{-- </div> --}}
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="text-center">
                    <h6>ANNEXURE A</h6>
                    <h6 class="text-uppercase"><strong>OFFER FOR {{ $contract->type }} AMC</strong></h6>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>HSN</th>
                            <th>Rating/Capacity</th>
                            <th>Sr. No.</th>
                            <th>Amount</th>
                            <th>Quantity</th>
                            <th>Total</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contract->items as $item)
                        <tr>
                            <td>{{ $item->product_desc }}</td>
                            <td>{{ $item->hsn }}</td>
                            <td>{{ $item->rating }}</td>
                            <td>{{ $item->sr_no }}</td>
                            <td>{{ number_format($item->rate, 2) }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>{{ number_format($item->amount, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td ></td>
                            <td ></td>
                            <td ></td>
                            <td ></td>
                            <td ></td>
                            <td ><strong> Total Amount</strong></td>
                            <td ><strong> {{ number_format($contract->items->sum('amount'),2) }} </strong></td>
                        </tr>
                        <tr>
                            <td ></td>
                            <td ></td>
                            <td ></td>
                            <td ></td>
                            <td ></td>
                            <td ><strong> GST 18%</strong></td>
                            <td ><strong> {{ number_format(($contract->items->sum('amount') * (18/100)),2) }} </strong></td>
                        </tr>
                        <tr>
                            <td ></td>
                            <td ></td>
                            <td ></td>
                            <td ></td>
                            <td ></td>
                            <td ><strong> Nett Amount</strong></td>
                            <td ><strong> {{ number_format(($contract->items->sum('amount') * (18/100) + $contract->items->sum('amount')),2) }} </strong></td>
                        </tr>
                    </tbody>
                </table>
                <div class="mt-5">
                    <h6><u>Terms and Conditions :</u></h6>
                    <span class="d-inline-block mb-1" style="width: 150px;">Taxes</span> <span class="px-3">:</span><span>{{ $contract->taxes }}</span><br>
                    <span class="d-inline-block mb-1" style="width: 150px;">Payment</span> <span class="px-3">:</span><span>{{ $contract->payment }}</span><br>
                    <span class="d-inline-block mb-1" style="width: 150px;">Contract Period</span> <span class="px-3">:</span><span>{{ isset($contract->contract_start) ?  \Carbon\Carbon::parse($contract->contract_start)->format('dS M Y') : ''  }} {{ isset($contract->contract_end) ? 'To '. \Carbon\Carbon::parse($contract->contract_end)->format('dS M Y') : ''  }}</span><br>
                    <span class="d-inline-block mb-1" style="width: 150px;">Validity of Offer</span> <span class="px-3">:</span><span>{{ $contract->validity }} Days</span><br>
                </div>
                <div class="mt-5">
                    <span class="mb-2">Thanks & Regards</span><br>
                    <span class="mb-2">For <strong>PowerVision Infoservices Pvt. Ltd.</strong></span><br>
                    <span class="mb-2"> {{ $contract->owner['first_name'] }} {{ $contract->owner['last_name'] }}</span><br>
                    <span class="mb-2"> Sales Manager</span><br>
                    <span class="mb-2">Mo. {{ $contract->owner['mobile'] }}</span><br>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
</script>
@endsection
