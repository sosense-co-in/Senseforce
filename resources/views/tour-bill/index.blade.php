@extends('layouts.master')
@section('title', 'Tour Bills')
@section('style')
    <style>
        /* Summary Cards */
        .summary-card {
            border-radius: 10px;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .summary-card .card-body {
            padding: 1.25rem;
        }

        .bg-light-primary {
            background-color: rgba(41, 98, 255, 0.1) !important;
        }

        .bg-light-success {
            background-color: rgba(0, 200, 83, 0.1) !important;
        }

        .bg-light-warning {
            background-color: rgba(255, 171, 0, 0.1) !important;
        }

        .bg-light-danger {
            background-color: rgba(255, 54, 54, 0.1) !important;
        }

        /* Table Styles */
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
            cursor: pointer;
        }

        .table td,
        .table th {
            vertical-align: middle;
            padding: 12px 15px;
        }

        /* Badge styles */
        .badge {
            border-radius: 10px;
            padding: 7px 0px;
            font-weight: 500;
            font-size: 0.85rem;
        }

        .badge-success {
            background-color: #009b2444 !important;
            width: 100px;
            color: #009236 !important;
            text-align: center;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', 'Geneva', 'Verdana', 'sans-serif';
        }

        .badge-alert {
            background-color: #9b00746e !important;
            width: 100px;
            color: #501340 !important;
            text-align: center;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', 'Geneva', 'Verdana', 'sans-serif';
        }

        .badge-danger {
            background-color: #e49c9ca4 !important;
            width: 100px;
            color: #f70101 !important;
            text-align: center;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', 'Geneva', 'Verdana', 'sans-serif';
        }

        .badge-yellow {
            background-color: #ffc10752 !important;
            width: 100px;
            color: #cc0000 !important;
            text-align: center;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', 'Geneva', 'Verdana', 'sans-serif';
            border-radius: 10px;
            border-color: black;
        }

        .badge-secondary {
            background-color: #dcd8ff !important;
            width: 100px;
            text-align: center;
            color: #1f00ceab !important;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', 'Geneva', 'Verdana', 'sans-serif';
        }



        .date-input-group {
            display: flex;
            align-items: center;
        }

        .date-input-group .input-group-text {
            border-radius: 0;
        }

        /* Verification modal styles */
        .verification-buttons {
            display: flex;
            justify-content: flex-start;
            gap: 10px;
        }

        .verification-buttons .btn-group-toggle {
            display: flex;
            gap: 10px;
        }

        .verification-buttons .btn {
            min-width: 140px;
            margin: 0;
            font-weight: 600;
            transition: all 0.3s;
        }

        .verification-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .verification-buttons .btn.active {
            transform: scale(1.05);
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.2);
        }

        /* Modal styles */
        .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-header {
            border-bottom: none;
            padding: 1.25rem 1.5rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: none;
            padding: 1rem 1.5rem;
        }

        .action-buttons {
            margin-bottom: 15px;
        }

        .balance-badge,
        .verification {
            min-width: 90px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
        }

        .balance-badge i {
            font-size: 14px;
            margin-right: 4px;
        }

        /* Table styles */
        .table td {
            max-width: 150px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .col-md-3 {
            -webkit-box-flex: 0;
            -ms-flex: 0 0 25%;
            flex: 0 0 16%;
            max-width: 25%;
        }

        .filter-btn {
            padding-bottom: 18px;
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
                        <h4 class="test">Tour Bills</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('tour-bill.index') }}">Tour Bills</a></li>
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

        <div class="container-fluid">
            <!-- Summary Cards -->
            <div class="row mb-4" style="justify-content: space-around">
                <div class="col-md-3">
                    <div class="card summary-card bg-light-primary">
                        <div class="card-body">
                            <h6 class="text-muted">Total Bills</h6>
                            <h3 class="mb-0">{{ $tourBills->total() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card summary-card bg-light-success">
                        <div class="card-body">
                            <h6 class="text-muted">Settled</h6>
                            <h3 class="mb-0">{{ $tourBills->where('verification_status', 'settled')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card summary-card bg-light-warning">
                        <div class="card-body">
                            <h6 class="text-muted">Pending</h6>
                            <h3 class="mb-0">{{ $tourBills->where('verification_status', 'in_process')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card summary-card bg-light-danger">
                        <div class="card-body">
                            <h6 class="text-muted">Rejected</h6>
                            <h3 class="mb-0">{{ $tourBills->where('verification_status', 'not_valid')->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Card -->
            <div class="card filter-card mb-3">
                <div class="card-body">
                    <form id="filterForm" method="GET" action="{{ route('tour-bill.index') }}">
                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-user"></i> Employee</label>
                                    <select class="form-control" name="employee_id">
                                        <option value="">All Employees</option>
                                        @foreach (\App\User::whereHas('employee')->get() as $user)
                                            <option value="{{ $user->id }}"
                                                {{ request('employee_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->first_name }} {{ $user->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-filter"></i> Status</label>
                                    <select class="form-control" name="status">
                                        <option value="">All Statuses</option>
                                        <option value="pending" {{ request('status') == 'in_process' ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="settled" {{ request('status') == 'settled' ? 'selected' : '' }}>
                                            Settled</option>
                                        <option value="in_process"
                                            {{ request('status') == 'in_process' ? 'selected' : '' }}>In Process</option>
                                        <option value="not_valid" {{ request('status') == 'not_valid' ? 'selected' : '' }}>
                                            Not Valid</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar"></i> From Date</label>
                                    <input type="date" class="form-control" name="date_from"
                                        value="{{ request('date_from') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar"></i> To Date</label>
                                    <input type="date" class="form-control" name="date_to"
                                        value="{{ request('date_to') }}">
                                </div>
                            </div>

                            <div class="col-md-3 d-flex align-items-end filter-btn">
                                <button type="submit" class="btn btn-primary "><i
                                        class="fas fa-filter"></i>Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="d-inline badge badge-dark text-light">. Tour Bills List <span
                            class="badge badge-dark text-light">..
                            {{ $tourBills->count() }} .</span></h5>

                    <div class="float-right">
                        <a href="{{ route('tour-bill.create') }}" class="btn btn-info btn-sm">Add New</a>
                        <button class="btn btn-success btn-sm ml-1" data-toggle="modal" data-target="#exportModal">
                            <i class="fa fa-file-excel"></i> Export
                        </button>
                    </div>
                </div>



                <div class="card-body">
                    <div class="action-buttons">
                        <button id="edit-selected" class="btn btn-primary btn-sm">Edit Selected</button>
                        <button id="delete-selected" class="btn btn-danger btn-sm">Delete Selected</button>
                        @hasanyrole('Admin|HR')
                            <button id="verifyBill-selected" class="btn btn-success btn-sm">Verify Selected</button>
                        @endhasanyrole
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="tourBillsTable">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select-all"></th>
                                    <th>Sr. No.</th>
                                    <th>Created By</th>
                                    <th>Date</th>
                                    <th>Location</th>
                                    <th>From Date</th>
                                    <th>To Date</th>
                                    <th>Total Amount</th>
                                    <th>Advance</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tourBills as $key => $bill)
                                    <tr>
                                        <td><input type="checkbox" class="row-checkbox" value="{{ $bill->id }}">
                                        </td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('tour-bill.show', $bill->id) }}">
                                                {{ $bill->user ? $bill->user->first_name . ' ' . $bill->user->last_name : 'N/A' }}
                                            </a>
                                        </td>
                                        <td>{{ date('d-m-Y', strtotime($bill->date)) }}</td>
                                        <td>{{ $bill->tour_location }}, {{ $bill->tour_city }}</td>
                                        <td>{{ date('d-m-Y', strtotime($bill->tour_from_date)) }}</td>
                                        <td>{{ date('d-m-Y', strtotime($bill->tour_to_date)) }}</td>
                                        <td>{{ number_format($bill->subtotal_total, 2) }}</td>
                                        <td class="advance-column">{{ number_format($bill->advance, 2) }}</td>
                                        <td>
                                            @if ($bill->verification_status === 'settled')
                                                <span class="badge badge-success balance-badge">
                                                    <i class="fas fa-check-circle mr-1"></i>
                                                    {{ number_format(abs($bill->balance), 2) }}
                                                </span>
                                            @elseif ($bill->verification_status === 'in_process')
                                                <span class="badge badge-warning balance-badge">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    {{ number_format(abs($bill->balance), 2) }}
                                                </span>
                                            @elseif ($bill->verification_status === 'not_valid')
                                                <span class="badge badge-danger balance-badge">
                                                    <i class="fas fa-times-circle mr-1"></i>
                                                    {{ number_format(abs($bill->balance), 2) }}
                                                </span>
                                            @else
                                                <span>{{ number_format(abs($bill->balance), 2) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($bill->verification_status === 'settled')
                                                <span class="verification badge badge-success">Settled</span>
                                            @elseif ($bill->verification_status === 'in_process')
                                                <span class="verification badge badge-info">In Process</span>
                                            @elseif ($bill->verification_status === 'not_valid')
                                                <span class="verification badge badge-danger">Not Valid</span>
                                            @else
                                                <span class="verification badge badge-warning">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $tourBills->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1" role="dialog" aria-labelledby="exportModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="exportModalLabel">Export Tour Bills</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('tour-bill.export') }}" method="POST" id="exportForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="export_type">Export Type</label>
                            <select class="form-control" name="export_type" id="export_type" required>
                                <option value="all">All Records</option>
                                <option value="date_range">Date Range</option>
                            </select>
                        </div>
                        <div class="form-group" id="date_range_fields" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" class="form-control" name="start_date" id="start_date">
                                </div>
                                <div class="col-md-6">
                                    <label for="end_date">End Date</label>
                                    <input type="date" class="form-control" name="end_date" id="end_date">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="file_type">File Type</label>
                            <select class="form-control" name="file_type" id="file_type" required>
                                <option value="xlsx">Excel (.xlsx)</option>
                                <option value="csv">CSV (.csv)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Export</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Verify Bill Modal -->
    <div class="modal fade" id="verifyBillModal" tabindex="-1" role="dialog" aria-labelledby="verifyBillModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="verifyBillModalLabel">Verify Tour Bill</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="verifyBillForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Select Verification Status</label>
                            <div class="verification-buttons">
                                <div class="btn-group-toggle" data-toggle="buttons">
                                    <label class="btn btn-outline-success">
                                        <input type="radio" name="verification_status" value="settled" required>
                                        &#9989;Verify
                                    </label>
                                    <label class="btn btn-outline-info">
                                        <input type="radio" name="verification_status" value="in_process" required>
                                        &hellip;Check
                                    </label>
                                    <label class="btn btn-outline-danger">
                                        <input type="radio" name="verification_status" value="not_valid" required>
                                        &#10060;Reject
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Handle select all checkbox
            $('#select-all').change(function() {
                $('.row-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Handle individual checkboxes
            $('.row-checkbox').change(function() {
                if (!$(this).prop('checked')) {
                    $('#select-all').prop('checked', false);
                }
            });

            // Handle edit selected
            $('#edit-selected').click(function() {
                const selectedIds = $('.row-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                if (selectedIds.length === 0) {
                    alert('Please select at least one tour bill to edit');
                    return;
                }

                if (selectedIds.length === 1) {
                    window.location.href = '/tour-bill/' + selectedIds[0] + '/edit';
                } else {
                    alert('Please select only one tour bill to edit');
                }
            });

            // Handle verify bill selected
            $('#verifyBill-selected').click(function() {
                const selectedIds = $('.row-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                if (selectedIds.length === 0) {
                    alert('Please select at least one tour bill to verify');
                    return;
                }

                $('#verifyBillModal').modal('show');
            });

            // Handle form submission
            $('#verifyBillForm').submit(function(e) {
                e.preventDefault();
                const selectedIds = $('.row-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();
                const status = $('input[name="verification_status"]:checked').val();

                if (!status) {
                    alert('Please select a verification status');
                    return;
                }

                let completedRequests = 0;
                const totalRequests = selectedIds.length;

                selectedIds.forEach(function(id) {
                    $.ajax({
                        url: '/tour-bill/' + id + '/verify',
                        type: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            status: status
                        },
                        success: function(response) {
                            // Update verification status badge
                            const row = $('.row-checkbox[value="' + id + '"]').closest(
                                'tr');
                            const statusCell = row.find('td:nth-last-child(1)');
                            let badgeClass = '';
                            let statusText = '';

                            switch (status) {
                                case 'settled':
                                    badgeClass = 'badge-success';
                                    statusText = 'Settled';
                                    break;
                                case 'in_process':
                                    badgeClass = 'badge-info';
                                    statusText = 'In Process';
                                    break;
                                case 'not_valid':
                                    badgeClass = 'badge-danger';
                                    statusText = 'Not Valid';
                                    break;
                            }

                            statusCell.html('<span class="badge ' + badgeClass + '">' +
                                statusText + '</span>');

                            completedRequests++;
                            if (completedRequests === totalRequests) {
                                // Show success message
                                const alertHtml =
                                    '<div class="alert alert-success alert-dismissible fade show">' +
                                    '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                    '<strong>Success!</strong> Verification status updated successfully.' +
                                    '</div>';
                                $('.page-body').prepend(alertHtml);

                                // Auto-hide success message after 3 seconds
                                setTimeout(function() {
                                    $('.alert-success').fadeOut('slow',
                                        function() {
                                            $(this).remove();
                                        });
                                }, 5000);

                                // Close modal
                                $('#verifyBillModal').modal('hide');

                                // Reset form
                                $('#verifyBillForm')[0].reset();
                                $('.row-checkbox').prop('checked', false);
                                $('#select-all').prop('checked', false);

                                // Reload page
                                location.reload();
                            }
                        },
                        error: function(xhr) {
                            const errorMessage = xhr.responseJSON && xhr.responseJSON
                                .message ?
                                xhr.responseJSON.message :
                                'An error occurred while updating the verification status';

                            const alertHtml =
                                '<div class="alert alert-danger alert-dismissible fade show">' +
                                '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                '<strong>Error!</strong> ' + errorMessage +
                                '</div>';
                            $('.page-body').prepend(alertHtml);
                        }
                    });
                });
            });

            // Handle delete selected
            $('#delete-selected').click(function() {
                const selectedIds = $('.row-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                if (selectedIds.length === 0) {
                    alert('Please select at least one tour bill to delete');
                    return;
                }

                if (confirm('Are you sure you want to delete the selected tour bills?')) {
                    selectedIds.forEach(function(id) {
                        $.ajax({
                            url: '/tour-bill/' + id,
                            type: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function() {
                                location.reload();
                            }
                        });
                    });
                }
            });

            // Show/hide date range fields based on export type
            $('#export_type').change(function() {
                if ($(this).val() === 'date_range') {
                    $('#date_range_fields').show();
                    $('#start_date, #end_date').prop('required', true);
                } else {
                    $('#date_range_fields').hide();
                    $('#start_date, #end_date').prop('required', false);
                }
            });
        });
    </script>
@endsection
