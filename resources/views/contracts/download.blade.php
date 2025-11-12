<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>AMC Contract</title>
    <style>
        @font-face {
        font-family: SourceSansPro;
        src: url(SourceSansPro-Regular.ttf);
        }

        .clearfix:after {
        content: "";
        display: table;
        clear: both;
        }

        a {
        color: #0087C3;
        text-decoration: none;
        }

        body {
        position: relative;
        width: 100%;
        height: 29.7cm;
        margin: 0 auto;
        color: black;
        background: #FFFFFF;
        /* font-family: Arial, sans-serif; */
        font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;

        font-size: 12px;
        font-family: SourceSansPro;
        }
        p{
            font-size: 12px;
        }
        header {
        padding: 0px 0;
        margin-bottom: 0px;
        height: 120px;
        border-bottom: 2px solid #000;
        }

        #logo {
        float: left;
        margin-bottom: 8px;
        /* margin-bottom: 10px; */
        }

        #logo img {
        height: 90px;
        }

        #company {
        float: right;
        text-align: right;
        }
        .company{

            float: right;
            margin-top: 35px;
            /* text-align: right; */
        }
        .company .brand-title{
            font-size: 48px;
            text-transform: uppercase;
            color: rgb(118, 146, 60);
            font-weight: bold;
            margin-top: 5px;
            font-family: 'Times New Roman', Times, serif !important;
        }

        .company .brand-subtitle{
            font-size: 24px;
            color: rgb(118, 146, 60);
            margin-top: 5px;
            font-weight: 700;
        }

        .company-address{
            text-align: center;
            font-size: 10px;
            margin-top: 2px;
        }
        #details {
        margin-bottom: 50px;
        }
        #row .date{
            float:left;
        }
        #row .ref-no{
            float:right;
        }
        #client {
        padding-left: 6px;
        border-left: 6px solid #0087C3;
        float: left;
        }

        #client .to {
        color: #777777;
        }

        h2.name {
        font-size: 1.4em;
        font-weight: normal;
        margin: 0;
        }

        #invoice {
        float: right;
        text-align: right;
        }

        #invoice h1 {
        color: #0087C3;
        font-size: 2.4em;
        line-height: 1em;
        font-weight: normal;
        margin: 0  0 10px 0;
        }

        #invoice .date {
        font-size: 1.1em;
        color: #777777;
        }

        table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
        margin-bottom: 20px;

        }

        table, th, td {
        border: 1px solid black;
        }
        table th,
        {
            padding: 8px;
            text-align: center;
        }

        table th {
        white-space: nowrap;
        /* font-weight: normal; */
        }

        table td {
        text-align: center;
        padding: 5px;

        }

        table td h3{

        font-size: 1em;
        /* font-weight: normal; */
        margin: 0 0 0.2em 0;
        }

        table .no {
        font-size: 1em;
        text-align: center;

        }

        table .desc {
        text-align: center;
        }

        /* table .unit {
        background: #DDDDDD;
        } */

        table .qty {
        }

        /* table .total {
        background: #57B223;
        color: #FFFFFF;
        } */

        table td.unit,
        table td.qty,
        table td.total {
        font-size: 1em;
        }

        table tfoot tr:last-child td {
        /* color: #57B223; */
        font-size: 1.2em;
        /* border-top: 1px solid #57B223; */

        }


        #thanks{
        font-size: 2em;
        margin-bottom: 50px;
        }

        #notices{
        /* padding-left: 6px; */
        /* border-left: 6px solid #0087C3; */
        }

        /* #notices .notice {
        font-size: 1.0em;
        margin-top: 5px;
        } */

        footer {
        color: #777777;
        width: 100%;
        height: 30px;
        position: absolute;
        bottom: 0;
        border-top: 1px solid #AAAAAA;
        padding: 8px 0;
        text-align: center;
        }
        h3,h4 {
            margin: 0.3rem,0.3rem,0.3rem,0px;
        }
        .title{
            padding-right: 40px;
            font-size: 12px;
            display: inline-block;
            width: 100px;
            margin-top: 5px;

        }
        .devider{
            padding-right:10px ;
            font-size: 12px;
            margin-top: 5px;
        }
        .value{
            font-size: 12px;
            margin-top: 5px;
            display: inline-block;
        }
        .subject{
            font-size: 16px;
            width: 80%;
            display: inline-block;
            margin-top: 5px;

        }
        #page-break{
             page-break-after: always;

        }
    </style>
</head>
<body>
<div class="page-body">
    <header class="clearfix">
      <div id="logo">
        <img src="{{public_path('/images/pv.jpg')}}" style="height: 90px; width:90px;margin-left: 15px;margin-top: 0px">
      </div>
      <div class="company">
          <span class="brand-title">POWER VISION</span><br>
          <span class="brand-subtitle">INFOSERVICES PVT LTD</span>
      </div>

    </header>
    <p class="company-address"> 1 whispering wood new DP Road baner Sales off-Plot No 10, Satyamev Society, Behind K.B.K. House, Bavdhan Pune – 411021|Tel: 020-32402046</p>
    <main>
            <div id="row" class="clearfix">
                <h4 style="margin-top: 10px; text-align:center;">ANNUAL MAINTAINANCE CONTRACT FOR UPS SYSTEMS</h4>
            </div><br>
            <div class="clearfix" id="page-break" style="padding-top: 15px;">
                <span class="title">Ref. No.</span>  <span class="devider">:</span>  <span class="value"> {{ $contract->ref_no }}  </span> <br>
                <span class="title"> Model No. </span> <span class="devider">:</span>  <span class="value"> As per Annexure A</span><br>
                <span class="title"> Location </span> <span class="devider">:</span>  <span class="value"> Baner, Pune</span><br>
                <p>The Annual Maintenance Contract is executed between the following parties in respect of the maintenance of the above system.</p>
                <h4 >Power Vision Infoservices Pvt. Ltd.</h4>
                <span class="value" style="margin-top: 1rem;">1st Floor, Whispering Woods, S. No. 66/5, Plot No. 12,</span><br>
                <span class="value">New D.P. Road, Opp. Emerald City, Baner Road,</span><br>
                <span class="value">Baner, Pune - 411045, India.</span><br>
                <span class="value" style="margin-top: 1rem;">(Sales Office.) S. NO. 13/3/2, Vrindavan, Plot No. 10, Satyamev Co-op. Hsg. Society,</span><br>
                <span class="value">Near Bank of Maharashtra, Bavdhan, Pune - 411021</span><br>
                <span class="value">Phone : 020-22952386/22952387</span><br>
                <span class="value">Website : www.powervision.net.in</span><br>
                <span class="value">GST : 27AAICP4248A1ZL</span><br>

                <span class="value" style="margin-top: 1rem;">Herein after referred to as M/S Power Vision</span><br>
                <span class="value" style="margin-top: 1rem;">AND</span><br>

                <h4 class="mt-2" style="margin-top: 1rem;">{{ $contract->account['name'] }}</h4>
                <span class="value">{{ $contract->account['bill_addr'] }}</span><br>
                <span class="value">{{ $contract->account['bill_city'] }}, {{ $contract->account['bill_zip'] }} {{ $contract->account['bill_state'] }}, {{ $contract->account['bill_country'] }} </span><br>
                 @if($contract->location != null)
                            <span class="value">Location : {{ $contract->location }}</span><br>
                            @endif
                <span class="value" style="margin-top: 1rem;">Herein after referred to as ‘The Customer’.</span><br>
                <span class="value" style="margin-top: 1.5rem;">The terms and conditions of the Comprehensive AMC are as follows:</span><br>
                {!! $contract->terms_conditions !!}

                <span class="value" style="margin-top: 2rem; font-weight:bold">KINDLY AVAIL OUR CUSTOMER HELPLINE - 91-20-32402046</span><br>

                <span class="value" style="margin-top: 2rem;">M/s Power Vision Authorized Signatory</span><br>
                <span class="value" style="margin-top: 1.5rem;">{{ $contract->own_auth_sign_name }} ({{ $contract->own_auth_sign_mobile }})</span><br>
                <span class="value" >{{ $contract->own_auth_sign_desn }} </span><br>

                <span class="mt-4 value" style="margin-top: 2rem;">Customer’s Authorized Signatory</span><br>
                <span class="mt-3 value" style="margin-top: 1.5rem;">Name : {{ $contract->cust_auth_sign_name }} </span><br>
                <span class="mt-1 value" >Designation : {{ $contract->cust_auth_sign_desn }} </span><br>
                <span class="mt-1 value">Seal :  </span><br>
            </div>

            <h4 style="margin-top: 10px; text-align:center;">ANNEXURE A</h4>
            <h4 style="text-align:center;margin-top: 5px; text-transform:uppercase">OFFER FOR {{ $contract->type }} AMC</h4>
            <table cellspacing="0" cellpadding="0">
              <thead>
                <tr>
                  <th class="no">Product Desciption</th>
                  <th class="desc">HSN</th>
                  <th class="unit">Rating/Capacity</th>
                  <th class="qty">Sr. No.</th>
                  <th class="qty">Amount</th>
                  <th class="qty">Quantity</th>
                  <th class="qty">Total (Rs.)</th>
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
                    <td colspan="4"></td>
                    <td colspan="2"><strong> Total Amount</strong></td>
                    <td ><strong> {{ number_format($contract->items->sum('amount'),2) }} </strong></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                    <td colspan="2"><strong> GST 18%</strong></td>
                    <td ><strong> {{ number_format(($contract->items->sum('amount') * (18/100)),2) }} </strong></td>
                </tr>
                <tr>
                    <td colspan="4"></td>

                    <td colspan="2"><strong> Nett Amount</strong></td>
                    <td ><strong> {{ number_format(($contract->items->sum('amount') * (18/100) + $contract->items->sum('amount')),2) }} </strong></td>
                </tr>
              </tbody>

            </table>
            {{-- <div id="thanks">Thank you!</div> --}}
            <div id="clearfix" style="padding-top: 15px;">
                <h3><u> Terms & Conditions:</u></h3>
                <span class="title">Taxes</span>  <span class="devider">:</span>  <span class="value"> {{ $contract->taxes }}  </span> <br>
                <span class="title">Payment</span>  <span class="devider">:</span>  <span class="value"> {{ $contract->payment }}  </span> <br>
                <span class="title">Contract Period</span>  <span class="devider">:</span>  <span class="value"> {{ isset($contract->contract_start) ?  \Carbon\Carbon::parse($contract->contract_start)->format('dS M Y') : ''  }} {{ isset($contract->contract_end) ? 'To '. \Carbon\Carbon::parse($contract->contract_end)->format('dS M Y') : ''  }} </span> <br>
                <span class="title">Validity of Offer</span>  <span class="devider">:</span>  <span class="value"> {{ $contract->validity }} Days  </span> <br>

            </div>
            <div class="clearfix">
                <span class="value" style="margin-top: 3rem"> Thanks and regards.</span>
                <p>

                    For <b>PowerVision Infoservices Pvt. Ltd. </b> <br><br>

                    <strong>{{ $contract->owner['first_name'] }} {{ $contract->owner['last_name'] }} <br> Sales Manager <br> Mo. {{ $contract->owner['mobile'] }}</strong> <br>
                    Pune.
                </p>
            </div>
          </main>
    </div>
</body>
</html>
