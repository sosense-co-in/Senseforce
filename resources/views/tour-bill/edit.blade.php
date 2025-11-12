@extends('layouts.master')
@section('title', 'Edit Tour Bill')
@section('style')
    <style>
        .person-group {
            position: relative;
            margin-bottom: 10px;
        }

        .remove-person {
            position: absolute;
            right: -35px;
            top: 0;
        }

        .expense-row td {
            padding: 8px;
        }

        #expenseTable input {
            min-width: 100px;
        }

        .add-row-btn {
            margin-bottom: 15px;
        }

        .approver-signature {
            color: red;
            font-weight: bold;
            font-style: italic;
            text-decoration: underline;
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
                        <h4>Edit Tour Bill</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('tour-bill.index') }}">Tour Bill</a> </li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <div class="page-body">
        @if (Session::has('msg'))
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong>Success!</strong> {{ Session::get('msg') }}.
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="container-fluid">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h5 class="d-inline">Edit Tour Bill</h5>
                    <h3 class="text-center font-semibold text-blue-700">POWER VISION</h3>
                </div>
                <form action="{{ route('tour-bill.update', $tourBill->id) }}" method="POST" id="tourBillForm">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <!-- Updated Form Structure -->
                        <div class="row">
                            <!-- Submission Date -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Submission Date <span class="text-danger">*</span></label>
                                    <input type="date" name="date" class="form-control"
                                        value="{{ old('date', $tourBill->date->format('Y-m-d')) }}" required>
                                    @error('date')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- From Date -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>From Date <span class="text-danger">*</span></label>
                                    <input type="date" name="tour_from_date" class="form-control"
                                        value="{{ old('tour_from_date', $tourBill->tour_from_date->format('Y-m-d')) }}" required>
                                    @error('tour_from_date')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- To Date -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>To Date <span class="text-danger">*</span></label>
                                    <input type="date" name="tour_to_date" class="form-control"
                                        value="{{ old('tour_to_date', $tourBill->tour_to_date->format('Y-m-d')) }}" required>
                                    @error('tour_to_date')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- State -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>State <span class="text-danger">*</span></label>
                                    <input type="text" name="tour_state" class="form-control"
                                        value="{{ old('tour_state', $tourBill->tour_state) }}" required placeholder="Enter State">
                                    @error('tour_state')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- City -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>City <span class="text-danger">*</span></label>
                                    <input type="text" name="tour_city" class="form-control"
                                        value="{{ old('tour_city', $tourBill->tour_city) }}" required placeholder="Enter City">
                                    @error('tour_city')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Location -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Location <span class="text-danger">*</span></label>
                                    <input type="text" name="tour_location" class="form-control"
                                        value="{{ old('tour_location', $tourBill->tour_location) }}" required placeholder="Enter specific location">
                                    @error('tour_location')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- New Company Field -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="company" class="form-control"
                                        value="{{ old('company', $tourBill->company) }}" required placeholder="Enter company name">
                                    @error('company')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Purpose -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Purpose of Visit <span class="text-danger">*</span></label>
                                    <select name="purpose" class="form-control" id="purpose-select" required>
                                        <option value="">Select Purpose</option>
                                        <option value="Preventive Maintenance" {{ old('purpose', $tourBill->purpose) == 'Preventive Maintenance' ? 'selected' : '' }}>Preventive Maintenance</option>
                                        <option value="Installation" {{ old('purpose', $tourBill->purpose) == 'Installation' ? 'selected' : '' }}>Installation</option>
                                        <option value="Break Down" {{ old('purpose', $tourBill->purpose) == 'Break Down' ? 'selected' : '' }}>Break Down</option>
                                        <option value="Other Services" {{ old('purpose', $tourBill->purpose) == 'Other Services' ? 'selected' : '' }}>Other Services</option>
                                    </select>
                                    <div id="other-purpose-container" class="mt-2 {{ old('purpose', $tourBill->purpose) == 'Other Services' ? '' : 'd-none' }}">
                                        <input type="text" name="other_purpose" class="form-control"
                                            value="{{ old('other_purpose', $tourBill->other_purpose) }}"
                                            placeholder="Please specify other purpose">
                                    </div>
                                    @error('purpose')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Co-Engineer Section (Full Width) -->
                            <div class="col-md-12 mt-3">
                                <div class="form-check">
                                    <input type="checkbox" id="include_people" name="include_people" value="1"
                                        {{ $tourBill->include_people ? 'checked' : '' }}>
                                    <label class="form-check-label" for="include_people">Co-Engineer</label>
                                </div>
                                <div id="people-container" class="mt-2 {{ $tourBill->include_people ? '' : 'd-none' }}">
                                    @php
                                        $peopleNames = is_array($tourBill->people_names) ? $tourBill->people_names :
                                                    json_decode($tourBill->people_names, true) ?? [''];
                                    @endphp

                                    @foreach ($peopleNames as $key => $name)
                                        <div class="person-group d-flex align-items-center mb-2">
                                            <input type="text" name="people_names[]" class="form-control"
                                                placeholder="Enter name" value="{{ $name }}"
                                                {{ $tourBill->include_people ? 'required' : '' }}>
                                            @if($key === 0)
                                                <button type="button" class="btn btn-sm btn-secondary ms-2" id="add-person">
                                                    <i class="fa fa-plus"></i> Add Person
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-danger ms-2 remove-person">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                @error('people_names')
                                    <small class="form-text text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="table-responsive">
                            <button type="button" class="btn btn-sm btn-primary add-row-btn" id="add-expense-row">
                                <i class="fa fa-plus"></i> Add Expense Row
                            </button>
                            <table class="table table-bordered" id="expenseTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Ticket</th>
                                        <th>Conveyance</th>
                                        <th>Food</th>
                                        <th>Misc</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $oldRows = old('expense_details', $tourBill->expense_details);
                                        if (empty($oldRows)) {
                                            $oldRows = [
                                                [
                                                    'date' => '',
                                                    'description' => '',
                                                    'ticket' => 0,
                                                    'conveyance' => 0,
                                                    'food' => 0,
                                                    'misc' => 0,
                                                    'total' => 0,
                                                ]
                                            ];
                                        }
                                    @endphp

                                    @foreach ($oldRows as $i => $row)
                                        <tr class="expense-row">
                                            <td><input type="date" name="expense_details[{{ $i }}][date]"
                                                    class="form-control" value="{{ $row['date'] ?? '' }}" required></td>
                                            <td><input type="text" name="expense_details[{{ $i }}][description]"
                                                    class="form-control" value="{{ $row['description'] ?? '' }}" required></td>
                                            <td><input type="number" step="0.01"
                                                    name="expense_details[{{ $i }}][ticket]" class="form-control ticket"
                                                    value="{{ $row['ticket'] ?? 0 }}"></td>
                                            <td><input type="number" step="0.01"
                                                    name="expense_details[{{ $i }}][conveyance]"
                                                    class="form-control conveyance" value="{{ $row['conveyance'] ?? 0 }}">
                                            </td>
                                            <td><input type="number" step="0.01"
                                                    name="expense_details[{{ $i }}][food]" class="form-control food"
                                                    value="{{ $row['food'] ?? 0 }}"></td>
                                            <td><input type="number" step="0.01"
                                                    name="expense_details[{{ $i }}][misc]" class="form-control misc"
                                                    value="{{ $row['misc'] ?? 0 }}"></td>
                                            <td><input type="number" step="0.01"
                                                    name="expense_details[{{ $i }}][total]"
                                                    class="form-control row-total" value="{{ $row['total'] ?? 0 }}" readonly>
                                            </td>
                                            <td>
                                                @if ($i > 0)
                                                    <button type="button" class="btn btn-sm btn-danger remove-row">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-light">
                                        <td colspan="2" class="text-right"><strong>Subtotal</strong></td>
                                        <td><input type="number" step="0.01" name="subtotal_ticket"
                                                class="form-control" id="subtotal-ticket"
                                                value="{{ old('subtotal_ticket', $tourBill->subtotal_ticket ?? 0) }}" readonly></td>
                                        <td><input type="number" step="0.01" name="subtotal_conveyance"
                                                class="form-control" id="subtotal-conveyance"
                                                value="{{ old('subtotal_conveyance', $tourBill->subtotal_conveyance ?? 0) }}" readonly></td>
                                        <td><input type="number" step="0.01" name="subtotal_food"
                                                class="form-control" id="subtotal-food"
                                                value="{{ old('subtotal_food', $tourBill->subtotal_food ?? 0) }}" readonly></td>
                                        <td><input type="number" step="0.01" name="subtotal_misc"
                                                class="form-control" id="subtotal-misc"
                                                value="{{ old('subtotal_misc', $tourBill->subtotal_misc ?? 0) }}" readonly></td>
                                        <td><input type="number" step="0.01" name="subtotal_total"
                                                class="form-control" id="subtotal-total"
                                                value="{{ old('subtotal_total', $tourBill->subtotal_total ?? 0) }}" readonly></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Advance Taken</label>
                                    <input type="number" step="0.01" name="advance" class="form-control"
                                        value="{{ old('advance', $tourBill->advance ?? 0) }}" id="advance-amount">
                                    @error('advance')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Advance Date</label>
                                    <input type="date" name="advance_date" class="form-control"
                                        value="{{ old('advance_date', $tourBill->advance_date ? $tourBill->advance_date->format('Y-m-d') : '') }}">
                                    @error('advance_date')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label id="balance-label">Balance to be Returned/Received</label>
                                    <input type="number" step="0.01" name="balance" class="form-control"
                                        id="balance-amount" value="{{ old('balance', $tourBill->balance ?? 0) }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary" id="submitBtn">Update</button>
                            <a href="{{ route('tour-bill.index') }}" class="btn btn-secondary">Back</a>
                        </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Initialize with default values to prevent null errors
            let subtotals = {
                ticket: 0,
                conveyance: 0,
                food: 0,
                misc: 0,
                total: 0
            };

            // People management
            $('#include_people').change(function() {
                $('#people-container').toggleClass('d-none', !this.checked);
                // Only set required if checked
                $('#people-container input').prop('required', this.checked);
                // Clear all person inputs if unchecked
                if (!this.checked) {
                    $('#people-container input').val('');
                }
            });

            // Add person button
            $('#add-person').click(function() {
                const newGroup = $('.person-group:first').clone();
                newGroup.find('input').val('');
                newGroup.find('button')
                    .removeClass('btn-secondary')
                    .addClass('btn-danger')
                    .html('<i class="fa fa-times"></i>')
                    .removeAttr('id')
                    .addClass('remove-person');
                $('#people-container').append(newGroup);
            });

            // Remove person
            $(document).on('click', '.remove-person', function() {
                if ($('.person-group').length > 1) {
                    $(this).closest('.person-group').remove();
                }
            });

            // Expense row management
            $('#add-expense-row').click(function() {
                const rowCount = $('.expense-row').length;
                const newRow = $('.expense-row:first').clone();

                newRow.find('input').val('');
                newRow.find('.ticket, .conveyance, .food, .misc, .row-total').val(0);

                newRow.find('input').each(function() {
                    const name = $(this).attr('name').replace(/\[\d+\]/, '[' + rowCount + ']');
                    $(this).attr('name', name);
                });

                newRow.find('td:last').html(
                    '<button type="button" class="btn btn-sm btn-danger remove-row"><i class="fa fa-trash"></i></button>'
                );
                $('#expenseTable tbody').append(newRow);
            });

            // Remove expense row
            $(document).on('click', '.remove-row', function() {
                if ($('.expense-row').length > 1) {
                    $(this).closest('tr').remove();
                    updateSubtotals();
                }
            });

            // Expense calculations
            $(document).on('input', '.ticket, .conveyance, .food, .misc', function() {
                const row = $(this).closest('.expense-row');
                if (row.length) {
                    calculateRowTotal(row);
                    updateSubtotals();
                }
            });

            function calculateRowTotal(row) {
                const ticket = parseFloat(row.find('.ticket').val()) || 0;
                const conveyance = parseFloat(row.find('.conveyance').val()) || 0;
                const food = parseFloat(row.find('.food').val()) || 0;
                const misc = parseFloat(row.find('.misc').val()) || 0;
                const total = ticket + conveyance + food + misc;
                row.find('.row-total').val(total.toFixed(2));
            }

            function updateBalanceLabel(balance) {
                const balanceLabel = $('#balance-label');
                if (!balanceLabel.length) return;

                if (balance > 0) {
                    balanceLabel.text('Value to be Returned');
                } else if (balance < 0) {
                    balanceLabel.text('Value to be Received');
                    $('#balance-amount').val(Math.abs(balance).toFixed(2));
                } else {
                    balanceLabel.text('Balance to be Returned/Received');
                }
            }

            function updateSubtotals() {
                subtotals = {
                    ticket: 0,
                    conveyance: 0,
                    food: 0,
                    misc: 0,
                    total: 0
                };

                $('.expense-row').each(function() {
                    subtotals.ticket += parseFloat($(this).find('.ticket').val()) || 0;
                    subtotals.conveyance += parseFloat($(this).find('.conveyance').val()) || 0;
                    subtotals.food += parseFloat($(this).find('.food').val()) || 0;
                    subtotals.misc += parseFloat($(this).find('.misc').val()) || 0;
                    subtotals.total += parseFloat($(this).find('.row-total').val()) || 0;
                });

                $('#subtotal-ticket').val(subtotals.ticket.toFixed(2));
                $('#subtotal-conveyance').val(subtotals.conveyance.toFixed(2));
                $('#subtotal-food').val(subtotals.food.toFixed(2));
                $('#subtotal-misc').val(subtotals.misc.toFixed(2));
                $('#subtotal-total').val(subtotals.total.toFixed(2));

                const advance = parseFloat($('#advance-amount').val()) || 0;
                const balance = advance - subtotals.total;

                updateBalanceLabel(balance);
                $('#balance-amount').val(Math.abs(balance).toFixed(2));
            }

            $('#advance-amount').on('input', updateSubtotals);

            // Initialize calculations with existing values
            $('.expense-row').each(function() {
                calculateRowTotal($(this));
            });
            updateSubtotals();

            // Form submission with better error handling
            $('#tourBillForm').on('submit', function(e) {
                let hasData = false;
                $('.expense-row').each(function() {
                    const date = $(this).find('input[name*="[date]"]').val();
                    const description = $(this).find('input[name*="[description]"]').val();
                    if (date || description) {
                        hasData = true;
                        return false;
                    }
                });

                if (!hasData) {
                    e.preventDefault();
                    alert('Please enter at least one expense entry');
                    return false;
                }

                const fromDate = new Date($('input[name="tour_from_date"]').val());
                const toDate = new Date($('input[name="tour_to_date"]').val());

                // if (fromDate > toDate) {
                //     e.preventDefault();
                //     alert('From Date cannot be after To Date');
                //     return false;
                // }

                $('#submitBtn').prop('disabled', true).html(
                    '<i class="fa fa-spinner fa-spin"></i> Processing...');
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const purposeSelect = document.getElementById('purpose-select');
            const otherPurposeContainer = document.getElementById('other-purpose-container');
            const otherPurposeInput = otherPurposeContainer.querySelector('input');

            purposeSelect.addEventListener('change', function() {
                if (this.value === 'Other Services') {
                    otherPurposeContainer.classList.remove('d-none');
                    otherPurposeInput.required = true;
                } else {
                    otherPurposeContainer.classList.add('d-none');
                    otherPurposeInput.required = false;
                }
            });

            // Initialize based on current value
            if (purposeSelect.value === 'Other Services') {
                otherPurposeContainer.classList.remove('d-none');
                otherPurposeInput.required = true;
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const approvedBySelect = document.getElementById('approved_by');
            const signatureContainer = document.getElementById('signature_container');

            approvedBySelect.addEventListener('change', function() {
                const selectedValue = this.value;
                let signatureHtml = '';

                if (selectedValue === 'HR') {
                    signatureHtml = `
                        <div class="signature-display" style="color: red; font-family: 'Brush Script MT', cursive; font-size: 1.2em;">
                            {{ $hrUser->name ?? 'HR Department' }}
                        </div>
                        <input type="hidden" name="signature" value="{{ $hrUser->name ?? 'HR Department' }}">
                    `;
                } else if (selectedValue === 'CEO') {
                    signatureHtml = `
                        <div class="signature-display" style="color: red; font-family: 'Brush Script MT', cursive; font-size: 1.2em;">
                            {{ $adminUser->name ?? 'CEO Office' }}
                        </div>
                        <input type="hidden" name="signature" value="{{ $adminUser->name ?? 'CEO Office' }}">
                    `;
                } else if (selectedValue === 'OTHER') {
                    signatureHtml = `
                        <input type="text" name="signature" class="form-control signature-input"
                               value="{{ old('signature', $tourBill->signature) }}"
                               style="color: red; font-family: 'Brush Script MT', cursive;">
                    `;
                } else {
                    signatureHtml = `
                        <input type="text" name="signature" class="form-control"
                               value="{{ old('signature', $tourBill->signature) }}">
                    `;
                }

                signatureContainer.innerHTML = signatureHtml;
            });

            // Trigger change on load if there's a value
            if (approvedBySelect.value) {
                approvedBySelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
@endsection
