<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>COPF</title>
    <style>

table {
  width: 100%;
  border-collapse: collapse;
  border-spacing: 0;
  margin-bottom: 20px;
    /*table-layout: fixed;*/
}

table, th, td {
  border: 1px solid black;
}
table th,
{
    padding: 8px;
    /* text-align: center; */
}

table th {
  white-space: nowrap;
}

table td {
  /* text-align: center; */
  padding: 5px;


},
th{
    text-align: left;
}
#contact-details td{
   
}
</style>
</head>
<body>
<div class="page-body">
    <div class="container_fluid px-2">
        <div class="card card-info card-outline">
            <div class="card-body">
                <div class="col-sm-12 "">
                <div class="row">
                  <div class="col-sm-12 pt-4">
                    <table class="table table-bordered table-sm">
                        <tbody>
                            <tr>
                                <th rowspan="4" style="width: 50%"></th>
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
                                <td colspan="2" class="text-center"><b>Sales Department</b></td>
                            </tr>

                            </tr>
                      </tbody>
                    </table>

                    <table class="table table-bordered table-sm">
                        <tbody>
                            <tr>
                                <th scope="row">Client Name</th>
                                <th >{{$copf->account->name}}</th>
                            </tr>
                            <tr>
                                <th>Billing Address</th>
                                <th>Shipping Address</th>
                            </tr>
                            <tr>
                                <td>{{$copf->account->bill_addr}} , {{$copf->account->bill_city}}, {{$copf->account->bill_state}} {{$copf->account->bill_zip}}, {{$copf->account->bill_country}}</td>
                                <td>{{ $copf->account->ship_addr }}, {{ $copf->account->ship_city }}, {{ $copf->account->ship_state }}, {{ $copf->account->ship_zip }}, {{ $copf->account->ship_country }}</td>

                            </tr>
                            <tr>
                                <th>GST No</th>
                                <td>{{$copf->gst_no}}</td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="table table-bordered table-sm" id="contact-details">
                        <tbody>
                            <tr>
                                <th >Purchase Order No.</th>
                                <td>{{$copf->po_no}}</td>

                                <th scope="row">Dated</th>
                                <td>{{$copf->po_date}}</td>
                            </tr>
                            <tr>
                                <th scope="row">Contact Person</th>
                                <td style=" word-wrap: break-word;">{{$copf->contact_name}}</td>

                                <th scope="row">Email Id</th>
                                <td style=" word-wrap: break-word;">{{$copf->email}}</td>
                            </tr>
                            <tr>
                                <th scope="row">Telephone.</th>
                                <td>{{$copf->telephone}}</td>

                                <th scope="row">Alternate Mobile No:</th>
                                <td>{{ $copf->alternate_mo_no }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Accountant Name</th>
                                <td style=" word-wrap: break-word;">{{$copf->accountant_name}}</td>

                                <th scope="row">Accountant Mobile No:</th>
                                <td>{{ $copf->accountant_mobile }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Accountant Email ID:</th>
                                <td style=" word-wrap: break-word;">{{ $copf->accountant_email }}</td>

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
                                <td></td>
                                <th>Total</th>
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
                                <!-- <th rowspan="4" style="width:30%"></th> -->
                                <th style="width:30%">Taxes-GST</th>
                                <td style="width:20%">{{$copf->taxes_gst}}</td>
                                <th style="width:20%">%</th>
                                </tr>
                            <tr>

                                <td><b>Applicable-GST</b></td>
                                <td>{{$copf->applicable_gst}}</td>
                                <td><b>%</b></td>
                            </tr>
                            <tr>

                                <td><b>Freight</b></td>
                                <td>{{$copf->freight}}</td>
                                <td><b>%</b></td>
                            </tr>
                            <tr>

                                <td><b>Other</b></td>
                                <td>{{$copf->other}}</td>
                                <td><b>%</b></td>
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
                    <table class="table table-bordered table-sm" style="margin-top: 50px;">
                      <tbody>
                            <tr>
                                <th>Order Clearance by</th>
                                <td  rowspan="2" style="width:30%"></td>
                                <td><b>Approved by,</b></td>
                            </tr>
                            <tr>
                                <td style="width:30%">Mr.Priyaranjan Mahapatra</td>

                                <td>Mr.Priyaranjan Mahapatra </td>
                            </tr>
                      </tbody>
                    </table>
                    @can('accountant')
                    <table class="table table-bordered table-sm" style="height:30px">
                        <thead>
                        <tr>
                            <th style="text-align: center"><b><u> To be filed by Accounts </u></b> </th>

                        </tr>
                        </thead>
                    </table>
                    @if (count($copf->accountItems) > 0)
                    <table class="table table-bordered table-sm">
                        <thead>
                            <!-- <tr>
                                <td style="text-align: center" colspan="4"><b><u> To be filed by Accounts </u></b> </td>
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
                                {{-- <th >Contribution Working</th> --}}
                                <td><b>Nett Procurement Cost</b></td>
                                <td>{{ $copf->acc_nett_proc_cost }}</td>

                            </tr>
                            <tr>
                                {{-- <td rowspan="5"></td> --}}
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
</body>
</html>
