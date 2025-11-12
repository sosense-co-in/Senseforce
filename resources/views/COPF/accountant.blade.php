@extends('layouts.master')

@section('title', 'Accountant')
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
                    <h4>To be filled by Accountant</h4>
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
    <form action="/copf/accountant-store/{{ $copf->id }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="card mb-2">
            <div class="card-header">
                <h5>Item Details</h5>
            </div>
            <div class="card-body">
                <div id="product-item" class="demo-wrap">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="product_name">Item Name</label>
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
                    </div>
                    @if (!empty($copf->accountItems))
                    @foreach ($copf->accountItems as $item)
                    <div class="row toclone">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input id="product_items" class="form-control" type="text" name="product_items[]" value="{{ $item->item_name }}" placeholder="Item Name" >
                                @if ($errors->has('product_items.*')) <p class="text-danger">{{ $errors->first('product_items.*') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2 qty">
                            <div class="form-group">
                                <input id="cost_per_unit" class="form-control" type="text" name="cost_per_unit[]" value="{{ $item->rate }}"  placeholder="cost per unit" onkeyup="getId(this)">
                                @if ($errors->has('cost_per_unit.*')) <p class="text-danger">{{ $errors->first('cost_per_unit.*') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="quantity" class="form-control" type="text" name="quantity[]" value="{{ $item->qty }}"  placeholder="quantity" onkeyup="getId(this)">
                                @if ($errors->has('quantity.*')) <p class="text-danger">{{ $errors->first('quantity.*') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="total_cost" class="form-control" type="text" name="total_cost[]" value="{{ $item->amount }}"  placeholder="total_cost" readonly>
                                @if ($errors->has('total_cost.*')) <p class="text-danger">{{ $errors->first('total_cost.*') }}</p> @endif
                            </div>
                        </div>
                        <a href="{{url('/delete-copf-account-item',$item->id)}}" data-toggle="tooltip" data-placement="top" data-original-title="Remove" class="text-danger"><i class="fa fa-trash"></i></a>

                    </div>

                    @endforeach
                    @endif
                    <div class="row toclone">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input id="product_items" class="form-control" type="text" name="product_items[]" value="{{ old('product_items.*') }}" placeholder="Item Name" >
                                @if ($errors->has('product_items.*')) <p class="text-danger">{{ $errors->first('product_items.*') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2 qty">
                            <div class="form-group">
                                <input id="cost_per_unit" class="form-control" type="text" name="cost_per_unit[]" value="{{ old('cost_per_unit.*') }}"  placeholder="cost per unit" onkeyup="getId(this)">
                                @if ($errors->has('cost_per_unit.*')) <p class="text-danger">{{ $errors->first('cost_per_unit.*') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="quantity" class="form-control" type="text" name="quantity[]" value="{{ old('quantity.*') }}"  placeholder="quantity" onkeyup="getId(this)">
                                @if ($errors->has('quantity.*')) <p class="text-danger">{{ $errors->first('quantity.*') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input id="total_cost" class="form-control" type="text" name="total_cost[]" value="{{ old('total_cost.*') }}"  placeholder="total_cost" readonly>
                                @if ($errors->has('total_cost.*')) <p class="text-danger">{{ $errors->first('total_cost.*') }}</p> @endif
                            </div>
                        </div>
                            <a href="#" class="clone"><i class="fa fa-plus"></i></a>
                            <a href="#" class="delete mx-2"><i class="fa fa-minus"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-2">
            <div class="card-header">
                <h5>Other Calculations </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label for="acc_nett_proc_cost">Nett Procurement Cost</label>
                        <div class="form-group">
                            <input type="text" placeholder="Procurement Cost" name="acc_nett_proc_cost" id="acc_nett_proc_cost" class="form-control" value="{{ $copf->acc_nett_proc_cost }}">
                            @if ($errors->has('acc_nett_proc_cost')) <p class="text-danger">{{ $errors->first('acc_nett_proc_cost') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="acc_applicable_tax">Applicable Taxes on Sale</label>
                        <div class="form-group">
                            <input type="text" placeholder="Taxes GST" name="acc_applicable_tax" class="form-control" value="{{ $copf->acc_applicable_tax }}">
                            @if ($errors->has('acc_applicable_tax')) <p class="text-danger">{{ $errors->first('acc_applicable_tax') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="acc_freight">Freight</label>
                        <div class="form-group">
                            <input type="text" placeholder="Freight" name="acc_freight" class="form-control" value="{{ $copf->acc_freight }}">
                            @if ($errors->has('acc_freight')) <p class="text-danger">{{ $errors->first('acc_freight') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="acc_install_charge">Outstation Installation Charges</label>
                        <div class="form-group">
                            <input type="text" placeholder="Installation Charges" name="acc_install_charge" class="form-control" value="{{ $copf->acc_install_charge }}">
                            @if ($errors->has('acc_install_charge')) <p class="text-danger">{{ $errors->first('acc_install_charge') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="acc_credit_share">Regional Credit Share</label>
                        <div class="form-group">
                            <input type="text" placeholder="Credit Share" name="acc_credit_share" class="form-control" value="{{ $copf->acc_credit_share }}">
                            @if ($errors->has('acc_credit_share')) <p class="text-danger">{{ $errors->first('acc_credit_share') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="acc_order_value">Order Value</label>
                        <div class="form-group">
                            <input type="text" placeholder="Order Value" name="acc_order_value" class="form-control" value="{{ $copf->acc_order_value }}">
                            @if ($errors->has('acc_order_value')) <p class="text-danger">{{ $errors->first('acc_order_value') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="acc_cont_value">Contribution on Order</label>
                        <div class="form-group">
                            <input type="text" placeholder="Order Value" name="acc_cont_value" class="form-control" value="{{ $copf->acc_cont_value }}">
                            @if ($errors->has('acc_cont_value')) <p class="text-danger">{{ $errors->first('acc_cont_value') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="acc_cont_value">Status</label>
                        <div class="form-group">
                            <select name="status" id="" class="form-control">
                                <option value="In Review" {{ $copf->status == "In Review" ? 'selected' : '' }}>In Review</option>
                                <option value="Processing" {{ $copf->status == "Processing" ? 'selected' : '' }}>Processing</option>
                                <option value="Dispatch" {{ $copf->status == "Dispatch" ? 'selected' : '' }}>Dispatch</option>
                                <option value="Closed" {{ $copf->status == "Closed" ? 'selected' : '' }}>Closed</option>
                            </select>
                            @if ($errors->has('acc_cont_value')) <p class="text-danger">{{ $errors->first('acc_cont_value') }}</p> @endif
                        </div>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                        <a href="{{route('COPF.index')}}" class="btn btn-sm btn-secondary m-r-5 float-right">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
    </div>
</section>


@endsection
@section('scripts')
<script>

</script>
@endsection

