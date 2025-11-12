@extends('layouts.master')
@section('title', 'Quotation')
@section('style')

    <style>
        label {
            font-weight: 600;
        }

        .ck.ck-editor {
            background: #4f9c6d; /* Light gray background */
            border: 1px solid #4d59f7;
            border-radius: 4px;
        }
        .ck.ck-content {
            background: #f56f6f; /* White content area */
            min-height: 200px;
            padding: 15px;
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
                        <h4 class="test">Quotation</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="">Quotation </a> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->
    <div class="page-body">
        <div class="container-fluid">
            @include('flash::message')
            {{-- @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <ul>
                            <li>
                                {{ $error }}
                            </li>
                        </ul>
                    @endforeach
            @endif --}}
            <div class="row">
                <div class="col-md-12 mx-auto">
                    <form action="{{ route('quotations.store') }}" method="post">
                        @csrf
                        <div class="card mb-2">
                            <div class="card-body text-dark">
                                <h6><b>Quotation Details</b></h6><br>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="template">Choose Template</label>
                                            <select name="template" id="template" class="form-control">
                                                @foreach ($templates as $temp)
                                                    <option value="{{ $temp->id }}">{{ $temp->title }}</option>
                                                @endforeach

                                            </select>
                                            @if ($errors->has('template'))
                                                <p class="help-block">{{ $errors->first('template') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="role">Subject <span class="text-danger">*</span></label>
                                            <input type="text" placeholder="Subject" name="subject" class="form-control"
                                                id="role" value="{{ old('subject') }}">
                                            @if ($errors->has('subject'))
                                                <p class="text-danger">{{ $errors->first('subject') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="role">Quotation No.</label>
                                            <input type="text" placeholder="Quotation No." name="quotation_no"
                                                class="form-control" id="role" value="{{ $ref_no ?? '0000' }}"
                                                readonly>
                                            @if ($errors->has('quotation_no'))
                                                <p class="help-block">{{ $errors->first('quotation_no') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="quotations_date">Date <span class="text-danger">*</span></label>
                                            <input type="text" placeholder="Quotation Date" name="quotation_date"
                                                class="form-control datepicker" id="quotations_date"
                                                value="{{ old('quotation_date') }}">
                                            @if ($errors->has('quotation_date'))
                                                <p class="text-danger">{{ $errors->first('quotation_date') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="validity_date">Validity In Days<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" placeholder="Validity" name="validity"
                                                class="form-control" id="validity" value="{{ old('validity') }}">
                                            @if ($errors->has('validity'))
                                                <p class="text-danger">{{ $errors->first('validity') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="status">Status<span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="" {{ old('status') == '' ? 'selected' : '' }}>--none--
                                                </option>
                                                <option value="Draft" {{ old('status') == 'Draft' ? 'selected' : '' }}>
                                                    Draft</option>
                                                <option value="In Review"
                                                    {{ old('status') == 'In Review' ? 'selected' : 'selected' }}>In Review
                                                </option>
                                                <option value="Approved"
                                                    {{ old('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="Rejected"
                                                    {{ old('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                                <option value="Presented"
                                                    {{ old('status') == 'Presented' ? 'selected' : '' }}>Presented</option>
                                                <option value="Accepted"
                                                    {{ old('status') == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                                                <option value="Denied" {{ old('status') == 'Denied' ? 'selected' : '' }}>
                                                    Denied</option>
                                            </select>
                                            @if ($errors->has('status'))
                                                <p class="text-danger">{{ $errors->first('status') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body text-dark">
                                <h6><b>Customer Details</b></h6><br>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label for="account_id">Account</label>
                                        <span class="text-danger">*</span>
                                        <div class="form-group">
                                            <select name="account_id" id="search-account" class="form-control">
                                            </select>
                                            <div class="wrapper" id="wrp" style="display: none;">
                                                <a href="javascript:void(0);" id="account" class="font-weight-300"
                                                    onclick="openAccountForm();">+ Add New Account</a>
                                            </div>
                                            @if ($errors->has('account_id'))
                                                <p class="text-danger">{{ $errors->first('account_id') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="oppt_id">Opportunity</label>
                                        <span class="text-danger">*</span>
                                        <div class="form-group">
                                            <select name="oppt_id" id="search-oppts" class="form-control">
                                            </select>
                                            <div class="wrapper" id="oppt-add" style="display: none;">
                                                <a href="javascript:void(0);" id="oppt-form" class="font-weight-300"
                                                    onclick="openOpptForm();">+ Add New</a>
                                            </div>
                                            @if ($errors->has('oppt_id'))
                                                <p class="text-danger">{{ $errors->first('oppt_id') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="contact_id">Contact</label>
                                        <span class="text-danger">*</span>
                                        <div class="form-group">
                                            <select name="contact_id" id="search-contacts" class="form-control">
                                            </select>
                                            <div class="wrapper" id="contact-add" style="display: none;">
                                                <a href="javascript:void(0);" id="contact-form" class="font-weight-300"
                                                    onclick="openContactForm();">+ Add New</a>
                                            </div>
                                            @if ($errors->has('contact_id'))
                                                <p class="text-danger">{{ $errors->first('contact_id') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body">
                                <h6><b>Billing Details</b></h6><br>
                                <div id="billing-item" class="demo-wrap">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="company_name">Item Description</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="from_date">Cost Per Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="to_date">Qty</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="gst_rate">GST Rate</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="gst_amount">GST Amount</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="total_with_gst">Total with GST</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row toclone">
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <input id="item_desc" class="form-control" type="text"
                                                    name="item_desc[]" value="{{ old('item_desc.0') }}"
                                                    placeholder="Item Description">
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <input id="cost_per_unit" class="form-control cpu" type="text"
                                                    name="cost_per_unit[]" value="{{ old('cost_per_unit.0') }}"
                                                    placeholder="Cost Per Unit" onkeyup="calculateRow(this)">
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <input id="quantity" class="form-control qty" type="text"
                                                    name="quantity[]" value="{{ old('quantity.0') }}" placeholder="Qty"
                                                    onkeyup="calculateRow(this)">
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <select class="form-control gst-rate" name="gst_rate[]"
                                                    onchange="calculateGST(this)">
                                                    <option value="0">0%</option>
                                                    <option value="18">18%</option>
                                                    <option value="28">28%</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <input class="form-control gst-amount" type="text" name="gst_amount[]"
                                                    placeholder="GST Amount" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <input class="form-control total-with-gst" type="text"
                                                    name="total_with_gst[]" placeholder="Total with GST" readonly>
                                            </div>
                                        </div>
                                        <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                                        <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body">
                                <h6><b>Buyback Items</b></h6><br>
                                <div id="buyback-item" class="demo-wrap">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="buyback_item_desc">Item Description</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="buyback_cost_per_unit">Cost Per Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="buyback_quantity">Qty</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="buyback_gst_rate">GST Rate</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="buyback_gst_amount">GST Amount</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label for="buyback_total_with_gst">Total with GST</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row toclone-buyback">
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="buyback_item_desc[]"
                                                    placeholder="Item Description">
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <input class="form-control buyback-cpu" type="text"
                                                    name="buyback_cost_per_unit[]" placeholder="Cost Per Unit"
                                                    onkeyup="calculateBuybackRow(this)">
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <input class="form-control buyback-qty" type="text"
                                                    name="buyback_quantity[]" placeholder="Qty"
                                                    onkeyup="calculateBuybackRow(this)">
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <select class="form-control buyback-gst" name="buyback_gst_rate[]"
                                                    onchange="calculateBuybackRow(this)">
                                                    <option value="0">0%</option>
                                                    <option value="18">18%</option>
                                                    <option value="28">28%</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <input class="form-control buyback-gst-amount" type="text"
                                                    name="buyback_gst_amount[]" placeholder="GST Amount" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <input class="form-control buyback-total-with-gst" type="text"
                                                    name="buyback_total_with_gst[]" placeholder="Total with GST" readonly>
                                            </div>
                                        </div>
                                        <a href="#" class="buyback-clone"><i class="fa fa-plus"></i></a>
                                        <a href="#" class="buyback-delete mx-2"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body">
                                <h6><b>Summary</b></h6><br>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6><b>Billing Items</b></h6>
                                        <p>Subtotal: <span id="subtotal">0.00</span></p>
                                        <p>Total with GST: <span id="grand-total">0.00</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6><b>Buyback Items</b></h6>
                                        <p>Subtotal: <span id="buyback-subtotal">0.00</span></p>
                                        <p>Total with GST: <span id="buyback-grand-total">0.00</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h6><b>Note</b></h6>
                                <div class="form-group">
                                    <textarea id="my-textarea" class="form-control" name="note" rows="3"></textarea>
                                </div>
                                <h6><b>Terms & Conditions</b></h6><br>

                                @foreach ($tc as $item)
                                    <div class="custom-control custom-checkbox">
                                        <input id="{{ $item->id }}" class="term custom-control-input"
                                            type="checkbox" name="tc[]" value="{{ $item->id }}">
                                        <label for="{{ $item->id }}" class="custom-control-label">
                                            <strong> {{ $item->name }} </strong>: <span id="desc{{ $item->id }}">
                                                {{ $item->description }}</span>
                                            <input id="input{{ $item->id }}" value="{{ $item->description }}"
                                                type="text" class="d-none my-2 w-100">
                                        </label>
                                        <span id="edit{{ $item->id }}" data-toggle="tooltip"
                                            data-id="{{ $item->id }}" data-placement="top"
                                            data-original-title="Edit" class="ml-3 edit d-none">
                                            <i class="fa  fa-pencil-alt  text-info "></i>
                                        </span>
                                        <span id="submit{{ $item->id }}" data-id="{{ $item->id }}"
                                            data-toggle="tooltip" data-placement="top" data-original-title="Submit"
                                            class="ml-3 submit d-none"><i class="fa fa-check text-c-yellow "></i></span>
                                        {{-- <span class="ml-3"><i id="edit{{$item->id}}" class="fa  fa-pencil-alt edit text-info d-none"></i></span> --}}
                                    </div>
                                @endforeach
                                <div class="custom-control custom-checkbox">
                                    <input id="extra_gst" class="custom-control-input" type="checkbox" name="newtc[]"
                                        value="Taxes Extra at actuals GST @18% In UPS.">
                                    <label for="extra_gst" class="custom-control-label">
                                        <span id="desc">Taxes Extra at actuals GST @18% In UPS.</span>
                                    </label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input id="entry_tax" class="custom-control-input" type="checkbox" name="newtc[]"
                                        value="Any Entry tax / Octroi if applicable, the same shall be charged extra.">
                                    <label for="entry_tax" class="custom-control-label">
                                        <span id="desc">Any Entry tax / Octroi if applicable, the same shall be
                                            charged extra.</span>
                                    </label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input id="price" class="custom-control-input" type="checkbox" name="newtc[]"
                                        value="Price validity shall be 30 days from the date of proposal.">
                                    <label for="price" class="custom-control-label">
                                        <span id="desc">Price validity shall be 30 days from the date of
                                            proposal.</span>
                                    </label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input id="extra_charged" class="custom-control-input" type="checkbox"
                                        name="newtc[]" value="Mathadi will be charged extra as applicable.">
                                    <label for="extra_charged" class="custom-control-label">
                                        <span id="desc">Mathadi will be charged extra as applicable.</span>
                                    </label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input id="extra_cable" class="custom-control-input" type="checkbox" name="newtc[]"
                                        value="We have considered 10 meters cable in our scope. Anything extra will be charged on actuals.">
                                    <label for="extra_cable" class="custom-control-label">
                                        <span id="desc">We have considered 10 meters cable in our scope. Anything
                                            extra will be charged on actuals.</span>
                                    </label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input id="tc2" class="custom-control-input" type="checkbox" name="newtc[]"
                                        value="Any variation in the contract price due to statutory variation in the rate of excise duty and / or central sales tax shall be in the purchaser's account.">
                                    <label for="tc2" class="custom-control-label">
                                        <span id="desc">Any variation in the contract price due to statutory variation
                                            in the rate of excise duty and / or central sales tax shall be in the
                                            purchaser's account.</span>
                                    </label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input id="tc3" class="custom-control-input" type="checkbox" name="newtc[]"
                                        value="Work contract sales tax and any other statutory fresh taxes/duties/levies, if become applicable during tenure of contract, shall be payable extra at actual, unless agreed otherwise.">
                                    <label for="tc3" class="custom-control-label">
                                        <span id="desc">Work contract sales tax and any other statutory fresh
                                            taxes/duties/levies, if become applicable during tenure of contract, shall be
                                            payable extra at actual, unless agreed otherwise.</span>
                                    </label>
                                </div>
                                <hr>
                                <h6><b>Additional Terms & Conditions</b></h6><br>
                                <div class="form-group">
                                    <textarea id="terms" class="form-control" name="extra_tc" rows="3">{{ old('extra_tc') }}</textarea>
                                </div>
                                <div>
                                    <div class="col-sm-12">
                                        <input type="hidden" name="cust_id"
                                            value="{{ isset($revised) ? $quotation->fk_cust_id : null }}">
                                        <input type="hidden" name="is_revised" value="0">
                                        <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                        <a href="{{ route('quotations.index') }}"
                                            class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('shared._create_account')
    @include('shared._create_oppt')
    @include('shared._create_contact')
@endsection
@section('scripts')

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#my-textarea'))
            .catch(error => console.error(error));
    </script>
    <script>
        $(document).ready(function() {
            var flg = 0;
            $('#search-account').on("select2:open", function() {
                flg++;
                if (flg == 1) {
                    $this_html = jQuery('#wrp').html();
                    $(".select2-results").append("<div class='select2-results__option'>" + $this_html +
                        "</div>");
                }
            });
            var temp = 0;
            $('#search-oppts').on("select2:open", function() {
                temp++;
                if (temp == 1) {
                    $this_html = jQuery('#oppt-add').html();
                    $(".select2-results").append("<div class='select2-results__option'>" + $this_html +
                        "</div>");
                }
            });

            var check = 0;
            $('#search-contacts').on("select2:open", function() {
                check++;
                if (check == 1) {
                    $this_html = jQuery('#contact-add').html();
                    $(".select2-results").append("<div class='select2-results__option'>" + $this_html +
                        "</div>");
                }
            });
        });

        function calculateGST(element) {
            const row = $(element).closest('.row');
            const cpu = parseFloat(row.find('.cpu').val()) || 0;
            const qty = parseFloat(row.find('.qty').val()) || 0;
            const gstRate = parseFloat($(element).val()) || 0;

            const total = cpu * qty;
            const gstAmount = total * (gstRate / 100);
            const totalWithGST = total + gstAmount;

            row.find('.total_cost').val(total.toFixed(2));
            row.find('.gst-amount').val(gstAmount.toFixed(2));
            row.find('.total-with-gst').val(totalWithGST.toFixed(2));

            updateTotals();
        }

        function updateTotals() {
            let subtotal = 0;
            let grandTotal = 0;

            $('.toclone').each(function() {
                subtotal += parseFloat($(this).find('.cpu').val()) * parseFloat($(this).find('.qty').val()) || 0;
                grandTotal += parseFloat($(this).find('.total-with-gst').val()) || 0;
            });

            $('#subtotal').text(subtotal.toFixed(2));
            $('#grand-total').text(grandTotal.toFixed(2));
        }

        function updateBuybackTotals() {
            let buybackSubtotal = 0;
            let buybackGrandTotal = 0;

            $('.toclone-buyback').each(function() {
                buybackSubtotal += parseFloat($(this).find('.buyback-cpu').val()) * parseFloat($(this).find(
                    '.buyback-qty').val()) || 0;
                buybackGrandTotal += parseFloat($(this).find('.buyback-total-with-gst').val()) || 0;
            });

            $('#buyback-subtotal').text(buybackSubtotal.toFixed(2));
            $('#buyback-grand-total').text(buybackGrandTotal.toFixed(2));
        }

        function calculateRow(element) {
            const row = $(element).closest('.toclone');
            const cpu = parseFloat(row.find('.cpu').val()) || 0;
            const qty = parseFloat(row.find('.qty').val()) || 0;
            const gstRate = parseFloat(row.find('.gst-rate').val()) || 0;

            const total = cpu * qty;
            const gstAmount = total * (gstRate / 100);
            const totalWithGST = total + gstAmount;

            row.find('.gst-amount').val(gstAmount.toFixed(2));
            row.find('.total-with-gst').val(totalWithGST.toFixed(2));

            updateTotals();
        }

        function calculateBuybackRow(element) {
            const row = $(element).closest('.toclone-buyback');
            const cpu = parseFloat(row.find('.buyback-cpu').val()) || 0;
            const qty = parseFloat(row.find('.buyback-qty').val()) || 0;
            const gstRate = parseFloat(row.find('.buyback-gst').val()) || 0;

            const total = cpu * qty;
            const gstAmount = total * (gstRate / 100);
            const totalWithGST = total + gstAmount;

            row.find('.buyback-gst-amount').val(gstAmount.toFixed(2));
            row.find('.buyback-total-with-gst').val(totalWithGST.toFixed(2));

            updateBuybackTotals();
        }

        $(document).on('click', '.buyback-clone', function(e) {
            e.preventDefault();
            const $clone = $(this).closest('.toclone-buyback').clone();
            $clone.find('input').val('');
            $clone.find('.buyback-gst-amount, .buyback-total-with-gst').val('0.00');
            $(this).closest('.toclone-buyback').after($clone);
        });

        $(document).on('click', '.buyback-delete', function(e) {
            e.preventDefault();
            if ($('.toclone-buyback').length > 1) {
                $(this).closest('.toclone-buyback').remove();
                updateBuybackTotals();
            }
        });
    </script>
@endsection
