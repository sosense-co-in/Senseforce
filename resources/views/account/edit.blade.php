@extends('layouts.master')
@section('title', 'Account')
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
                    <h4 class="test">Account</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('account.index')}}">Account</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<div class="page-body">
    <div class="container-fluid">
        <form action="{{route('account.update',$account->id)}}" method="post">
        @method('PUT')        @csrf
        <div class="card mb-2">
            <div class="card-body text-dark">
                <h6><b>Account Information</b></h6><br>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name">Account Name</label>
                            <span class="text-danger">*</span>
                            <input type="text" placeholder="Account Name" name="name" class="form-control" id="name" value="{{ $account->name }}">
                            @if ($errors->has('name'))
                                <p class="text-danger">{{ $errors->first('name') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="customer_code">Customer Code</label>
                            <input type="text" class="form-control" id="customer_code" value="{{ $account->customer_code }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" placeholder="Phone Number" name="phone" class="form-control" id="phone" value="{{ $account->phone }}">

                            @if ($errors->has('phone'))
                            <p class="text-danger">{{ $errors->first('phone') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fax_no">Fax No.</label>
                            <input type="text" placeholder="Fax No." name="fax_no" class="form-control" id="fax_no" value="{{ $account->fax_no }}">

                            @if ($errors->has('fax_no'))
                                <p class="text-danger">{{ $errors->first('fax_no') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="email">Email Id</label>
                            <input type="text" placeholder="Email Id" name="email" class="form-control" id="email" value="{{ $account->email }}">

                            @if ($errors->has('email'))
                                <p class="text-danger">{{ $errors->first('email') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="website">Website</label>
                            <input type="text" placeholder="Website" name="website" class="form-control" id="website" value="{{ $account->website }}">

                            @if ($errors->has('website'))
                                <p class="text-danger">{{ $errors->first('website') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="type">Type</label>
                            <select id="type" class="form-control" name="type">
                                <option value="">--none--</option>
                                <option value="Analyst" {{($account->type == 'Analyst')?'selected':''}}>Analyst</option>
                                <option value="Competitor" {{($account->type == 'Competitor')?'selected':''}}>Competitor</option>
                                <option value="Customer" {{($account->type == 'Customer')?'selected':''}}>Customer</option>
                                <option value="Investor" {{($account->type == 'Investor')?'selected':''}}>Investor</option>
                                <option value="Partner" {{($account->type == 'Partner')?'selected':''}}>Partner</option>
                                <option value="Prospect" {{($account->type == 'Prospect')?'selected':''}}>Prospect</option>
                                <option value="Reseller" {{($account->type == 'Reseller')?'selected':''}}>Reseller</option>
                                <option value="Integrator" {{($account->type == 'Integrator')?'selected':''}}>Integrator</option>
                                <option value="Other" {{($account->type == 'Other')?'selected':''}}>Other</option>
                            </select>
                            @if ($errors->has('type'))
                                <p class="text-danger">{{ $errors->first('type') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="industry">Industry</label>
                            <input type="text" placeholder="Industry" name="industry" class="form-control" id="industry" value="{{ $account->industry }}">

                            @if ($errors->has('industry'))
                                <p class="text-danger">{{ $errors->first('industry') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="employees">Employees</label>
                            {{-- <span class="text-danger">*</span> --}}
                            <input type="text" placeholder="No of Employees" name="employees" class="form-control" id="role" value="{{ $account->no_of_emp }}">

                            @if ($errors->has('employees'))
                                <p class="text-danger">{{ $errors->first('employees') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="sales_turnover">Sales Turnover</label>
                            {{-- <span class="text-danger">*</span> --}}
                            <input type="text" placeholder="Sales Turnover" name="sales_turnover" class="form-control" id="role" value="{{ $account->sales_turnover }}">

                            @if ($errors->has('sales_turnover'))
                                <p class="text-danger">{{ $errors->first('sales_turnover') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="desc">Description</label>
                            <textarea id="desc" class="form-control" name="desc" rows="3">{{ $account->desc }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h6><b>Address Information</b></h6>
                <div class="row">
                    <div class="col-sm-6 mt-2 p-4">
                        <h6>Shipping Address</h6><hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="ship_addr">Shipping Street</label>
                                    <textarea id="ship_addr" class="form-control" name="ship_addr" rows="3">{{ $account->ship_addr  }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="ship_city">Shipping City</label>
                                    <input type="text" placeholder="Shipping City" name="ship_city" class="form-control" id="ship_city" value="{{ $account->ship_city  }}">
                                    @if ($errors->has('ship_city'))
                                        <p class="text-danger">{{ $errors->first('ship_city') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="ship_state">Shipping State</label>
                                    <input type="text" placeholder="Shipping State" name="ship_state" class="form-control" id="ship_state" value="{{ $account->ship_state }}">
                                    @if ($errors->has('ship_state'))
                                        <p class="text-danger">{{ $errors->first('ship_state') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="ship_country">Shipping Country</label>
                                    <input type="text" placeholder="Shipping Country" name="ship_country" class="form-control" id="ship_country" value="{{ $account->ship_country }}">
                                    @if ($errors->has('ship_country'))
                                        <p class="text-danger">{{ $errors->first('ship_country') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="ship_zip">Shipping Zip/Postal Code</label>
                                    <input type="text" placeholder="Shipping Zip" name="ship_zip" class="form-control" id="ship_zip" value="{{ $account->ship_zip }}">
                                    @if ($errors->has('ship_zip'))
                                        <p class="text-danger">{{ $errors->first('ship_zip') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 mt-2 p-4">
                        <h6>Billing Address</h6><hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="bill_addr">Billing Street</label>
                                    <textarea id="bill_addr" class="form-control" name="bill_addr" rows="3">{{ $account->bill_addr }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="bill_city">Billing City</label>
                                    <input type="text" placeholder="Billing City" name="bill_city" class="form-control" id="bill_city" value="{{ $account->bill_city }}">
                                    @if ($errors->has('bill_city'))
                                        <p class="text-danger">{{ $errors->first('bill_city') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="bill_state">Biiling State</label>
                                    <input type="text" placeholder="Biiling State" name="bill_state" class="form-control" id="bill_state" value="{{ $account->bill_state }}">
                                    @if ($errors->has('bill_state'))
                                        <p class="text-danger">{{ $errors->first('bill_state') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="bill_country">Billing Country</label>
                                    <input type="text" placeholder="Billing Country" name="bill_country" class="form-control" id="bill_country" value="{{ $account->bill_country }}">
                                    @if ($errors->has('bill_country'))
                                        <p class="text-danger">{{ $errors->first('bill_country') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="bill_zip">Billing Zip/Postal Code</label>
                                    <input type="text" placeholder="Billing Zip" name="bill_zip" class="form-control" id="bill_zip" value="{{ $account->bill_zip }}">
                                    @if ($errors->has('bill_zip'))
                                        <p class="text-danger">{{ $errors->first('bill_zip') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                    <a href="{{ route('account.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                </div>
            </div>
        </div>

        </form>
    </div>
</div>

@section('scripts')
    <script>
    </script>

@endsection
@endsection
