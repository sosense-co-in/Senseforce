@extends('layouts.master')

@section('title', 'Quotation')
@section('style')
    <style>
        #msg {
            width: 40;
            height: 30vh;
        }

        #note-text {
            margin-bottom: 1rem;
        }

        #note-text p {
            margin-bottom: 0 !important;
        }
    </style>
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-lg-6">
                <div class="page-header-title">
                    <div class="d-inline">
                        <h4 class="test">{{ isset($is_revised) ? 'Revised Quotation' : 'Quotation' }} </h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('quotations.index') }}">Quotations </a> </li>
                        <li class="breadcrumb-item"><a href="#">{{ $quotation->quotation_no }}</a> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>


    <div class="page-body">
        <div class="container-fluid">
            <div class="card mb-2">
                <div class="card-header border-bottom bg-teal">

                    <div class="btn-group float-right" role="group" aria-label="Button group">

                        @if (!isset($is_revised))
                            <a href="{{ route('quotations.revision', $quotation->id) }}"
                                class="btn btn-sm btn-outline-secondary btn-secondary">Create Revision</a>
                        @endif
                        <a target="_blank"
                            href="{{ isset($is_revised) ? route('download.revised', $quotation->id) : route('quotations.download', $quotation->id) }}"
                            class="btn btn-sm btn-outline-secondary btn-secondary">Download</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary btn-secondary"
                            onclick="openMailForm(this)" id="{{ $quotation->id }}"
                            data-revised="{{ isset($is_revised) ? 1 : 0 }}">Email</a>
                        <a href="{{ isset($is_revised) ? route('edit.revised', $quotation->id) : route('quotations.edit', $quotation->id) }}"
                            class="btn btn-sm btn-outline-secondary btn-secondary"> Edit</a>
                        <a href="{{ isset($is_revised) ? url('/revisedQuotation/delete', $quotation->id) : url('/quotations/delete', $quotation->id) }}"
                            class="btn btn-sm btn-outline-secondary btn-secondary">Delete</a>
                    </div>
                    <h4>{{ $quotation->quotation_no }} </h4>
                </div>
                <div class="card-body pb-0">
                    <div class="row">
                        <div class="col-sm-3">
                            <h6>Account Name : </h6>
                            <p class="text-inverse font-weight-bold">
                                <a href="/account/{{ $quotation->account['id'] }}">{{ $quotation->account['name'] }}</a>
                            </p>

                        </div>
                        <div class="col-sm-3">
                            <h6>Opportunity Name : </h6>
                            <p class="text-inverse font-weight-bold">
                                <a href="/opportunities/{{ $quotation->oppt['id'] }}">{{ $quotation->oppt['name'] }}</a>
                            </p>
                        </div>
                        <div class="col-sm-3">
                            <h6>Prepared For : </h6>
                            <p class="text-inverse font-weight-bold">
                                <a href="/contact/{{ $quotation->contact['id'] }}">{{ $quotation->contact['salutation'] }}
                                    {{ $quotation->contact['first_name'] }} {{ $quotation->contact['last_name'] }}</a>
                            </p>
                        </div>
                        <div class="col-sm-3">
                            <h6>Quotation Owner : </h6>
                            <p class="text-inverse font-weight-bold">
                                {{ $quotation->user['first_name'] }} {{ $quotation->user['last_name'] }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-2">
                <div class="card-body">
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                        <label
                            class="btn btn-primary btn-mat quotation-status {{ $quotation->status == 'In Review' ? 'active' : '' }}"
                            data-revised="{{ isset($is_revised) ? 1 : 0 }}" data-status="In Review">
                            <input type="radio" name="options" id="option1" autocomplete="off"> In Review
                        </label>
                        <label
                            class="btn btn-primary btn-mat quotation-status {{ $quotation->status == 'Approved' ? 'active' : '' }}"
                            data-revised="{{ isset($is_revised) ? 1 : 0 }}" data-status="Approved">
                            <input type="radio" name="options" id="option2" autocomplete="off"> Approved
                        </label>
                        <label
                            class="btn btn-primary btn-mat quotation-status {{ $quotation->status == 'Rejected' ? 'active' : '' }}"
                            data-revised="{{ isset($is_revised) ? 1 : 0 }}" data-status="Rejected">
                            <input type="radio" name="options" id="option3" autocomplete="off"> Rejected
                        </label>
                        <label
                            class="btn btn-primary btn-mat quotation-status {{ $quotation->status == 'Presented' ? 'active' : '' }}"
                            data-revised="{{ isset($is_revised) ? 1 : 0 }}" data-status="Presented">
                            <input type="radio" name="options" id="option3" autocomplete="off"> Presented
                        </label>
                        <label
                            class="btn btn-primary btn-mat quotation-status {{ $quotation->status == 'Accepted' ? 'active' : '' }}"
                            data-revised="{{ isset($is_revised) ? 1 : 0 }}" data-status="Accepted">
                            <input type="radio" name="options" id="option3" autocomplete="off"> Accepted
                        </label>
                        <label
                            class="btn btn-primary btn-mat quotation-status {{ $quotation->status == 'Denied' ? 'active' : '' }}"
                            data-revised="{{ isset($is_revised) ? 1 : 0 }}" data-status="Denied">
                            <input type="radio" name="options" id="option3" autocomplete="off"> Denied
                        </label>
                        <input type="hidden" name="quotation_id" id="quotation-id" value="{{ $quotation->id }}">
                    </div>
                </div>
            </div>
            @if (!isset($is_revised))
                <div class="card mb-2">
                    <div class="card-body row">
                        <div class="col-sm-6">
                            <ul class="nav nav-tabs md-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#home3"
                                        role="tab">Quotation</a>
                                    <div class="slide"></div>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#profile3" role="tab">Revision
                                        History</a>
                                    <div class="slide"></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
            <div class="card">
                <div class="card-body" id="div_print">
                    <div class="tab-content card-block">
                        <div class="tab-pane active" id="home3" role="tabpanel">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="{{ $quotation->template->logo }}"
                                        style="height: 90px; width:90px;margin-left: 15px;margin-top: 5px">

                                </div>
                                <div class="col-md-8 text-right" style="color:rgb(118,146,60); text-transform:uppercase">
                                    <h1><strong> {{ $quotation->template->company_name }} </strong></h1>
                                    <h3>{{ $quotation->template->subtitle }}</h3>
                                </div>
                                <div class="col-sm-12 text-center " style="border-top: 2px solid #000;">
                                    <p class="pt-2"> {{-- {{ $quotation->template->full_address }} --}}</p>
                                </div>

                                <div class="col-sm-12" style="margin-top: 5px">
                                    <span class=""> <strong> Date : {{ $quotation->date }} </strong></span>
                                    {{-- <span class=""> <strong> Validity Date : {{ $quotation->validity_date }} </strong></span> --}}

                                    <span class="float-right"><strong> Ref. No: {{ $quotation->quotation_no }}
                                        </strong></span>
                                </div>
                                <div class="col-sm-12 mt-4">
                                    <p>To,</p>
                                    <span><strong>{{ $quotation->account['name'] }}, </strong> </span> <br>
                                    <span>{{ $quotation->contact['salutation'] }} {{ $quotation->contact['first_name'] }}
                                        {{ $quotation->contact['last_name'] }}<br>
                                        {{ $quotation->contact['mobile'] }}</span><br>
                                    <span>{{ $quotation->account['bill_addr'] }} </span><br>
                                    <span>{{ $quotation->account['bill_city'] }} </span>
                                </div>
                                <div class="col-sm-12 mt-4 ">
                                    <span class=""> <strong> Kind Attn. : </strong>
                                        {{ $quotation->contact['salutation'] }} {{ $quotation->contact['first_name'] }}
                                        {{ $quotation->contact['last_name'] }} </span><br>
                                    <span class=""> <strong> Subject :</strong> {{ $quotation->subject }} </span>

                                </div>
                                <div class="col-sm-12 mt-3">
                                    <p style="font-size: 0.9rem">
                                        Dear Sir/Ma'am,<br>
                                        Kind Regards <br>
                                        With reference to the above and subsequent discussions had with you, we thank you
                                        for your valuable enquiry and
                                        are pleased to submit our competitive offer as given.
                                    </p>

                                </div>

                                <!-- Regular Items Table -->
                                <div class="col-sm-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-light">
                                            <thead class="">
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
                                                @php
                                                    $regularItemCount = 1;
                                                @endphp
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
                                </div>

                                <!-- Buyback Items Table (only shown if buyback items exist) -->
                                @if (isset($quotation->buyback_items) && $quotation->buyback_items->count() > 0)
                                    <div class="col-sm-12 mt-4">
                                        <div class="table-responsive">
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
                                                    @php
                                                        $buybackItemCount = 1;
                                                    @endphp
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
                                    </div>
                                @endif

                                <!-- Summary Table -->
                                <div class="col-sm-12 text-right mt-4">
                                    <table class="table table-borderless" style="width: auto; margin-left: auto;">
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
                                <div class="col-sm-12 mt-2">
                                    @if (isset($quotation->note))
                                        <div id="note-text">
                                            <span><strong>Note : </strong></span><br>
                                            {!! $quotation->note !!}
                                        </div>
                                    @endif

                                    <span><strong>Terms & Conditions</strong></span><br>
                                    <ul class="list-unstyled">
                                        @foreach ($quotation->tc as $item)
                                            <li> {{ isset($item->tc_name) ? $item->tc_name . ' : ' : '' }}
                                                {{ $item->tc_desc }}</li>
                                        @endforeach

                                    </ul>

                                </div>
                                <div class="col-sm-12 mt-4">
                                    <p style="font-size: 0.9rem">
                                        We hope the above information will suffice your requirement. <br>
                                        Awaiting for your Valued Order. <br><br>
                                        Thanks and Regards. <br>
                                        <b> {{ $quotation->user->first_name }} {{ $quotation->user->last_name }}
                                            {{ $quotation->template->subtitle }}</b> <br><br>

                                        <strong>{{ $quotation->template->company_name }}

                                            ({{ $quotation->user->mobile }}).</strong>
                                        <br>{{ $quotation->user->employee->city->name ?? 'Pune' }}.

                                    </p>


                                </div>
                            </div>
                        </div>
                        @if (!isset($is_revised))
                            <div class="tab-pane" id="profile3" role="tabpanel">
                                @if (count($quotation->revision) != 0)
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                @foreach ($quotation->revision as $quote)
                                                    <div class="col-md-6">
                                                        <div class="card b-l-success business-info services m-b-20">
                                                            <div class="card-header">
                                                                <div class="service-header">
                                                                    <a href="/show-revised-quotation/{{ $quote->id }}">
                                                                        <h5 class="card-header-text text-purple">
                                                                            {{ $quote->quotation_no }}</h5>
                                                                    </a>
                                                                </div>
                                                                <span
                                                                    class="dropdown-toggle addon-btn text-muted f-right service-btn"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="true" role="tooltip">
                                                                </span>
                                                                <div
                                                                    class="dropdown-menu dropdown-menu-right b-none services-list">
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('edit.revised', $quote->id) }}"><i
                                                                            class="icofont icofont-edit"></i> Edit</a>
                                                                    <a class="dropdown-item"
                                                                        href="/revisedQuotation/delete/{{ $quote->id }}"><i
                                                                            class="icofont icofont-ui-delete"></i>
                                                                        Delete</a>
                                                                    <a class="dropdown-item" href="#!"
                                                                        data-revised="1" class=" mx-2"
                                                                        id="{{ $quote->id }}"
                                                                        onclick="openMailForm(this)"><i
                                                                            class="icofont icofont-email"></i> Email</a>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('revision.show', $quote->id) }}"><i
                                                                            class="icofont icofont-eye-alt"></i> View</a>
                                                                </div>
                                                            </div>
                                                            <div class="card-block">
                                                                <h6 class="text-truncate">Subject : {{ $quote->subject }}
                                                                </h6>
                                                                <h6>Status : {{ $quote->status }}</h6>
                                                                <h6>Amount : {{ $quote->items->sum('total_cost') }}</h6>
                                                                <h6>Validity : {{ $quote->date }}</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <p>No revision found</p>
                                @endif
                            </div>
                        @else
                            <a href="{{ route('quotations.show', $quotation->quotation_id) }}"
                                class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Send Quotation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="myForm" onsubmit="return validateForm()">
                        <div class="form-group">
                            <input type="text" class="form-control" id="to_email" placeholder="To">
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <select name="cc" id="cc" multiple>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <select name="bcc" id="bcc" multiple>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-12">
                                    <input id="quotation_no" class="form-control" type="text" name="">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Subject" id="subject"
                                name="subject">
                            <span class="text-danger" id="subject-err"></span>
                        </div>
                        <div class="form-group">
                            {{-- <input type="text" class="form-control" placeholder="" id="msg" > --}}
                            <input type="hidden" id="main_quotation" name="quotation_id" value="">
                            <input type="hidden" id="revised_quotation_id" name="quotation_id" value="">
                            <input type="hidden" id="is_revised" name="is_revised" value="">
                            <textarea name="name" class="form-control" id="msg"></textarea>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <button type="button" class="btn btn-sm btn-secondary"
                                        data-dismiss="modal">Close</button>
                                    <button type="button" class="btn  btn-warning btn-sm" id="submit"
                                        name="send">
                                        <i class="fa fa-spinner fa-pulse fa-fw d-none"></i>
                                        <span class="sr-only">Loading...</span>
                                        <span class="submit-text">Send</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        function print(para) {
            var backup = document.body.innerHTML;
            var div_contain = document.getElementById(para).innerHTML;
            document.body.innerHTML = div_contain;
            window.print();
            document.body.innerHTML = backup;
        }
    </script>
    <script src="//cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('msg', {
            uiColor: '#CCEAEE'
        });
    </script>
@endsection
