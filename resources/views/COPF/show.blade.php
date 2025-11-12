@extends('layouts.master')
@section('title', 'Copf')
@section('style')
<style>
table{
  height:100px;
}
td {
  white-space: normal !important; // To consider whitespace.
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
                    <h4 class="test text-dark">COPF</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('COPF.index')}}">COPF</a> </li>
                </ul>

            </div>

        </div>
        <div class="col-sm-12 text-right mt-3">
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
            <div class="card ">
                <div class="card-header border-bottom">
                    <div class="btn-group float-right" role="group" aria-label="Button group">
                        {{-- @hasrole('Admin')
                        @if ($copf->status == 'In Review')
                        <a  href="{{route('COPF.status',$copf->id)}}" class="btn btn-sm btn-outline-secondary btn-secondary">Approve</a>
                        @endif
                        @endhasrole --}}
                        @can('accountant')
                        <a target="_blank" href="{{route('COPF.download',$copf->id)}}" class="btn btn-sm btn-outline-secondary btn-secondary">Download</a>
                        <a href="{{ url('/copf/accountant',$copf->id ) }}" class="btn btn-sm btn-outline-secondary btn-secondary">Accountant</a>

                        @else
                        <a target="_blank" href="{{route('COPF.download',$copf->id)}}" class="btn btn-sm btn-outline-secondary btn-secondary">Download</a>
                        <a href="{{route('COPF.edit',$copf->id )}}" class="btn btn-sm btn-outline-secondary btn-secondary"> Edit</a>
                        <a href="{{ url('COPF/delete',$copf->id ) }}" class="btn btn-sm btn-outline-secondary btn-secondary">Delete</a>

                        @endcan
                    </div>
                    <h4>{{ $copf->account->name }} </h4>

                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <h6>Account Name : </h6>
                            <p class="text-inverse font-weight-bold">
                                <a href="/account/{{ $copf->account['id'] }}">{{ $copf->account['name'] }}</a>
                            </p>

                        </div>
                        <div class="col-sm-3">
                            <h6>Opportunity Name : </h6>
                            <p class="text-inverse font-weight-bold">
                                <a href="/opportunities/{{ $copf->opportunity['id'] }}">{{ $copf->opportunity['name']  }}</a>
                            </p>
                        </div>
                        <div class="col-sm-3">
                            <h6>Status : </h6>
                            <p class="text-inverse font-weight-bold">
                                {{ $copf->status }}
                            </p>
                        </div>
                        <div class="col-sm-3">
                            <h6>COPF Owner : </h6>
                            <p class="text-inverse font-weight-bold">
                                {{ $copf->owner['first_name'] }} {{ $copf->owner['last_name'] }}
                            </p>
                        </div>
                        @if ($copf->po_file !== null)

                        <div class="col-sm-3">
                            <h6>PO Attatched : </h6>
                            <a href="{{ route('getPoFile', $copf->po_file) }}"><p class="text-inverse font-weight-bold">
                                {{ $copf->po_file }}
                            </p></a>
                        </div>
                        @endif
                    </div>
                <div class="col-sm-12 " style="border:2px solid #8a9199;">
                    <div class="row">
                        <div class="col-sm-12 pt-4 ">
                            <table class="table table-bordered table-sm">
                            <tbody>
                                <tr>
                                    <th rowspan="5" style="width: 60%"></th>
                                    <td><b>COPF No:</b></td>
                                    <td>{{$copf->copf_no}}</td>
                                </tr>
                                <tr>

                                    <td><b>Date:</b></td>
                                    <td>{{$copf->date}}</td>
                                </tr>
                                <tr>
                                    <td><b>Mgr./Exe.:</b></td>
                                    <td>{{ $copf->owner->first_name }} {{ $copf->owner->last_name }}</td>

                                </tr>
                                <tr>
                                    <td colspan="2" class="text-right"><b>Sales Department</b></td>
                                </tr>

                                </tr>
                            </tbody>
                        </table>

                        <table class="table table-bordered table-sm">
                                <tr>
                                    <th >Client Name</th>
                                    <td >{{$copf->account->name}}</td>
                                </tr>
                            <tr>
                                <th>Billing Address</th>
                                <th>Shipping Address</th>
                            </tr>
                            <tr>
                                <td>{{$copf->account->bill_addr}}, {{$copf->account->bill_city}}, {{$copf->account->bill_state}}, {{$copf->account->bill_zip }}, {{$copf->account->bill_country}}</td>
                                <td>{{ $copf->account->ship_addr }}, {{ $copf->account->ship_city }}, {{ $copf->account->ship_state }}, {{ $copf->account->ship_zip }}, {{ $copf->account->ship_country }} </td>
                            </tr>
                            <tr>
                                <th >GST No.</th>
                                <td>{{$copf->gst_no}}</td>
                            </tr>
                        </table>

                        <table class="table table-bordered table-sm">
                            <tbody>
                            <tr>
                                <th scope="row">Purchase Order No.</th>
                                <td>{{$copf->po_no}}</td>

                                <th scope="row">Dated</th>
                                <td>{{$copf->po_date}}</td>
                            </tr>
                            <tr>
                                <th scope="row">Contact Person</th>
                                <td>{{$copf->contact_name}}</td>

                                <th scope="row">Email Id</th>
                                <td>{{$copf->email}}</td>
                            </tr>
                            <tr>
                                <th scope="row">Telephone</th>
                                <td>{{$copf->telephone}}</td>

                                <th scope="row">Alternate Mobile No:</th>
                                <td>{{ $copf->alternate_mo_no }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Accountant Name</th>
                                <td>{{$copf->accountant_name}}</td>

                                <th scope="row">Accountant Mobile No:</th>
                                <td>{{ $copf->accountant_mobile }}</td>
                            </tr>
                            <tr>

                                <th scope="row">Accountant Email ID:</th>
                                <td>{{ $copf->accountant_email }}</td>
                                <th scope="row">Fax No.</th>
                                <td>{{$copf->fax_no}}</td>

                            </tr>
                            </tbody>
                        </table>

                        <table class="table table-bordered table-sm">
                            <tbody>
                            <tr>
                                <th>Product Required</th>
                                <th>Model</th>
                                <th>Make</th>
                                <th>Rate</th>
                                <th>Qty</th>
                                <th>Discount</th>
                                <th>Amount</th>
                            </tr>
                            @foreach($copf->items as $item)
                            <tr>
                                <td>{{$item->product_items}}</td>
                                <td>{{$item->model}}</td>
                                <td>{{ $item->make }}</td>
                                <td>{{ number_format(abs($item->rate),2) }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>{{ number_format($item->discount,2) }}</td>
                                <td>{{ number_format($item->total,2) }}</td>
                            </tr>
                            @endforeach
                                <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td><b>TOTAL</b></td>
                                <td></td>
                                <td></td>
                                <td>{{ number_format($copf->items->sum('amount'),2) }}</td>
                            </tr>
                        </tbody>
                        </table>

                        <table class="table table-bordered table-sm" style="height:30px">
                            <tbody>
                            <tr>
                                <th scope="row">Exe. Sign</th>
                                <td style="width:69.5%"></td>
                            </tr>
                            </tbody>
                        </table>

                        <table class="table table-bordered table-sm">
                            <tbody>
                            <tr>
                                <th rowspan="4" style="width:30%"></th>
                                <th style="width:30%">Taxes-GST</th>
                                <th style="width:20%">{{$copf->taxes_gst}}</th>
                                <td style="width:20%">%</td>
                            </tr>
                            <tr>

                                <td><b>Applicable-GST</b></td>
                                <td><b>{{$copf->applicable_gst}}</b></td>
                                <td>%</td>
                            </tr>
                            <tr>

                                <td><b>Freight</b></td>
                                <td><b>{{$copf->freight}}</b></td>
                                <td>%</td>
                            </tr>
                            <tr>

                                <td><b>Other</b></td>
                                <td><b>{{$copf->other}}</b></td>
                                <td>%</td>
                            </tr>
                            </tbody>
                        </table>

                        <table class="table table-bordered table-sm">
                            <tbody>
                            <tr>
                                <th scope="row" style="width:21.5%">Payment Terms.</th>
                                <td style="width:50%">{{$copf->payment_terms}}</td>
                            </tr>
                            <tr>
                                <th scope="row">Delivery Date.</th>
                                <td>{{$copf->delivery_date}}</td>
                            </tr>
                            <tr>
                                <th scope="row">Installation Date.</th>
                                <td>{{$copf->install_date}}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ $copf->copf_type }}</th>
                                <td>{{ $copf->period }} {{ isset($copf->start_date) ? 'From '. \Carbon\Carbon::parse($copf->start_date)->format('dS M Y') : ''  }} {{ isset($copf->end_date) ? 'To '. \Carbon\Carbon::parse($copf->end_date)->format('dS M Y') : ''  }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Remarks/Note</th>
                                <th scope="row">Terms & Conditions</th>
                                {{-- <td><p>{{ $copf->remarks }}</p></td> --}}
                            </tr>
                            <tr>
                                <td>{{ $copf->remarks }}</td>
                                <td>{{ $copf->terms_cond }}</td>
                            </tr>

                            </tbody>
                        </table>

                        <table class="table table-bordered table-sm" >
                            <tbody>
                                <tr>
                                    <th>Order Clearance by</th>
                                    <td  rowspan="10" style="width:30%"></td>
                                    <td><b>Approved by</b></td>
                                </tr>
                                <tr>
                                    <td rowspan="9.5" style="width:30%">Mr.Priyaranjan Mahapatra</td>

                                    <td rowspan="9.5" class="text-center" style="height:100px">Mr. Priyaranjan Mohapatra</td>
                                </tr>
                            </tbody>
                        </table>
                        @can('accountant')
                        <table class="table table-bordered table-sm" style="height:30px">
                            <thead>
                                <tr>
                                    <th class="text-center"><b><u> To be filed by Accounts </u></b> </th>
                                </tr>
                            </thead>
                        </table>
                        @if (count($copf->accountItems) > 0)
                        <table class="table table-bordered table-sm">
                            <thead>
                                <!-- <tr>
                                    <td class="text-center" colspan="4"><b><u> To be filed by Accounts </u></b> </td>
                                </tr> -->
                                <tr>
                                    <th>Item Name</th>
                                    <th>Rate</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($copf->accountItems as $item)
                                <tr>
                                    <td>{{ $item->item_name }}</td>
                                    <td>{{ number_format($item->rate,2) }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>{{ number_format($item->amount, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif

                        <table class="table table-bordered table-sm">
                            <tbody>

                            <tr>
                                <td><b>Nett Procurement Cost</b></td>
                                <td>{{ $copf->acc_nett_proc_cost }}</td>
                            </tr>
                            <tr>
                                <th> Applicable Taxes on Sale</th>
                                <td>{{ $copf->acc_applicable_tax }}</td>
                            </tr>
                            <tr>
                                <th>Freight</th>
                                <td>{{ $copf->acc_freight }}</td>
                            </tr>
                            <tr>
                                <th>Outstation Installation Charges</th>
                                <td>{{ $copf->acc_install_charge }}</td>
                            </tr>
                            <tr>
                                <th>Regional Credit Share</th>
                                <td>{{ $copf->acc_credit_share }}</td>

                            </tr>
                            <tr>
                                <th>Order Value</th>
                                <td>{{ $copf->acc_order_value }}</td>

                            </tr>


                            </tbody>
                        </table>

                        <table class="table table-bordered table-sm" style="height:30px">
                            <tbody>
                            <tr>
                                <th scope="row" style="width:30%">Contribution on Order</th>
                                <td>{{ $copf->acc_cont_value }}</td>
                            </tr>
                            </tbody>
                        </table>
                        @endcan

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
</script>
@endsection
