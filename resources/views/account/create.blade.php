@extends('layouts.master')
@section('title', 'Account')
@section('style')
<style>
    .disabled-field {
        background-color: #f5f5f5;
        cursor: not-allowed;
    }
    #nameExistsModal {
        background-color: rgba(0,0,0,0.5);
    }
    .loading-spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(0,0,0,.1);
        border-radius: 50%;
        border-top-color: #3498db;
        animation: spin 1s ease-in-out infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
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
                    <h4>New Account</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('account.index')}}">Accounts</a> </li>
                    <li class="breadcrumb-item"><a href="#">New Account</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<div class="page-body">
    <div class="container-fluid">
        <form action="{{route('account.store')}}" method="post" id="accountForm">
            @csrf
            <div class="card mb-2">
                <div class="card-body text-dark">
                    <h6><b>Account Information</b></h6><br>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">Account Name <span class="text-danger">*</span></label>
                                <input type="text" placeholder="Account Name" name="name" class="form-control" id="name" value="{{ old('name') }}" autofocus required>
                                <div class="d-flex align-items-center mt-1">
                                    <span id="name-exists-error" class="text-danger" style="display:none;">
                                        This account name already exists. Please choose another.
                                    </span>
                                    <div id="nameLoading" class="loading-spinner ml-2"></div>
                                </div>
                                @if ($errors->has('name'))
                                    <p class="text-danger">{{ $errors->first('name') }}</p>
                                @endif
                            </div>
                        </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="customer_code">Customer Code</label>
                            <input type="text" class="form-control" id="customer_code" name="customer_code" value="" readonly>
                            <small class="text-muted">Auto-generated</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" placeholder="Phone Number" name="phone" class="form-control" id="phone" value="{{old('phone')}}">

                            @if ($errors->has('phone'))
                            <p class="text-danger">{{ $errors->first('phone') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fax_no">Fax No.</label>
                            <input type="text" placeholder="Fax No." name="fax_no" class="form-control" id="fax_no" value="{{old('fax_no')}}">

                            @if ($errors->has('fax_no'))
                                <p class="text-danger">{{ $errors->first('fax_no') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="email">Email Id</label>
                            <input type="text" placeholder="Email Id" name="email" class="form-control" id="email" value="{{old('email')}}">

                            @if ($errors->has('email'))
                                <p class="text-danger">{{ $errors->first('email') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="website">Website</label>
                            <input type="text" placeholder="Website" name="website" class="form-control" id="website" value="{{old('website')}}">
                            <label for="website" class="text-warning">eg. https://www.abc.com</label>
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
                                <option value="Analyst">Analyst</option>
                                <option value="Competitor">Competitor</option>
                                <option value="Customer">Customer</option>
                                <option value="Investor">Investor</option>
                                <option value="Partner">Partner</option>
                                <option value="Prospect">Prospect</option>
                                <option value="Reseller">Reseller</option>
                                <option value="Integrator">Integrator</option>
                                <option value="Other">Other</option>
                            </select>
                            @if ($errors->has('type'))
                                <p class="text-danger">{{ $errors->first('type') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="industry">Industry</label>
                            <input type="text" placeholder="Industry" name="industry" class="form-control" id="industry" value="{{old('industry')}}">

                            @if ($errors->has('industry'))
                                <p class="text-danger">{{ $errors->first('industry') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="employees">Employees</label>
                            <input type="text" placeholder="No of Employees" name="employees" class="form-control" id="employees" value="{{old('employees')}}">

                            @if ($errors->has('employees'))
                                <p class="text-danger">{{ $errors->first('employees') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="sales_turnover">Sales Turnover</label>
                            <input type="text" placeholder="Sales Turnover" name="sales_turnover" class="form-control" id="sales_turnover" value="{{old('sales_turnover')}}">

                            @if ($errors->has('sales_turnover'))
                                <p class="text-danger">{{ $errors->first('sales_turnover') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="desc">Description</label>
                            <textarea id="desc" class="form-control" name="desc" rows="3">{{ old('desc') }}</textarea>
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
                                    <textarea id="ship_addr" class="form-control" name="ship_addr" rows="3">{{ old('ship_addr') }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="ship_city">Shipping City</label>
                                    <input type="text" placeholder="Shipping City" name="ship_city" class="form-control" id="ship_city" value="{{old('ship_city')}}">
                                    @if ($errors->has('ship_city'))
                                        <p class="text-danger">{{ $errors->first('ship_city') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="ship_state">Shipping State</label>
                                    <input type="text" placeholder="Shipping State" name="ship_state" class="form-control" id="ship_state" value="{{old('ship_state')}}">
                                    @if ($errors->has('ship_state'))
                                        <p class="text-danger">{{ $errors->first('ship_state') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="ship_country">Shipping Country</label>
                                    <input type="text" placeholder="Shipping Country" name="ship_country" class="form-control" id="ship_country" value="{{old('ship_country')}}">
                                    @if ($errors->has('ship_country'))
                                        <p class="text-danger">{{ $errors->first('ship_country') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="ship_zip">Shipping Zip/Postal Code</label>
                                    <input type="text" placeholder="Shipping Zip" name="ship_zip" class="form-control" id="ship_zip" value="{{old('ship_zip')}}">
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
                                    <textarea id="bill_addr" class="form-control" name="bill_addr" rows="3">{{ old('bill_addr') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="bill_city">Billing City</label>
                                    <input type="text" placeholder="Billing City" name="bill_city" class="form-control" id="bill_city" value="{{old('bill_city')}}">
                                    @if ($errors->has('bill_city'))
                                        <p class="text-danger">{{ $errors->first('bill_city') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="bill_state">Billing State</label>
                                    <input type="text" placeholder="Billing State" name="bill_state" class="form-control" id="bill_state" value="{{old('bill_state')}}">
                                    @if ($errors->has('bill_state'))
                                        <p class="text-danger">{{ $errors->first('bill_state') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="bill_country">Billing Country</label>
                                    <input type="text" placeholder="Billing Country" name="bill_country" class="form-control" id="bill_country" value="{{old('bill_country')}}">
                                    @if ($errors->has('bill_country'))
                                        <p class="text-danger">{{ $errors->first('bill_country') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="bill_zip">Billing Zip/Postal Code</label>
                                    <input type="text" placeholder="Billing Zip" name="bill_zip" class="form-control" id="bill_zip" value="{{old('bill_zip')}}">
                                    @if ($errors->has('bill_zip'))
                                        <p class="text-danger">{{ $errors->first('bill_zip') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                    <a href="{{ route('account.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                </div>
            </div>
        </div>
    </form>
    </div>
</div>

<!-- Modal for duplicate name -->
<div class="modal fade" id="nameExistsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Duplicate Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>An account with this name already exists. Please choose a different name.</p>
            </div>
            <div class="modal-footer">
                <button type="button" id="closeNameExistsModal" class="btn btn-primary">OK</button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
 <script>
    // Cache DOM elements
    const nameInput = document.getElementById('name');
    const cityInput = document.getElementById('ship_city');
    const customerCodeInput = document.getElementById('customer_code');
    const nameError = document.getElementById('name-exists-error');
    const submitBtn = document.getElementById('submitBtn');
    const nameLoading = document.getElementById('nameLoading');
    const modal = document.getElementById('nameExistsModal');
    const closeModalBtn = document.getElementById('closeNameExistsModal');
    const accountForm = document.getElementById('accountForm');

    // Debounce function
    function debounce(func, wait) {
        let timeout;
        return function() {
            const context = this;
            const args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    // Generate customer code
    function generateCustomerCode() {
        let name = nameInput.value || '';
        let city = cityInput.value || '';
        let namePrefix = name.replace(/\s+/g, '').toUpperCase().substring(0,3);
        let cityPrefix = city.replace(/\s+/g, '').toUpperCase().substring(0,3);
        let serial = 'XXX';
        
        if(namePrefix.length === 3 && cityPrefix.length === 3) {
            customerCodeInput.value = namePrefix + '/' + cityPrefix + '/' + serial;
        } else {
            customerCodeInput.value = '';
        }
    }

    // Disable all form fields except name
    function disableFormFields(disable) {
        const elements = accountForm.querySelectorAll('input, select, textarea, button');
        
        elements.forEach(element => {
            if (element.id !== 'name' && element.type !== 'hidden') {
                if (disable) {
                    element.setAttribute('disabled', 'disabled');
                    element.classList.add('disabled-field');
                } else {
                    element.removeAttribute('disabled');
                    element.classList.remove('disabled-field');
                }
            }
        });
    }

    // Show/hide modal
    function toggleModal(show) {
        if (show) {
            $(modal).modal('show');
        } else {
            $(modal).modal('hide');
        }
    }

    // Check for duplicate name
    function checkNameDuplicate() {
        const name = nameInput.value.trim();
        
        if (name.length === 0) {
            nameError.style.display = 'none';
            nameLoading.style.display = 'none';
            disableFormFields(false);
            submitBtn.disabled = false;
            toggleModal(false);
            return;
        }

        nameLoading.style.display = 'inline-block';
        
        fetch('/account/check-name-exists?name=' + encodeURIComponent(name))
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                nameLoading.style.display = 'none';
                
                if (data.exists) {
                    nameError.style.display = 'block';
                    disableFormFields(true);
                    submitBtn.disabled = true;
                    toggleModal(true);
                } else {
                    nameError.style.display = 'none';
                    disableFormFields(false);
                    submitBtn.disabled = false;
                    toggleModal(false);
                }
            })
            .catch(error => {
                console.error('Error checking name:', error);
                nameLoading.style.display = 'none';
                nameError.style.display = 'none';
                disableFormFields(false);
                submitBtn.disabled = false;
                toggleModal(false);
            });
    }

    // Event listeners with debouncing
    nameInput.addEventListener('input', debounce(function() {
        generateCustomerCode();
        checkNameDuplicate();
    }, 300));
    
    cityInput.addEventListener('input', debounce(generateCustomerCode, 300));
    
    closeModalBtn.addEventListener('click', function() {
        toggleModal(false);
    });

    // Form submission handler
    accountForm.addEventListener('submit', function(e) {
        if (submitBtn.disabled) {
            e.preventDefault();
            toggleModal(true);
        }
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        generateCustomerCode();
        checkNameDuplicate();
        
        // Set old values if form was previously submitted with errors
        @if(old('name'))
            nameInput.dispatchEvent(new Event('input'));
        @endif
    });
</script>
@endsection
@endsection