@extends('layouts.master')
@section('title', 'Quotation')
@section('style')
<style>
    label {
        font-weight: 600;
    }
    .clone, .delete {
        cursor: pointer;
        margin-left: 10px;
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
                    <h4 class="test">{{ ($revised ?? 0) ? 'Revised' : 'Update' }} Quotation</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"><i class="feather icon-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('quotations.index') }}">Quotations</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="#">{{ ($revised ?? 0) ? 'Revised' : 'Update' }} Quotation</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid">
        @include('flash::message')

        <div class="row">
            <div class="col-md-12 mx-auto">
                @if (isset($for_update))
                    <form action="{{ route('quotations.update', $quotation->id) }}" method="post">
                    @method('PUT')
                @else
                    <form action="{{ ($revised == 1) ? route('quotations.store') : route('quotations.update', $quotation->id) }}" method="post">
                    @if (!$revised == 1)
                    @method('PUT')
                    @endif
                @endif

                @csrf

                <!-- Quotation Details Section -->
                <div class="card mb-2">
                    <div class="card-body text-dark">
                        <h6><b>Quotation Details</b></h6><br>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="role">Subject</label>
                                    <input type="text" placeholder="Subject" name="subject" class="form-control" value="{{ $quotation->subject }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="role">Quotation No.</label>
                                    <input type="text" placeholder="Quotation No." name="quotation_no" class="form-control" value="{{ isset($ref_no) ? $ref_no : $quotation->quotation_no }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="quotations_date">Date <span class="text-danger">*</span></label>
                                    <input type="text" placeholder="Quotation Date" name="quotation_date" class="form-control datepicker" value="{{ $quotation->date }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="validity">Validity In Days<span class="text-danger">*</span></label>
                                    <input type="text" placeholder="Quotation Validity Date" name="validity" class="form-control" value="{{ $quotation->validity }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="status">Status<span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="" {{ ($quotation->status == '') ? 'selected' : '' }}>--none--</option>
                                        <option value="Draft" {{ ($quotation->status == 'Draft') ? 'selected' : '' }}>Draft</option>
                                        <option value="In Review" {{ ($quotation->status == 'In Review') ? 'selected' : 'selected' }}>In Review</option>
                                        <option value="Approved" {{ ($quotation->status == 'Approved') ? 'selected' : '' }}>Approved</option>
                                        <option value="Rejected" {{ ($quotation->status == 'Rejected') ? 'selected' : '' }}>Rejected</option>
                                        <option value="Presented" {{ ($quotation->status == 'Presented') ? 'selected' : '' }}>Presented</option>
                                        <option value="Accepted" {{ ($quotation->status == 'Accepted') ? 'selected' : '' }}>Accepted</option>
                                        <option value="Denied" {{ ($quotation->status == 'Denied') ? 'selected' : '' }}>Denied</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Details Section -->
                <div class="card mb-2">
                    <div class="card-body text-dark">
                        <h6><b>Customer Details</b></h6><br>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="account_id">Account</label>
                                <div class="form-group">
                                    {{ $quotation->account['name'] }}
                                    <input type="hidden" name="account_id" value="{{ $quotation->account['id'] }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="oppt_id">Opportunity</label>
                                <div class="form-group">
                                    {{ $quotation->oppt['name'] }}
                                    <input type="hidden" name="oppt_id" value="{{ $quotation->oppt['id'] }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="contact_id">Contact</label>
                                <div class="form-group">
                                    {{ $quotation->contact['salutation'] }} {{ $quotation->contact['first_name'] }} {{ $quotation->contact['last_name'] }}
                                    <input type="hidden" name="contact_id" value="{{ $quotation->contact['id'] }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Billing Items Section -->
                <div class="card mb-2">
                    <div class="card-body">
                        <h6><b>Billing Details</b></h6><br>
                        <div id="billing-item" class="demo-wrap">
                            <div class="row">
                                <div class="col-sm-4"><label>Item Description</label></div>
                                <div class="col-sm-2"><label>Cost Per Unit</label></div>
                                <div class="col-sm-1"><label>Qty</label></div>
                                <div class="col-sm-2"><label>Total Cost</label></div>
                                <div class="col-sm-1"><label>GST Rate</label></div>
                                <div class="col-sm-2"><label>Total with GST</label></div>
                            </div>

                            @foreach($quotation->items as $item)
                            <div class="row toclone mb-2">
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="item_desc[]" value="{{ $item->item_desc }}" placeholder="Item Description">
                                </div>
                                <div class="col-sm-2">
                                    <input type="number" step="0.01" class="form-control cpu" name="cost_per_unit[]" value="{{ $item->cost_per_unit }}" placeholder="0.00" onkeyup="calculateRow(this)">
                                </div>
                                <div class="col-sm-1">
                                    <input type="number" class="form-control qty" name="quantity[]" value="{{ $item->qty }}" placeholder="0" onkeyup="calculateRow(this)">
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control total-cost" name="total_cost[]" value="{{ $item->total_cost }}" readonly>
                                </div>
                                <div class="col-sm-1">
                                    <select class="form-control gst-rate" name="gst_rate[]" onchange="calculateRow(this)">
                                        <option value="0" {{ $item->gst_rate == 0 ? 'selected' : '' }}>0%</option>
                                        <option value="18" {{ $item->gst_rate == 18 ? 'selected' : '' }}>18%</option>
                                        <option value="28" {{ $item->gst_rate == 28 ? 'selected' : '' }}>28%</option>
                                    </select>
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control total-with-gst" name="total_with_gst[]" value="{{ $item->total_with_gst }}" readonly>
                                </div>
                                @if ($first_revision ?? 0)
                                    <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a>
                                @else
                                    <a href="{{ ($revised == 1) ? url('/deleteREvisedQtnItem', $item->id) : url('/deleteQtnItem', $item->id) }}" class="text-danger"><i class="fa fa-trash"></i></a>
                                @endif
                            </div>
                            @endforeach

                            <!-- Empty row for adding new items -->
                            <div class="row toclone mb-2">
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="item_desc[]" placeholder="Item Description">
                                </div>
                                <div class="col-sm-2">
                                    <input type="number" step="0.01" class="form-control cpu" name="cost_per_unit[]" placeholder="0.00" onkeyup="calculateRow(this)">
                                </div>
                                <div class="col-sm-1">
                                    <input type="number" class="form-control qty" name="quantity[]" placeholder="0" onkeyup="calculateRow(this)">
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control total-cost" name="total_cost[]" readonly>
                                </div>
                                <div class="col-sm-1">
                                    <select class="form-control gst-rate" name="gst_rate[]" onchange="calculateRow(this)">
                                        <option value="0">0%</option>
                                        <option value="18">18%</option>
                                        <option value="28">28%</option>
                                    </select>
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control total-with-gst" name="total_with_gst[]" readonly>
                                </div>
                                <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                                <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Buyback Items Section -->
                <div class="card mb-2">
                    <div class="card-body">
                        <h6><b>Buyback Items</b></h6><br>
                        <div id="buyback-item" class="demo-wrap">
                            <div class="row">
                                <div class="col-sm-4"><label>Item Description</label></div>
                                <div class="col-sm-2"><label>Cost Per Unit</label></div>
                                <div class="col-sm-1"><label>Qty</label></div>
                                <div class="col-sm-2"><label>Total Cost</label></div>
                                <div class="col-sm-1"><label>GST Rate</label></div>
                                <div class="col-sm-2"><label>Total with GST</label></div>
                            </div>

                            @if(isset($quotation->buyback_items) && $quotation->buyback_items->isNotEmpty())
                                @foreach($quotation->buyback_items as $item)
                                <div class="row toclone-buyback mb-2">
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control" name="buyback_item_desc[]" value="{{ $item->item_desc }}" placeholder="Item Description">
                                    </div>
                                    <div class="col-sm-2">
                                        <input type="number" step="0.01" class="form-control buyback-cpu" name="buyback_cost_per_unit[]" value="{{ $item->cost_per_unit }}" placeholder="0.00" onkeyup="calculateBuybackRow(this)">
                                    </div>
                                    <div class="col-sm-1">
                                        <input type="number" class="form-control buyback-qty" name="buyback_quantity[]" value="{{ $item->qty }}" placeholder="0" onkeyup="calculateBuybackRow(this)">
                                    </div>
                                    <div class="col-sm-2">
                                        <input type="text" class="form-control buyback-total-cost" name="buyback_total_cost[]" value="{{ $item->total_cost }}" readonly>
                                    </div>
                                    <div class="col-sm-1">
                                        <select class="form-control buyback-gst-rate" name="buyback_gst_rate[]" onchange="calculateBuybackRow(this)">
                                            <option value="0" {{ $item->gst_rate == 0 ? 'selected' : '' }}>0%</option>
                                            <option value="18" {{ $item->gst_rate == 18 ? 'selected' : '' }}>18%</option>
                                            <option value="28" {{ $item->gst_rate == 28 ? 'selected' : '' }}>28%</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-2">
                                        <input type="text" class="form-control buyback-total-with-gst" name="buyback_total_with_gst[]" value="{{ $item->total_with_gst }}" readonly>
                                    </div>
                                    <a href="{{ ($revised == 1) ? url('/deleteRevisedBuybackItem', $item->id) : url('/deleteBuybackItem', $item->id) }}" class="text-danger"><i class="fa fa-trash"></i></a>
                                </div>
                                @endforeach
                            @else
                                <div class="row toclone-buyback mb-2">
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control" name="buyback_item_desc[]" placeholder="Item Description">
                                    </div>
                                    <div class="col-sm-2">
                                        <input type="number" step="0.01" class="form-control buyback-cpu" name="buyback_cost_per_unit[]" placeholder="0.00" onkeyup="calculateBuybackRow(this)">
                                    </div>
                                    <div class="col-sm-1">
                                        <input type="number" class="form-control buyback-qty" name="buyback_quantity[]" placeholder="0" onkeyup="calculateBuybackRow(this)">
                                    </div>
                                    <div class="col-sm-2">
                                        <input type="text" class="form-control buyback-total-cost" name="buyback_total_cost[]" readonly>
                                    </div>
                                    <div class="col-sm-1">
                                        <select class="form-control buyback-gst-rate" name="buyback_gst_rate[]" onchange="calculateBuybackRow(this)">
                                            <option value="0">0%</option>
                                            <option value="18">18%</option>
                                            <option value="28">28%</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-2">
                                        <input type="text" class="form-control buyback-total-with-gst" name="buyback_total_with_gst[]" readonly>
                                    </div>
                                    <a href="#" class="clone-buyback"><i class="fa fa-plus"></i></a>
                                    <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Summary Section -->
                <div class="card mb-2">
                    <div class="card-body">
                        <h6><b>Summary</b></h6><br>
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Billing Items</b></h6>
                                <p>Subtotal: <span id="subtotal">{{ number_format($quotation->items->sum('total_cost'), 2) }}</span></p>
                                <p>Total with GST: <span id="grand-total">{{ number_format($quotation->items->sum('total_with_gst'), 2) }}</span></p>
                            </div>
                            <div class="col-md-6">
                                <h6><b>Buyback Items</b></h6>
                                <p>Subtotal: <span id="buyback-subtotal">{{ isset($quotation->buyback_items) ? number_format($quotation->buyback_items->sum('total_cost'), 2) : '0.00' }}</span></p>
                                <p>Total with GST: <span id="buyback-grand-total">{{ isset($quotation->buyback_items) ? number_format($quotation->buyback_items->sum('total_with_gst'), 2) : '0.00' }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes and Terms Section -->
                <div class="card">
                    <div class="card-body">
                        <h6><b>Note</b></h6>
                        <div class="form-group">
                            <textarea id="note" class="form-control" name="note" rows="3">{{ $quotation->note }}</textarea>
                        </div>

                        <h6><b>Terms & Conditions</b></h6><br>
                        @foreach ($tc as $item)
                            @php $checked = false; @endphp
                            @foreach ($quotation->tc as $qtc)
                                @if ($item->id == $qtc->tc_id)
                                    @php $checked = true; @endphp
                                    <div class="custom-control custom-checkbox">
                                        <input id="{{ $item->id }}" class="term custom-control-input" type="checkbox" name="tc[]" checked value="{{ $item->id }}">
                                        <label for="{{ $item->id }}" class="custom-control-label">
                                            <strong>{{ $item->name }}</strong>: <span id="desc{{ $item->id }}">{{ $item->description }}</span>
                                            <input id="input{{ $item->id }}" value="{{ $item->description }}" type="text" class="d-none my-2 w-100">
                                        </label>
                                        <span id="edit{{ $item->id }}" data-toggle="tooltip" data-id="{{ $item->id }}" data-placement="top" data-original-title="Edit" class="ml-3 edit">
                                            <i class="fa fa-pencil-alt text-info"></i>
                                        </span>
                                        <span id="submit{{ $item->id }}" data-id="{{ $item->id }}" data-toggle="tooltip" data-placement="top" data-original-title="Save" class="ml-3 submit d-none">
                                            <i class="fa fa-check text-c-yellow"></i>
                                        </span>
                                    </div>
                                    @break
                                @endif
                            @endforeach

                            @if(!$checked)
                            <div class="custom-control custom-checkbox">
                                <input id="{{ $item->id }}" class="term custom-control-input" type="checkbox" name="tc[]" value="{{ $item->id }}">
                                <label for="{{ $item->id }}" class="custom-control-label">
                                    <strong>{{ $item->name }}</strong>: <span id="desc{{ $item->id }}">{{ $item->description }}</span>
                                    <input id="input{{ $item->id }}" value="{{ $item->description }}" type="text" class="d-none my-2 w-100">
                                </label>
                                <span id="edit{{ $item->id }}" data-toggle="tooltip" data-id="{{ $item->id }}" data-placement="top" data-original-title="Edit" class="ml-3 edit d-none">
                                    <i class="fa fa-pencil-alt text-info"></i>
                                </span>
                                <span id="submit{{ $item->id }}" data-id="{{ $item->id }}" data-toggle="tooltip" data-placement="top" data-original-title="Save" class="ml-3 submit d-none">
                                    <i class="fa fa-check text-c-yellow"></i>
                                </span>
                            </div>
                            @endif
                        @endforeach

                        @foreach ($quotation->tc as $tc)
                            @if ($tc->tc_name == NULL)
                                <div class="custom-control custom-checkbox">
                                    <input id="{{ $tc->tc_desc }}" class="custom-control-input" type="checkbox" name="newtc[]" checked value="{{ $tc->tc_desc }}">
                                    <label for="{{ $tc->tc_desc }}" class="custom-control-label">
                                        <span>{{ $tc->tc_desc }}</span>
                                    </label>
                                </div>
                            @endif
                        @endforeach

                        <hr>
                        <h6><b>Additional Terms & Conditions</b></h6><br>
                        <div class="form-group">
                            <textarea id="terms" class="form-control" name="extra_tc" rows="3">{{ old('extra_tc') }}</textarea>
                        </div>

                        <div class="col-sm-12">
                            <input type="hidden" name="revised" value="{{ $revised ?? 0 }}">
                            <input type="hidden" name="is_revised" value="{{ $is_revised }}">
                            <input type="hidden" name="cust_id" value="{{ $quotation->fk_cust_id ?? null }}">
                            <input type="hidden" name="quotation_id" value="{{ $original_id ?? null }}">
                            <input type="hidden" name="template" value="{{ $quotation->template_id ?? null }}">
                            <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                            <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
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
<script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#note'))
            .catch(error => console.error(error));
    </script>
<script>


function calculateRow(element) {
    const row = $(element).closest('.toclone');
    const cpu = parseFloat(row.find('.cpu').val()) || 0;
    const qty = parseFloat(row.find('.qty').val()) || 0;
    const gstRate = parseFloat(row.find('.gst-rate').val()) || 0;

    const total = cpu * qty;
    const gstAmount = total * (gstRate / 100); // Correct GST calculation
    const totalWithGST = total + gstAmount;

    row.find('.total-cost').val(total.toFixed(2));
    row.find('.total-with-gst').val(totalWithGST.toFixed(2)); // Update total with GST

    updateTotals();
}

function calculateBuybackRow(element) {
    const row = $(element).closest('.toclone-buyback');
    const cpu = parseFloat(row.find('.buyback-cpu').val()) || 0;
    const qty = parseFloat(row.find('.buyback-qty').val()) || 0;
    const gstRate = parseFloat(row.find('.buyback-gst-rate').val()) || 0;

    const total = cpu * qty;
    const gstAmount = total * (gstRate / 100);
    const totalWithGST = total + gstAmount;

    row.find('.buyback-total-cost').val(total.toFixed(2));
    row.find('.buyback-total-with-gst').val(totalWithGST.toFixed(2));

    updateBuybackTotals();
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
        buybackSubtotal += parseFloat($(this).find('.buyback-cpu').val()) * parseFloat($(this).find('.buyback-qty').val()) || 0;
        buybackGrandTotal += parseFloat($(this).find('.buyback-total-with-gst').val()) || 0;
    });

    $('#buyback-subtotal').text(buybackSubtotal.toFixed(2));
    $('#buyback-grand-total').text(buybackGrandTotal.toFixed(2));
}

// Clone regular item row
$(document).on('click', '.clone', function(e) {
    e.preventDefault();
    const $clone = $(this).closest('.toclone').clone();
    $clone.find('input').val('');
    $clone.find('.total-cost, .total-with-gst').val('0.00');
    $(this).closest('.toclone').after($clone);
});

// Clone buyback item row
$(document).on('click', '.clone-buyback', function(e) {
    e.preventDefault();
    const $clone = $(this).closest('.toclone-buyback').clone();
    $clone.find('input').val('');
    $clone.find('.buyback-total-cost, .buyback-total-with-gst').val('0.00');
    $(this).closest('.toclone-buyback').after($clone);
});

// Delete row
$(document).on('click', '.delete', function(e) {
    e.preventDefault();
    if ($(this).closest('.toclone').siblings('.toclone').length > 0) {
        $(this).closest('.toclone').remove();
        updateTotals();
    }
});

// Delete buyback row
$(document).on('click', '.buyback-delete', function(e) {
    e.preventDefault();
    if ($(this).closest('.toclone-buyback').siblings('.toclone-buyback').length > 0) {
        $(this).closest('.toclone-buyback').remove();
        updateBuybackTotals();
    }
});

// Initialize calculations for existing items
$(document).ready(function() {
    $('.toclone').each(function() {
        if ($(this).find('.cpu').val() || $(this).find('.qty').val()) {
            calculateRow($(this).find('.cpu'));
        }
    });

    $('.toclone-buyback').each(function() {
        if ($(this).find('.buyback-cpu').val() || $(this).find('.buyback-qty').val()) {
            calculateBuybackRow($(this).find('.buyback-cpu'));
        }
    });
});
</script>
@endsection
