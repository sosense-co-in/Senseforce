<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Quotation</title>
    <style>
        /* body {
            margin: 0;
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
        } */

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
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
            font-size: 14px;
            font-family: SourceSansPro;
        }

        p {
            font-size: 16px;
        }

        header {
            padding: 0px 0;
            margin-bottom: 0px;
            height: 120px;
            border-bottom: 2px solid #000;
        }

        #logo {
            float: left;
            margin-bottom: 8pxpx;
        }

        #logo img {
            height: 90px {
     xt-align: right;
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

        .company-address {
            text-align: center;
            font-size: 14px;
            margin-top: 2px;
        }

        #details {
            margin-bottom: 50px;
        }

        #row .date {
            float: left;
        }

        #row .ref-no {
            float: right;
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
            margin: 0 0 10px 0;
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

        table th {
            padding: 8px;
            text-align: center;
        }

        table td {
            text-align: center;
            padding: 5px;
        }

        table .total {
            text-align: right;
            padding: 5px;
        }

        table td h3 {
            font-size: 1em;
            margin: 0 0 0.2em 0;
        }

        table .no {
            font-size: 1em;
            text-align: center;
        }

        table .desc {
            text-align: left;
        }

        table .unit {
            text-align: right;
        }

        table .qty {
        }

        table td.unit,
        table td.qty,
        table td.total {
            font-size: 1em;
        }

        table tfoot tr:last-child td {
            font-size: 1.2em;
        }

        .title {
            padding-right: 60px;
            font-size: 16px;
            display: inline-block;
            width: 100px;
        }

        #thanks {
            font-size: 2em;
            margin-bottom: 50px;
        }

        #notices {
        }

        #notices .notice {
            font-size: 1.0em;
            margin-top: 5px;
        }

        footer {
            color: darkslategray;
            width: 100%;
            height: 15px;
            position: absolute;
            bottom: 0;
            border-top: 1px solid #AAAAAA;
            padding: 8px 0;
            text-align: center;
        }

        h3, h4 {
            margin: 0.3rem, 0.3rem, 0.3rem, 0px;
        }

        .devider {
            padding-right: 10px;
            font-size: 16px;
        }

        .value {
            font-size: 16px;
        }

        .subject {
            font-size: 16px;
            width: 80%;
            display: inline-block;
            margin-top: 2px;
        }

        #watermark {
            position: fixed;
            top: 40%;
            width: 100%;
            text-align: center;
            opacity: .2;
            z-index: -1000;
        }

        .notice ul li {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div id="watermark">
        <img src="{{ public_path('/images/pv.jpg') }}" width="300px" alt="">
      </div>
<div class="page-body">
    <header class="clearfix">
      <div id="logo">
        <img src="{{ public_path($quotation->template->logo) }}" style="height: 90px; width:90px;margin-left: 15px;margin-top: 0px">
      </div>
      <div class="company">
          <span class="brand-title">{{ $quotation->template->company_name }}</span><br>
          <span class="brand-subtitle">{{ $quotation->template->subtitle }}</span>
      </div>

    </header>
        <p class="company-address text-center"> {{-- {{ $quotation->template->full_address }} --}}</p>
        <main>
            <div class="clearfix">
                <span><strong>Date:</strong> {{ \Carbon\Carbon::create($quotation->date)->format('l, d-M-Y') }}</span>
                <span style="float: right;"><strong>Ref No.:</strong> {{ $quotation->quotation_no }}</span>
            </div>
            <div class="clearfix mt-4">
                <p>To,</p>
                <span><strong>{{ htmlspecialchars($quotation->account['name'] ?? '', ENT_QUOTES, 'UTF-8') }}</strong></span><br>
                <span>{{ htmlspecialchars($quotation->contact['salutation'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['first_name'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['last_name'] ?? '', ENT_QUOTES, 'UTF-8') }}</span><br>
                <span>{{ htmlspecialchars($quotation->account['bill_addr'] ?? '', ENT_QUOTES, 'UTF-8') }}</span><br>
                <span>{{ htmlspecialchars($quotation->account['bill_city'] ?? '', ENT_QUOTES, 'UTF-8') }}</span>
            </div>
            <div class="clearfix mt-4">
                <span><strong>Kind Attn.:</strong> {{ htmlspecialchars($quotation->contact['salutation'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['first_name'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['last_name'] ?? '', ENT_QUOTES, 'UTF-8') }}</span><br>
                <span><strong>Subject:</strong> {{ htmlspecialchars($quotation->subject ?? '', ENT_QUOTES, 'UTF-8') }}</span>
            </div>
            <div class="clearfix mt-3">
                <p>
                    Dear Sir/Ma'am,<br>
                    Kind Regards<br>
                    With reference to the above and subsequent discussions had with you, we thank you for your valuable enquiry and
                    are pleased to submit our competitive offer as given.
                </p>
            </div>
            <!-- Regular Items Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-light">
                    <thead>
                        <tr>
                            <th colspan="{{ $quotation->items->sum('gst_rate') > 0 ? 8 : 5 }}" class="text-center">Quotation Items</th>
                        </tr>
                        <tr>
                            <th style="text-align:center">Sr. No.</th>
                            <th>Item Description</th>
                            <th style="text-align:center">Cost Per Unit</th>
                            <th style="text-align:center">Quantity</th>
                            <th style="text-align:center">Total Cost</th>
                            @if ($quotation->items->sum('gst_rate') > 0)
                                <th style="text-align:center">GST Rate</th>
                                <th style="text-align:center">GST Amount</th>
                                <th style="text-align:center">Total with GST</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @php $regularItemCount = 1; @endphp
                        @foreach ($quotation->items as $item)
                            <tr>
                                <td style="text-align:center">{{ $regularItemCount++ }}</td>
                                <td style="word-wrap: break-word; white-space: normal;">{{ $item->item_desc }}</td>
                                <td style="text-align:right">{{ number_format($item->cost_per_unit, 2) }}</td>
                                <td style="text-align:center">{{ $item->qty }}</td>
                                <td style="text-align:right">{{ number_format($item->cost_per_unit * $item->qty, 2) }}</td>
                                @if ($item->gst_rate > 0)
                                    <td style="text-align:center">{{ $item->gst_rate }}%</td>
                                    <td style="text-align:right">{{ number_format(($item->cost_per_unit * $item->qty * $item->gst_rate) / 100, 2) }}</td>
                                    <td style="text-align:right">{{ number_format($item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100, 2) }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Buyback Items Table -->
            @if (isset($quotation->buyback_items) && $quotation->buyback_items->count() > 0)
                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-light">
                        <thead>
                            <tr>
                                <th colspan="{{ $quotation->buyback_items->sum('gst_rate') > 0 ? 8 : 5 }}" class="text-center">Buyback Items</th>
                            </tr>
                            <tr>
                                <th style="text-align:center">Sr. No.</th>
                                <th>Item Description</th>
                                <th style="text-align:center">Cost Per Unit</th>
                                <th style="text-align:center">Quantity</th>
                                <th style="text-align:center">Total Cost</th>
                                @if ($quotation->buyback_items->sum('gst_rate') > 0)
                                    <th style="text-align:center">GST Rate</th>
                                    <th style="text-align:center">GST Amount</th>
                                    <th style="text-align:center">Total with GST</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @php $buybackItemCount = 1; @endphp
                            @foreach ($quotation->buyback_items as $buyback)
                                <tr>
                                    <td style="text-align:center">{{ $buybackItemCount++ }}</td>
                                    <td style="word-wrap: break-word; white-space: normal;">{{ $buyback->item_desc }}</td>
                                    <td style="text-align:right">{{ number_format($buyback->cost_per_unit, 2) }}</td>
                                    <td style="text-align:center">{{ $buyback->qty }}</td>
                                    <td style="text-align:right">{{ number_format($buyback->cost_per_unit * $buyback->qty, 2) }}</td>
                                    @if ($buyback->gst_rate > 0)
                                        <td style="text-align:center">{{ $buyback->gst_rate }}%</td>
                                        <td style="text-align:right">{{ number_format(($buyback->cost_per_unit * $buyback->qty * $buyback->gst_rate) / 100, 2) }}</td>
                                        <td style="text-align:right">{{ number_format($buyback->cost_per_unit * $buyback->qty + ($buyback->cost_per_unit * $buyback->qty * $buyback->gst_rate) / 100, 2) }}</td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <!-- Summary -->
            <div class="text-right mt-4">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th colspan="2" class="text-center">Summary</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-right"><strong>Quotation Items Total :</strong></td>
                            <td style="text-align: right;">{{ number_format($quotation->items->sum(function ($item) { return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100; }), 2) }}</td>
                        </tr>
                        @if ($quotation->buyback_items->count() > 0)
                            <tr>
                                <td class="text-right"><strong>Buyback Items Total :</strong></td>
                                <td style="text-align: right;">{{ number_format($quotation->buyback_items->sum(function ($item) { return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100; }), 2) }}</td>
                            </tr>
                            <tr class="font-weight-bold">
                                <td class="text-right"><strong>Payable Net Amount :</strong></td>
                                <td style="text-align: right;">{{ number_format(
                                    $quotation->items->sum(function ($item) {
                                        return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100;
                                    }) -
                                    $quotation->buyback_items->sum(function ($item) {
                                        return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100;
                                    }),
                                    2
                                ) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <!-- Notes and Terms -->
            <div class="mt-4">
                @if (isset($quotation->note))
                    <div id="note-text">
                        <span><strong>Note:</strong></span><br>
                        {!! $quotation->note !!}
                    </div>
                @endif
                <span><strong>Terms & Conditions</strong></span><br>
                <ul class="list-unstyled">
                    @foreach ($quotation->tc as $item)
                        <li>{{ isset($item->tc_name) ? $item->tc_name . ' : ' : '' }}{{ $item->tc_desc }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">
                <p>
                    We hope the above information will suffice your requirement.<br>
                    Awaiting for your Valued Order.<br><br>
                    Thanks and Regards.<br>
                    <b>{{ htmlspecialchars($quotation->user->first_name ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->user->last_name ?? '', ENT_QUOTES, 'UTF-8') }} ({{ htmlspecialchars($quotation->user->mobile ?? '', ENT_QUOTES, 'UTF-8') }}).</b><br><br>
                    <strong>{{ htmlspecialchars($quotation->template->company_name ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->template->subtitle ?? '', ENT_QUOTES, 'UTF-8') }}
                        </strong><br>
                    {{ htmlspecialchars($quotation->user->employee->city->name ?? 'Pune', ENT_QUOTES, 'UTF-8') }}.
                </p>
            </div>
        </main>
        <footer>
            <h4 style="text-transform: capitalize">{{ htmlspecialchars(Str::lower($quotation->template->company_name ?? ''), ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->template->subtitle ?? '', ENT_QUOTES, 'UTF-8') }}</h4>
            <p class="company-address">Corporate Office: {{ htmlspecialchars($quotation->template->full_address ?? '', ENT_QUOTES, 'UTF-8') }}</p>
        </footer>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Quotation</title>
    <style>
        /* body {
            margin: 0;
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
        } */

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
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
            font-size: 14px;
            font-family: SourceSansPro;
        }

        p {
            font-size: 16px;
        }

        header {
            padding: 0px 0;
            margin-bottom: 0px;
            height: 120px;
            border-bottom: 2px solid #000;
        }

        #logo {
            float: left;
            margin-bottom: 8pxpx;
        }

        #logo img {
            height: 90px {
     xt-align: right;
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

        .company-address {
            text-align: center;
            font-size: 14px;
            margin-top: 2px;
        }

        #details {
            margin-bottom: 50px;
        }

        #row .date {
            float: left;
        }

        #row .ref-no {
            float: right;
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
            margin: 0 0 10px 0;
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

        table th {
            padding: 8px;
            text-align: center;
        }

        table td {
            text-align: center;
            padding: 5px;
        }

        table .total {
            text-align: right;
            padding: 5px;
        }

        table td h3 {
            font-size: 1em;
            margin: 0 0 0.2em 0;
        }

        table .no {
            font-size: 1em;
            text-align: center;
        }

        table .desc {
            text-align: left;
        }

        table .unit {
            text-align: right;
        }

        table .qty {
        }

        table td.unit,
        table td.qty,
        table td.total {
            font-size: 1em;
        }

        table tfoot tr:last-child td {
            font-size: 1.2em;
        }

        .title {
            padding-right: 60px;
            font-size: 16px;
            display: inline-block;
            width: 100px;
        }

        #thanks {
            font-size: 2em;
            margin-bottom: 50px;
        }

        #notices {
        }

        #notices .notice {
            font-size: 1.0em;
            margin-top: 5px;
        }

        footer {
            color: darkslategray;
            width: 100%;
            height: 15px;
            position: absolute;
            bottom: 0;
            border-top: 1px solid #AAAAAA;
            padding: 8px 0;
            text-align: center;
        }

        h3, h4 {
            margin: 0.3rem, 0.3rem, 0.3rem, 0px;
        }

        .devider {
            padding-right: 10px;
            font-size: 16px;
        }

        .value {
            font-size: 16px;
        }

        .subject {
            font-size: 16px;
            width: 80%;
            display: inline-block;
            margin-top: 2px;
        }

        #watermark {
            position: fixed;
            top: 40%;
            width: 100%;
            text-align: center;
            opacity: .2;
            z-index: -1000;
        }

        .notice ul li {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div id="watermark">
        <img src="{{ public_path('/images/pv.jpg') }}" width="300px" alt="">
      </div>
<div class="page-body">
    <header class="clearfix">
      <div id="logo">
        <img src="{{ public_path($quotation->template->logo) }}" style="height: 90px; width:90px;margin-left: 15px;margin-top: 0px">
      </div>
      <div class="company">
          <span class="brand-title">{{ $quotation->template->company_name }}</span><br>
          <span class="brand-subtitle">{{ $quotation->template->subtitle }}</span>
      </div>

    </header>
        <p class="company-address text-center"> {{-- {{ $quotation->template->full_address }} --}}</p>
        <main>
            <div class="clearfix">
                <span><strong>Date:</strong> {{ \Carbon\Carbon::create($quotation->date)->format('l, d-M-Y') }}</span>
                <span style="float: right;"><strong>Ref No.:</strong> {{ $quotation->quotation_no }}</span>
            </div>
            <div class="clearfix mt-4">
                <p>To,</p>
                <span><strong>{{ htmlspecialchars($quotation->account['name'] ?? '', ENT_QUOTES, 'UTF-8') }}</strong></span><br>
                <span>{{ htmlspecialchars($quotation->contact['salutation'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['first_name'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['last_name'] ?? '', ENT_QUOTES, 'UTF-8') }}</span><br>
                <span>{{ htmlspecialchars($quotation->account['bill_addr'] ?? '', ENT_QUOTES, 'UTF-8') }}</span><br>
                <span>{{ htmlspecialchars($quotation->account['bill_city'] ?? '', ENT_QUOTES, 'UTF-8') }}</span>
            </div>
            <div class="clearfix mt-4">
                <span><strong>Kind Attn.:</strong> {{ htmlspecialchars($quotation->contact['salutation'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['first_name'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['last_name'] ?? '', ENT_QUOTES, 'UTF-8') }}</span><br>
                <span><strong>Subject:</strong> {{ htmlspecialchars($quotation->subject ?? '', ENT_QUOTES, 'UTF-8') }}</span>
            </div>
            <div class="clearfix mt-3">
                <p>
                    Dear Sir/Ma'am,<br>
                    Kind Regards<br>
                    With reference to the above and subsequent discussions had with you, we thank you for your valuable enquiry and
                    are pleased to submit our competitive offer as given.
                </p>
            </div>
            <!-- Regular Items Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-light">
                    <thead>
                        <tr>
                            <th colspan="{{ $quotation->items->sum('gst_rate') > 0 ? 8 : 5 }}" class="text-center">Quotation Items</th>
                        </tr>
                        <tr>
                            <th style="text-align:center">Sr. No.</th>
                            <th>Item Description</th>
                            <th style="text-align:center">Cost Per Unit</th>
                            <th style="text-align:center">Quantity</th>
                            <th style="text-align:center">Total Cost</th>
                            @if ($quotation->items->sum('gst_rate') > 0)
                                <th style="text-align:center">GST Rate</th>
                                <th style="text-align:center">GST Amount</th>
                                <th style="text-align:center">Total with GST</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @php $regularItemCount = 1; @endphp
                        @foreach ($quotation->items as $item)
                            <tr>
                                <td style="text-align:center">{{ $regularItemCount++ }}</td>
                                <td style="word-wrap: break-word; white-space: normal;">{{ $item->item_desc }}</td>
                                <td style="text-align:right">{{ number_format($item->cost_per_unit, 2) }}</td>
                                <td style="text-align:center">{{ $item->qty }}</td>
                                <td style="text-align:right">{{ number_format($item->cost_per_unit * $item->qty, 2) }}</td>
                                @if ($item->gst_rate > 0)
                                    <td style="text-align:center">{{ $item->gst_rate }}%</td>
                                    <td style="text-align:right">{{ number_format(($item->cost_per_unit * $item->qty * $item->gst_rate) / 100, 2) }}</td>
                                    <td style="text-align:right">{{ number_format($item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100, 2) }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Buyback Items Table -->
            @if (isset($quotation->buyback_items) && $quotation->buyback_items->count() > 0)
                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-light">
                        <thead>
                            <tr>
                                <th colspan="{{ $quotation->buyback_items->sum('gst_rate') > 0 ? 8 : 5 }}" class="text-center">Buyback Items</th>
                            </tr>
                            <tr>
                                <th style="text-align:center">Sr. No.</th>
                                <th>Item Description</th>
                                <th style="text-align:center">Cost Per Unit</th>
                                <th style="text-align:center">Quantity</th>
                                <th style="text-align:center">Total Cost</th>
                                @if ($quotation->buyback_items->sum('gst_rate') > 0)
                                    <th style="text-align:center">GST Rate</th>
                                    <th style="text-align:center">GST Amount</th>
                                    <th style="text-align:center">Total with GST</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @php $buybackItemCount = 1; @endphp
                            @foreach ($quotation->buyback_items as $buyback)
                                <tr>
                                    <td style="text-align:center">{{ $buybackItemCount++ }}</td>
                                    <td style="word-wrap: break-word; white-space: normal;">{{ $buyback->item_desc }}</td>
                                    <td style="text-align:right">{{ number_format($buyback->cost_per_unit, 2) }}</td>
                                    <td style="text-align:center">{{ $buyback->qty }}</td>
                                    <td style="text-align:right">{{ number_format($buyback->cost_per_unit * $buyback->qty, 2) }}</td>
                                    @if ($buyback->gst_rate > 0)
                                        <td style="text-align:center">{{ $buyback->gst_rate }}%</td>
                                        <td style="text-align:right">{{ number_format(($buyback->cost_per_unit * $buyback->qty * $buyback->gst_rate) / 100, 2) }}</td>
                                        <td style="text-align:right">{{ number_format($buyback->cost_per_unit * $buyback->qty + ($buyback->cost_per_unit * $buyback->qty * $buyback->gst_rate) / 100, 2) }}</td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <!-- Summary -->
            <div class="text-right mt-4">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th colspan="2" class="text-center">Summary</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-right"><strong>Quotation Items Total :</strong></td>
                            <td style="text-align: right;">{{ number_format($quotation->items->sum(function ($item) { return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100; }), 2) }}</td>
                        </tr>
                        @if ($quotation->buyback_items->count() > 0)
                            <tr>
                                <td class="text-right"><strong>Buyback Items Total :</strong></td>
                                <td style="text-align: right;">{{ number_format($quotation->buyback_items->sum(function ($item) { return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100; }), 2) }}</td>
                            </tr>
                            <tr class="font-weight-bold">
                                <td class="text-right"><strong>Payable Net Amount :</strong></td>
                                <td style="text-align: right;">{{ number_format(
                                    $quotation->items->sum(function ($item) {
                                        return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100;
                                    }) -
                                    $quotation->buyback_items->sum(function ($item) {
                                        return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100;
                                    }),
                                    2
                                ) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <!-- Notes and Terms -->
            <div class="mt-4">
                @if (isset($quotation->note))
                    <div id="note-text">
                        <span><strong>Note:</strong></span><br>
                        {!! $quotation->note !!}
                    </div>
                @endif
                <span><strong>Terms & Conditions</strong></span><br>
                <ul class="list-unstyled">
                    @foreach ($quotation->tc as $item)
                        <li>{{ isset($item->tc_name) ? $item->tc_name . ' : ' : '' }}{{ $item->tc_desc }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">
                <p>
                    We hope the above information will suffice your requirement.<br>
                    Awaiting for your Valued Order.<br><br>
                    Thanks and Regards.<br>
                    <b>{{ htmlspecialchars($quotation->user->first_name ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->user->last_name ?? '', ENT_QUOTES, 'UTF-8') }} ({{ htmlspecialchars($quotation->user->mobile ?? '', ENT_QUOTES, 'UTF-8') }}).</b><br><br>
                    <strong>{{ htmlspecialchars($quotation->template->company_name ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->template->subtitle ?? '', ENT_QUOTES, 'UTF-8') }}
                        </strong><br>
                    {{ htmlspecialchars($quotation->user->employee->city->name ?? 'Pune', ENT_QUOTES, 'UTF-8') }}.
                </p>
            </div>
        </main>
        <footer>
            <h4 style="text-transform: capitalize">{{ htmlspecialchars(Str::lower($quotation->template->company_name ?? ''), ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->template->subtitle ?? '', ENT_QUOTES, 'UTF-8') }}</h4>
            <p class="company-address">Corporate Office: {{ htmlspecialchars($quotation->template->full_address ?? '', ENT_QUOTES, 'UTF-8') }}</p>
        </footer>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Quotation</title>
    <style>
        /* body {
            margin: 0;
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
        } */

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
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
            font-size: 14px;
            font-family: SourceSansPro;
        }

        p {
            font-size: 16px;
        }

        header {
            padding: 0px 0;
            margin-bottom: 0px;
            height: 120px;
            border-bottom: 2px solid #000;
        }

        #logo {
            float: left;
            margin-bottom: 8pxpx;
        }

        #logo img {
            height: 90px {
     xt-align: right;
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

        .company-address {
            text-align: center;
            font-size: 14px;
            margin-top: 2px;
        }

        #details {
            margin-bottom: 50px;
        }

        #row .date {
            float: left;
        }

        #row .ref-no {
            float: right;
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
            margin: 0 0 10px 0;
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

        table th {
            padding: 8px;
            text-align: center;
        }

        table td {
            text-align: center;
            padding: 5px;
        }

        table .total {
            text-align: right;
            padding: 5px;
        }

        table td h3 {
            font-size: 1em;
            margin: 0 0 0.2em 0;
        }

        table .no {
            font-size: 1em;
            text-align: center;
        }

        table .desc {
            text-align: left;
        }

        table .unit {
            text-align: right;
        }

        table .qty {
        }

        table td.unit,
        table td.qty,
        table td.total {
            font-size: 1em;
        }

        table tfoot tr:last-child td {
            font-size: 1.2em;
        }

        .title {
            padding-right: 60px;
            font-size: 16px;
            display: inline-block;
            width: 100px;
        }

        #thanks {
            font-size: 2em;
            margin-bottom: 50px;
        }

        #notices {
        }

        #notices .notice {
            font-size: 1.0em;
            margin-top: 5px;
        }

        footer {
            color: darkslategray;
            width: 100%;
            height: 15px;
            position: absolute;
            bottom: 0;
            border-top: 1px solid #AAAAAA;
            padding: 8px 0;
            text-align: center;
        }

        h3, h4 {
            margin: 0.3rem, 0.3rem, 0.3rem, 0px;
        }

        .devider {
            padding-right: 10px;
            font-size: 16px;
        }

        .value {
            font-size: 16px;
        }

        .subject {
            font-size: 16px;
            width: 80%;
            display: inline-block;
            margin-top: 2px;
        }

        #watermark {
            position: fixed;
            top: 40%;
            width: 100%;
            text-align: center;
            opacity: .2;
            z-index: -1000;
        }

        .notice ul li {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div id="watermark">
        <img src="{{ public_path('/images/pv.jpg') }}" width="300px" alt="">
      </div>
<div class="page-body">
    <header class="clearfix">
      <div id="logo">
        <img src="{{ public_path($quotation->template->logo) }}" style="height: 90px; width:90px;margin-left: 15px;margin-top: 0px">
      </div>
      <div class="company">
          <span class="brand-title">{{ $quotation->template->company_name }}</span><br>
          <span class="brand-subtitle">{{ $quotation->template->subtitle }}</span>
      </div>

    </header>
        <p class="company-address text-center"> {{-- {{ $quotation->template->full_address }} --}}</p>
        <main>
            <div class="clearfix">
                <span><strong>Date:</strong> {{ \Carbon\Carbon::create($quotation->date)->format('l, d-M-Y') }}</span>
                <span style="float: right;"><strong>Ref No.:</strong> {{ $quotation->quotation_no }}</span>
            </div>
            <div class="clearfix mt-4">
                <p>To,</p>
                <span><strong>{{ htmlspecialchars($quotation->account['name'] ?? '', ENT_QUOTES, 'UTF-8') }}</strong></span><br>
                <span>{{ htmlspecialchars($quotation->contact['salutation'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['first_name'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['last_name'] ?? '', ENT_QUOTES, 'UTF-8') }}</span><br>
                <span>{{ htmlspecialchars($quotation->account['bill_addr'] ?? '', ENT_QUOTES, 'UTF-8') }}</span><br>
                <span>{{ htmlspecialchars($quotation->account['bill_city'] ?? '', ENT_QUOTES, 'UTF-8') }}</span>
            </div>
            <div class="clearfix mt-4">
                <span><strong>Kind Attn.:</strong> {{ htmlspecialchars($quotation->contact['salutation'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['first_name'] ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->contact['last_name'] ?? '', ENT_QUOTES, 'UTF-8') }}</span><br>
                <span><strong>Subject:</strong> {{ htmlspecialchars($quotation->subject ?? '', ENT_QUOTES, 'UTF-8') }}</span>
            </div>
            <div class="clearfix mt-3">
                <p>
                    Dear Sir/Ma'am,<br>
                    Kind Regards<br>
                    With reference to the above and subsequent discussions had with you, we thank you for your valuable enquiry and
                    are pleased to submit our competitive offer as given.
                </p>
            </div>
            <!-- Regular Items Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-light">
                    <thead>
                        <tr>
                            <th colspan="{{ $quotation->items->sum('gst_rate') > 0 ? 8 : 5 }}" class="text-center">Quotation Items</th>
                        </tr>
                        <tr>
                            <th style="text-align:center">Sr. No.</th>
                            <th>Item Description</th>
                            <th style="text-align:center">Cost Per Unit</th>
                            <th style="text-align:center">Quantity</th>
                            <th style="text-align:center">Total Cost</th>
                            @if ($quotation->items->sum('gst_rate') > 0)
                                <th style="text-align:center">GST Rate</th>
                                <th style="text-align:center">GST Amount</th>
                                <th style="text-align:center">Total with GST</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @php $regularItemCount = 1; @endphp
                        @foreach ($quotation->items as $item)
                            <tr>
                                <td style="text-align:center">{{ $regularItemCount++ }}</td>
                                <td style="word-wrap: break-word; white-space: normal;">{{ $item->item_desc }}</td>
                                <td style="text-align:right">{{ number_format($item->cost_per_unit, 2) }}</td>
                                <td style="text-align:center">{{ $item->qty }}</td>
                                <td style="text-align:right">{{ number_format($item->cost_per_unit * $item->qty, 2) }}</td>
                                @if ($item->gst_rate > 0)
                                    <td style="text-align:center">{{ $item->gst_rate }}%</td>
                                    <td style="text-align:right">{{ number_format(($item->cost_per_unit * $item->qty * $item->gst_rate) / 100, 2) }}</td>
                                    <td style="text-align:right">{{ number_format($item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100, 2) }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Buyback Items Table -->
            @if (isset($quotation->buyback_items) && $quotation->buyback_items->count() > 0)
                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-light">
                        <thead>
                            <tr>
                                <th colspan="{{ $quotation->buyback_items->sum('gst_rate') > 0 ? 8 : 5 }}" class="text-center">Buyback Items</th>
                            </tr>
                            <tr>
                                <th style="text-align:center">Sr. No.</th>
                                <th>Item Description</th>
                                <th style="text-align:center">Cost Per Unit</th>
                                <th style="text-align:center">Quantity</th>
                                <th style="text-align:center">Total Cost</th>
                                @if ($quotation->buyback_items->sum('gst_rate') > 0)
                                    <th style="text-align:center">GST Rate</th>
                                    <th style="text-align:center">GST Amount</th>
                                    <th style="text-align:center">Total with GST</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @php $buybackItemCount = 1; @endphp
                            @foreach ($quotation->buyback_items as $buyback)
                                <tr>
                                    <td style="text-align:center">{{ $buybackItemCount++ }}</td>
                                    <td style="word-wrap: break-word; white-space: normal;">{{ $buyback->item_desc }}</td>
                                    <td style="text-align:right">{{ number_format($buyback->cost_per_unit, 2) }}</td>
                                    <td style="text-align:center">{{ $buyback->qty }}</td>
                                    <td style="text-align:right">{{ number_format($buyback->cost_per_unit * $buyback->qty, 2) }}</td>
                                    @if ($buyback->gst_rate > 0)
                                        <td style="text-align:center">{{ $buyback->gst_rate }}%</td>
                                        <td style="text-align:right">{{ number_format(($buyback->cost_per_unit * $buyback->qty * $buyback->gst_rate) / 100, 2) }}</td>
                                        <td style="text-align:right">{{ number_format($buyback->cost_per_unit * $buyback->qty + ($buyback->cost_per_unit * $buyback->qty * $buyback->gst_rate) / 100, 2) }}</td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <!-- Summary -->
            <div class="text-right mt-4">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th colspan="2" class="text-center">Summary</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-right"><strong>Quotation Items Total :</strong></td>
                            <td style="text-align: right;">{{ number_format($quotation->items->sum(function ($item) { return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100; }), 2) }}</td>
                        </tr>
                        @if ($quotation->buyback_items->count() > 0)
                            <tr>
                                <td class="text-right"><strong>Buyback Items Total :</strong></td>
                                <td style="text-align: right;">{{ number_format($quotation->buyback_items->sum(function ($item) { return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100; }), 2) }}</td>
                            </tr>
                            <tr class="font-weight-bold">
                                <td class="text-right"><strong>Payable Net Amount :</strong></td>
                                <td style="text-align: right;">{{ number_format(
                                    $quotation->items->sum(function ($item) {
                                        return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100;
                                    }) -
                                    $quotation->buyback_items->sum(function ($item) {
                                        return $item->cost_per_unit * $item->qty + ($item->cost_per_unit * $item->qty * $item->gst_rate) / 100;
                                    }),
                                    2
                                ) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <!-- Notes and Terms -->
            <div class="mt-4">
                @if (isset($quotation->note))
                    <div id="note-text">
                        <span><strong>Note:</strong></span><br>
                        {!! $quotation->note !!}
                    </div>
                @endif
                <span><strong>Terms & Conditions</strong></span><br>
                <ul class="list-unstyled">
                    @foreach ($quotation->tc as $item)
                        <li>{{ isset($item->tc_name) ? $item->tc_name . ' : ' : '' }}{{ $item->tc_desc }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">
                <p>
                    We hope the above information will suffice your requirement.<br>
                    Awaiting for your Valued Order.<br><br>
                    Thanks and Regards.<br>
                    <b>{{ htmlspecialchars($quotation->user->first_name ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->user->last_name ?? '', ENT_QUOTES, 'UTF-8') }} ({{ htmlspecialchars($quotation->user->mobile ?? '', ENT_QUOTES, 'UTF-8') }}).</b><br><br>
                    <strong>{{ htmlspecialchars($quotation->template->company_name ?? '', ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->template->subtitle ?? '', ENT_QUOTES, 'UTF-8') }}
                        </strong><br>
                    {{ htmlspecialchars($quotation->user->employee->city->name ?? 'Pune', ENT_QUOTES, 'UTF-8') }}.
                </p>
            </div>
        </main>
        <footer>
            <h4 style="text-transform: capitalize">{{ htmlspecialchars(Str::lower($quotation->template->company_name ?? ''), ENT_QUOTES, 'UTF-8') }} {{ htmlspecialchars($quotation->template->subtitle ?? '', ENT_QUOTES, 'UTF-8') }}</h4>
            <p class="company-address">Corporate Office: {{ htmlspecialchars($quotation->template->full_address ?? '', ENT_QUOTES, 'UTF-8') }}</p>
        </footer>
    </div>
</body>
</html>

