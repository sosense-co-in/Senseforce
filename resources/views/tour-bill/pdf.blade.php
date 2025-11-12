<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tour Bill</title>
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
            margin-bottom: 8px;
        }

        #logo img {
            height: 90px;
            width: 90px;
            margin-left: 15px;
            margin-top: 0px;
        }

        .company {
            float: right;
            margin-top: 35px;
        }

        .company .brand-title {
            font-size: 48px;
            text-transform: uppercase;
            color: rgb(118, 146, 60);
            font-weight: bold;
            margin-top: 5px;
            font-family: 'Times New Roman', Times, serif !important;
        }

        .company .brand-subtitle {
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
            background-color: #f0f0f0;
        }

        table td {
            text-align: center;
            padding: 5px;
        }

        table .total {
            text-align: right;
            padding: 5px;
        }

        .title {
            padding-right: 60px;
            font-size: 16px;
            display: inline-block;
            width: 100px;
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

        .info-section {
            margin: 20px 0;
        }

        .info-row {
            margin-bottom: 10px;
        }

        .signature-section {
            margin-top: 50px;
        }

        .signature-block {
            display: inline-block;
            width: 45%;
            margin-top: 50px;
        }

        .left-signature {
            float: left;
        }

        .right-signature {
            float: right;
            text-align: right;
        }

        .currency {
            text-align: right;
        }

        .company-address {
            text-align: center;
            font-size: 14px;
            margin-top: 2px;
        }

        .row {
            width: 100%;
            display: block;
            clear: both;
        }

        .col {
            display: inline-block;
            vertical-align: top;
        }

        .approval-section {
            margin-top: 100px;
            padding-top: 20px;
            border-top: 1px solid #000;
        }

        /* .summary-spacer {
            margin-bottom: 80px !important;
            display: block;
            height: 80px;
        }

        main {
            padding-bottom: 150px;
        } */

        .spacer-div {
            height:0px;
            clear: both;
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
                <img src="{{ public_path('images/logo22.png') }}" alt="Company Logo">
            </div>
            <div class="company">
                <span class="brand-title">Power Vision</span><br>
                <span class="brand-subtitle">Infoservices Pvt. Ltd.</span>
            </div>
        </header>

        <main>
            <div class="clearfix">
                <span><strong>Date:</strong> {{ \Carbon\Carbon::parse($tour->date)->format('l, d-M-Y') }}</span>
                <span style="float: right;"><strong>Ref No.:</strong> TOUR-{{ strtoupper(substr(md5(time()), 0, 6)) }}</span>
            </div>
            <div class="info-section">
                <div class="info-row">
                    <strong>Tour Location:</strong> {{ $tour->location }}
                </div>
                <div class="info-row">
                    <strong>From Date:</strong> {{ \Carbon\Carbon::parse($tour->from_date)->format('l, d-M-Y') }}
                </div>
                <div class="info-row">
                    <strong>To Date:</strong> {{ \Carbon\Carbon::parse($tour->to_date)->format('l, d-M-Y') }}
                </div>
                <div class="info-row">
                    <strong>Purpose:</strong> {{ $tour->purpose }}
                    @if($tour->other_purpose)
                        ({{ $tour->other_purpose }})
                    @endif
                </div>
            </div>

            <div class="section-title">
                <h3>Expense Details</h3>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Ticket</th>
                        <th>Conveyance</th>
                        <th>Food</th>
                        <th>Misc</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tour->entries as $index => $entry)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($entry['date'])->format('d-M-Y') }}</td>
                            <td>{{ $entry['description'] }}</td>
                            <td>{{ number_format($entry['ticket'] ?? 0, 2) }}</td>
                            <td>{{ number_format($entry['conveyance'] ?? 0, 2) }}</td>
                            <td>{{ number_format($entry['food'] ?? 0, 2) }}</td>
                            <td>{{ number_format($entry['misc'] ?? 0, 2) }}</td>
                            <td>{{ number_format($entry['total'] ?? 0, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="section-title">
                <h3>Amount Summary</h3>
            </div>

            <table class="table table-borderless" style="margin-bottom: 80px !important;">
                <tr>
                    <td class="text-right"><strong>Total Expenses:</strong></td>
                    <td>{{ number_format($tour->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td class="text-right"><strong>Advance Taken:</strong></td>
                    <td>{{ number_format($tour->advance, 2) }}</td>
                </tr>
                <tr>
                    <td class="text-right"><strong>Balance:</strong></td>
                    <td>
                        @if ($tour->balance > 0)
                            To Return: {{ number_format($tour->balance, 2) }}
                        @elseif($tour->balance < 0)
                            To Receive: {{ number_format(abs($tour->balance), 2) }}
                        @else
                            Settled
                        @endif
                    </td>
                </tr>
            </table>

            <div class="spacer-div"></div>

            <div class="approval-section clearfix">
                <div class="row">
                    <div class="col" style="width: 50%; float: right;">
                        <div class="info-row">
                            <strong>Employee Name</strong>
                        </div>
                        <div class="info-row">
                             {{ $employee->first_name }} {{ $employee->last_name }}
                        </div>
                        {{-- <div class="info-row">
                            <strong>Company:</strong>  Powervision infoservices Pvt. Ltd.
                        </div> --}}
                    </div>
                    <div class="col" style="float: left;">
                        <div class="info-row">
                            <strong>Verification Status:</strong>
                            @if($tour->verification_status === 'settled')
                                <span style="color: #28a745; font-weight: bold;">Verified</span>
                            @elseif($tour->verification_status === 'in_process')
                                <span style="color: #17a2b8; font-weight: bold;">In Process</span>
                            @elseif($tour->verification_status === 'not_valid')
                                <span style="color: #dc3545; font-weight: bold;">Not Valid</span>
                            @else
                                <span style="color: #ffc107; font-weight: bold;">Pending</span>
                            @endif
                        </div>
                        @if($tour->verification_status && isset($tour->verified_at))
                            <div class="info-row">
                                <strong>Verified By:</strong>
                                {{ $tour->verifier_name ?? 'HR Department' }}
                            </div>
                            <div class="info-row">
                                <strong>Verified On:</strong>
                                {{ \Carbon\Carbon::parse($tour->verified_at)->format('d-M-Y H:i') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>

        <footer style="position: fixed; bottom: 0; left: 0; width: 100%; background-color: #f0fff0; padding: 15px 0;">
            <h4 style="text-transform: capitalize; text-align: center; margin: 0;">power vision infoservices pvt. ltd.</h4>
            <p class="company-address" style="text-align: center; margin: 10px 0 0 0;">
                Corporate Office: 2,Whispering Woods, New D.P.Road,Baner Road, Pune – 411045.<br>
                Sales Office : Plot No 10, Satyamev Society, Near Bank of Maharashtra, Bavdhan Pune – 411021 |
                Tel: 020-22952386/87
            </p>
        </footer>
    </div>
</body>
</html>
