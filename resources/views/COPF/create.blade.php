@extends('layouts.master')

@section('title', 'Create')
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
                    <h4>Create COPF</h4>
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
    </div>
</div>
 <!-- /.content-header -->
<section class="content">
    <div class="container-fluid px-2">
    <form action="{{route('COPF.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="card mb-2 ">
            <div class="card-header card-info card-outline border-bottom">
                <h5>COPF Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">

                        <label for="copf_no">COPF No.</label>
                        <div class="form-group">
                            <input type="text" placeholder="COPF Number" name="copf_no" class="form-control" value="{{ $copfNo }}" readonly>
                            @if ($errors->has('copf_no')) <p class="text-danger">{{ $errors->first('copf_no') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="copf_date">COPF Date</label>
                        <div class="form-group">
                            <input type="text" placeholder="COPF Date" name="copf_date" id="copf_date" class="form-control" value={{ date('Y-m-d') }} readonly>
                            @if ($errors->has('copf_date')) <p class="text-danger">{{ $errors->first('copf_date') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="po_no">Purchase Order No.</label>
                        <div class="form-group">
                            <input type="text" placeholder="Purchase Order Number" name="po_no" class="form-control" value="{{ old('po_no') }}">
                            @if ($errors->has('po_no')) <p class="text-danger">{{ $errors->first('po_no') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="po_date">Purchase Order Date</label>
                        <div class="form-group">
                            <input type="text" placeholder="Purchase Order Date" name="po_date" id="po_date" class="form-control datepicker" value="{{ old('po_date') }}">
                            @if ($errors->has('po_date')) <p class="text-danger">{{ $errors->first('po_date') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="po_file">Upload PO</label>
                        <div class="form-group">
                            <input type="file"  name="po_file" id="po_file" class="form-control" value="{{ old('po_file') }}">
                            @if ($errors->has('po_file')) <p class="text-danger">{{ $errors->first('po_file') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="account">Account</label>
                        <span class="text-danger"></span>
                        <div class="form-group">
                            <select name="account_id" id="search-account" class="form-control" >
                            </select>
                            <div class="wrapper" id="wrp" style="display: none;">
                                <a href="javascript:void(0);" id="account" class="font-weight-300" onclick="openAccountForm();">+ Add New Account</a>
                            </div>

                        @if ($errors->has('account_id')) <p class="text-danger">{{ $errors->first('account_id') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="oppt_id">Opportunity</label>
                        <span class="text-danger"></span>
                        <div class="form-group">
                            <select name="oppt_id" id="search-oppts" class="form-control" >
                            </select>
                            <div class="wrapper" id="oppt-add" style="display: none;">
                                <a href="javascript:void(0);" id="oppt-form" class="font-weight-300" onclick="openOpptForm();">+ Add New</a>
                            </div>
                        @if ($errors->has('oppt_id')) <p class="text-danger">{{ $errors->first('oppt_id') }}</p> @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-2">
            <div class="card-header  card-outline border-bottom">
                <h5>Contact Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label for="contact_name">Contact Person Name</label>
                        <div class="form-group">
                            <input type="text" placeholder="Contact Person Name" name="contact_name" class="form-control" value="{{ old('contact_name') }}">
                            @if ($errors->has('contact_name')) <p class="text-danger">{{ $errors->first('contact_name') }}</p> @endif
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="telephone_no">Telephone/Mobile No</label>
                        <div class="form-group">
                            {{-- <select name="" id="mobile" class="form-control" multiple></select> --}}
                            <input type="text" placeholder="Telephone Number" name="telephone_no" class="form-control" value="{{ old('telephone_no') }}">
                            @if ($errors->has('telephone_no')) <p class="text-danger">{{ $errors->first('telephone_no') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="alternate_mobile">Alternate Mobile No</label>
                        <div class="form-group">
                            <input type="text" placeholder="Mobile Number" name="alternate_mobile" class="form-control" value="{{ old('alternate_mobile') }}">
                            @if ($errors->has('alternate_mobile')) <p class="text-danger">{{ $errors->first('alternate_mobile') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="email_id">Email Id</label>
                        <div class="form-group">
                            <input type="text" placeholder="Email" name="email_id" class="form-control" value="{{ old('email_id') }}">
                            @if ($errors->has('email_id')) <p class="text-danger">{{ $errors->first('email_id') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="accountant_name">Accountant Name</label>
                        <div class="form-group">
                            <input type="text" placeholder="Accountant Name" name="accountant_name" class="form-control" value="{{ old('accountant_name') }}">
                            @if ($errors->has('accountant_name')) <p class="text-danger">{{ $errors->first('accountant_name') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="accountant_mobile">Accountant Mobile No</label>
                        <div class="form-group">
                            <input type="text" placeholder="Mobile No" name="accountant_mobile" class="form-control" value="{{ old('accountant_mobile') }}">
                            @if ($errors->has('accountant_mobile')) <p class="text-danger">{{ $errors->first('accountant_mobile') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="accountant_email">Accountant Email Id</label>
                        <div class="form-group">
                            <input type="text" placeholder="Accountant Email Id" name="accountant_email" class="form-control" value="{{ old('accountant_email') }}">
                            @if ($errors->has('accountant_email')) <p class="text-danger">{{ $errors->first('accountant_email') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="fax_no">FAX No.</label>
                        <div class="form-group">
                            <input type="text" placeholder="Fax Number" name="fax_no" class="form-control" value="{{ old('fax_no') }}">
                            @if ($errors->has('fax_no')) <p class="text-danger">{{ $errors->first('fax_no') }}</p> @endif
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="gst_no">GST Number</label>
                        <div class="form-group">
                            <input type="text" placeholder="GST Number" name="gst_no" class="form-control" value="{{ old('gst_no') }}">
                            @if ($errors->has('gst_no')) <p class="text-danger">{{ $errors->first('gst_no') }}</p> @endif
                        </div>
                    </div>
                    {{-- <div class="col-md-3">
                        <label for="vat_no">VAT Number</label>
                        <div class="form-group">
                            <input type="text" placeholder="VAT Number" name="vat_no" class="form-control" value="{{ old('vat_no') }}">
                            @if ($errors->has('vat_no')) <p class="text-danger">{{ $errors->first('vat_no') }}</p> @endif
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h5>Purchase Details</h5>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-3">
                        <label for="delivery_date">Delivery Date</label>
                        <div class="form-group">
                            <input type="text" placeholder="Delivery Date" name="delivery_date" id="delivery_date" class="form-control datepicker" value="{{ old('delivery_date') }}">
                            @if ($errors->has('delivery_date')) <p class="text-danger">{{ $errors->first('delivery_date') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="install_date">Installation Date</label>
                        <div class="form-group">
                            <input type="text" placeholder="Delivery Date" name="install_date" id="install_date" class="form-control datepicker" value="{{ old('install_date') }}">
                            @if ($errors->has('install_date')) <p class="text-danger">{{ $errors->first('install_date') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="tax_gst">Taxes GST</label>
                        <div class="form-group">
                            <input type="text" placeholder="Taxes GST" name="tax_gst" class="form-control" value="{{ old('tax_gst') }}">
                            @if ($errors->has('tax_gst')) <p class="text-danger">{{ $errors->first('tax_gst') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="applicable_gst">Applicable GST</label>
                        <div class="form-group">
                            <input type="text" placeholder="Applicable GST" name="applicable_gst" class="form-control" value="{{ old('applicable_gst') }}">
                            @if ($errors->has('applicable_gst')) <p class="text-danger">{{ $errors->first('applicable_gst') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="freight">Freight</label>
                        <div class="form-group">
                            <input type="text" placeholder="Freight" name="freight" class="form-control" value="{{ old('freight') }}">
                            @if ($errors->has('freight')) <p class="text-danger">{{ $errors->first('freight') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="other">Other</label>
                        <div class="form-group">
                            <input type="text" placeholder="Other" name="other" class="form-control" value="{{ old('other') }}">
                            @if ($errors->has('other')) <p class="text-danger">{{ $errors->first('other') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="payment_terms">Payment Trems</label>
                        <div class="form-group">
                            <input type="text" placeholder="Payment Terms" name="payment_terms" class="form-control" value="{{ old('payment_terms') }}">
                            @if ($errors->has('payment_terms')) <p class="text-danger">{{ $errors->first('payment_terms') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-radio mb-2">
                            <div class="radio radio-inline">
                                <label>
                                    <input type="radio"  {{(old('copf_type') == 'AMC') ? 'checked' : ''}}   id="new"  name="copf_type" value="AMC" >
                                    <i class="helper"></i>AMC
                                </label>
                            </div>
                            <div class="radio radio-inline">
                                <label>
                                    <input type="radio" id="existing" name="copf_type"  {{(old('copf_type') == 'Warranty') ? 'checked' : ''}}  value="Warranty" checked>
                                    <i class="helper"></i>Warranty
                                </label>
                            </div>
                            <div class="radio radio-inline">
                                <label>
                                    <input type="radio" id="existing" name="copf_type"  {{(old('copf_type') == 'Rent') ? 'checked' : ''}}  value="Rent" >
                                    <i class="helper"></i>Rent
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="period">Period</label>
                            <select id="period" class="form-control" name="period">
                                <option value="">Select Period</option>
                                <option value="6 Month">6 Month</option>
                                <option value="1 Year">1 Year</option>
                                <option value="1.5 Year">1.5 Year</option>
                                <option value="2 Year">2 Year</option>
                                <option value="2.5 Year">2.5 Year</option>
                                <option value="3 Year">3 Year</option>
                                <option value="4 Year">4 Year</option>
                                <option value="5 Year">5 Year</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input id="start_date" placeholder="Start Date" class="form-control datepicker" type="text" name="start_date" value="{{ old('start_date') }}">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input id="end_date" placeholder="End Date" class="form-control datepicker" type="text" name="end_date" value="{{ old('end_date') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="remarks">Remarks/Note</label>
                        <div class="form-group">
                            <textarea class="form-control" name="remarks" id="" cols="3" rows="3">{{ old('remarks') }}</textarea>

                            @if ($errors->has('remarks')) <p class="text-danger">{{ $errors->first('remarks') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="terms_cond">Terms & Condition</label>
                        <div class="form-group">
                            <textarea class="form-control" name="terms_cond" id="" cols="3" rows="3">{{ old('terms_cond') }}</textarea>

                            @if ($errors->has('terms_cond')) <p class="text-danger">{{ $errors->first('terms_cond') }}</p> @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-2">
            <div class="card-body">
                <h6><b>Product Details</b></h6><br>
                <div id="product-item" class="demo-wrap">
                {{-- <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="product_name">Product Name</label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="model">Model</label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="model">Make</label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="rate">Rate</label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="qty">Qty</label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="amount">Amount</label>
                        </div>
                    </div>
                </div> --}}
                    <div class="row toclone">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="product_name">Product Name</label>
                                <input id="product_items" class="form-control" type="text" name="product_items[]" value="{{ old('product_items.0') }}" placeholder="Product Name" >
                                @if ($errors->has('product_items.0')) <p class="text-danger">{{ $errors->first('product_items.0') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-3 cost">
                            <div class="form-group ">
                                <label for="model">Model</label>
                                <input id="model" class="form-control cpu" type="text" name="model[]" value="{{ old('model.0') }}" placeholder="Model">
                                @if ($errors->has('model.0')) <p class="text-danger">{{ $errors->first('model.0') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-3 cost">
                            <div class="form-group ">
                                <label for="model">Make</label>
                                <input id="make" class="form-control cpu" type="text" name="make[]" value="{{ old('make.0') }}" placeholder="Make">
                                @if ($errors->has('make.0')) <p class="text-danger">{{ $errors->first('make.0') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2 qty">
                            <div class="form-group">
                                <label for="rate">Rate</label>
                                <input id="cost_per_unit" class="form-control" type="text" name="cost_per_unit[]" value="{{ old('cost_per_unit.0') }}"  placeholder="cost_per_unit" onkeyup="getId(this)">
                                @if ($errors->has('cost_per_unit.0')) <p class="text-danger">{{ $errors->first('cost_per_unit.0') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="qty">Qty</label>
                                <input id="quantity" class="form-control" type="text" name="quantity[]" value="{{ old('quantity.0') }}"  placeholder="quantity" onkeyup="getId(this)">
                                @if ($errors->has('quantity.0')) <p class="text-danger">{{ $errors->first('quantity.0') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="disc">Discount</label>
                                <input id="discount" class="form-control" type="text" name="discount[]" value="{{ old('discount.0') }}"  placeholder="discount" onkeyup="getId(this)">
                                @if ($errors->has('discount.0')) <p class="text-danger">{{ $errors->first('discount.0') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="amount">Amount</label>
                                <input id="total_cost" class="form-control" type="text" name="total_cost[]" value="{{ old('total_cost.0') }}"  placeholder="total_cost" readonly>
                                @if ($errors->has('total_cost.0')) <p class="text-danger">{{ $errors->first('total_cost.0') }}</p> @endif
                            </div>
                        </div>
                        {{-- <div class="col-sm-2"> --}}
                            <a href="#" class="clone pt-4"><i class="fa fa-plus"></i> </a>
                            <a href="#" class="delete mx-2 pt-4"><i class="fa fa-minus"></i></a>
                        {{-- </div> --}}
                    </div><hr>
                    <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                    <a href="{{route('COPF.index')}}" class="btn btn-sm btn-secondary m-r-5 float-right">Back</a>
                </div>
            </div>
        </div>
    </form>
    </div>
</section>
@include('shared._create_account')
@include('shared._create_oppt')

@endsection
@section('scripts')
<script>


$(document).ready(function () {
    var flg = 0;
    $('#search-account').on("select2:open", function () {
        flg++;
        if (flg == 1) {
            $this_html = jQuery('#wrp').html();
            $(".select2-results").append("<div class='select2-results__option'>" + $this_html + "</div>");
        }
    });
    var temp = 0;
    $('#search-oppts').on("select2:open", function () {
        temp++;
        if (temp == 1) {
            $this_html = jQuery('#oppt-add').html();
            $(".select2-results").append("<div class='select2-results__option'>" + $this_html + "</div>");
        }
    });

});

    //// search customer
$(function(){
    $('#mobile').select2({
        tags: true,
    tokenSeparators: [',', ' ']
    });
});


</script>
@endsection

