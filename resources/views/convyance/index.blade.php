@extends('layouts.master')
@section('title', 'Conveyance')
@section('style')
    <style>
        table.dataTable th:nth-child(1) {
            width: 20px;
            max-width: 20px;
        }

        #filter-result::-webkit-scrollbar {
            height: 8px;
        }

        #filter-result::-webkit-scrollbar-thumb {
            background-color: #888;
            border-radius: 4px;
        }

        #filter-result::-webkit-scrollbar-thumb:hover {
            background-color: #555;
        }

        .badge {
            border-radius: 10px;
            padding: 7px 0px;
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

        /* Style for the export modal */
        #exportModal .modal-header {
            background-color: #6c757d !important;

            color: white !important;
        }

        #exportModal .modal-title {
            font-weight: bold !important;
        }

        #exportModal .modal-footer {
            border-top: 1px solid #dee2e6 !important;
        }

        #exportModal .btn-primary {
            background-color: #007bff !important;
            border-color: #007bff !important;
        }

        #exportModal .btn-secondary {
            background-color: #6c757d !important;
            border-color: #6c757d !important;
        }


        .table td {
            max-width: 150px;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* .table td:hover {
            overflow: visible;
            white-space: normal;
            position: relative;
            z-index: 1;
        } */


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

        .btn-group-toggle label.active {
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.5);
        }

        .btn-outline-primary:hover {
            color: white !important;
        }

        .btn-outline-notVerified:hover {
            color: white !important;
            background-color: #8300db !important;
            border-color: #8300db !important;
        }

        .btn-outline-notVerified {
            color: #8300db !important;
            background-color: #f8f8f8 !important;
            border-color: #8300db !important;
        }

        .btn-outline-checked:hover {
            color: #000000 !important;
            background-color: #fccf0a !important;
            border-color: #f5dc01 !important;
        }

        .btn-outline-checked {
            color: #ce3b01 !important;
            background-color:  white !important;
            border-color: #f5dc01 !important;
        }

        .btn-outline-reject:hover {
            color: #ffffff !important;
            background-color:  #fc0808 !important;
            border-color: #fc0808 !important;
        }

        .btn-outline-reject {
            color: #fc0808 !important;
            background-color:  white !important;
            border-color: #fc0808 !important;
        }

        textarea.form-control {
            transition: border-color 0.3s ease;
        }

        textarea.form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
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
                        <h4 class="test">Conveyance</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('contact.index') }}">Contracts</a> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->
    <div class="page-body" style="position: relative;">
        @if (Session::has('msg'))
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong>Success!</strong> {{ Session::get('msg') }}.
            </div>
        @endif
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h5 class="d-inline badge badge-dark text-light">. Conveyance List <span class="badge badge-dark text-light">..
                            {{ $quotations->count() }}  .</span></h5>

                    <a href="#" id="export-btn" class="btn float-right btn-success btn-sm ml-1">Export</a>

                    <a href="{{ route('conveyance.create') }}" class="btn float-right btn-info btn-sm">Add New</a>
                    <br>
                    <br>
                    @hasanyrole('Admin|Manager|HR')
                        <h6>Search By Filter</h6>
                        <form action="" id="data">
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="employee"> <i class="fa fa-user"></i> By Employee Name</label>
                                        <select id="employee" class="form-control" name="employee">
                                            <option selected hidden>Select Employee</option>
                                            <option value="all">All</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">
                                                    {{ $user->first_name . ' ' . $user->last_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="from_date"><i class="fa fa-calendar"></i> From Date</label>
                                        <input id="from_date" class="form-control datepicker" type="text" name="from_date"
                                            placeholder="Select From Date">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="to_date"><i class="fa fa-calendar"></i> To Date</label>
                                        <input id="to_date" class="form-control datepicker" type="text" name="to_date"
                                            placeholder="Select To Date">
                                    </div>
                                </div>
                                <div class="col-sm-3 mt-4">
                                    <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                                    <button type="button" id="clear-filters"
                                        class="btn btn-secondary btn-sm d-none">Clear</button>
                                    <a href="#" id="export-filtered-btn" class="btn btn-success btn-sm d-none">Export
                                        F/D</a>
                                </div>
                            </div>
                        </form>
                        <button id="edit-selected" class="btn btn-primary btn-sm">Edit Selected</button>
                        <button id="verify-km-selected" class="btn btn-warning btn-sm ">Verify KM Selected</button>
                        <button id="delete-selected" class="btn btn-danger btn-sm ">Delete Selected</button>
                    </div>
                @endhasanyrole
                    <div>
                        @hasanyrole('Employee|')
                        <button id="edit-selected" class="btn btn-primary btn-sm">Edit Selected</button>
                        @endhasanyrole
                    </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" id="filter-result"
                    style="overflow-x: auto; scrollbar-width: none; margin-bottom: 20px;">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead class="fixed-table-header">
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
                                <th>Sr. No.</th>
                                <th>Created By</th>
                                <th>Date</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Company</th>
                                <th>Dist./Time</th>
                                <th>Total</th>
                                <th>Remarks</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $x = 1;
                            @endphp
                            @foreach ($quotations as $item)
                                <tr>
                                    <td><input type="checkbox" class="row-checkbox" value="{{ $item->id }}"></td>
                                    <td>{{ ($quotations->currentPage() - 1) * $quotations->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="created-by">
                                        <a href="{{ route('conveyance.show', $item->id) }}">
                                            {{ $item->user->first_name ?? 'N/A' }} {{ $item->user->last_name ?? '' }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') ?? 'N/A' }}
                                        {{ \Carbon\Carbon::parse($item->date)->format('D') ?? '' }}
                                    </td>
                                    <td title="{{ $item->conveyance_locs->pluck('from_location')->join(', ') ?? 'N/A' }}">
                                        @if ($item->conveyance_locs->isNotEmpty())
                                            {{ $item->conveyance_locs->pluck('from_location')->join(', ') }}
                                        @else
                                            {{ $item->from_locations ?? 'N/A' }}
                                        @endif
                                    </td>
                                    <td title="{{ $item->conveyance_locs->pluck('to_location')->join(', ') ?? 'N/A' }}">
                                        @if ($item->conveyance_locs->isNotEmpty())
                                            {{ $item->conveyance_locs->pluck('to_location')->join(', ') }}
                                        @else
                                            {{ $item->to_locations ?? 'N/A' }}
                                        @endif
                                    </td>
                                    <td title="{{ $item->conveyance_locs->pluck('company_name')->join(', ') ?? 'N/A' }}">
                                        @if ($item->conveyance_locs->isNotEmpty())
                                            {{ $item->conveyance_locs->pluck('company_name')->join(', ') }}
                                        @else
                                            {{ $item->company_name ?? 'N/A' }}
                                        @endif
                                    </td>
                                    @php
                                        $st = $item->approx_starting_time ? date("H:i:s", strtotime($item->approx_starting_time)) : null;
                                        $end = $item->approx_ending_time ? date("H:i:s", strtotime($item->approx_ending_time)) : null;
                                        $startTime = $st ? \Carbon\Carbon::parse($st) : null;
                                        $endTime = $end ? \Carbon\Carbon::parse($end) : null;
                                        $totalDuration = $startTime && $endTime ? $endTime->diffInHours($startTime) : 'N/A';
                                    @endphp
                                <td>
                                    @if ( $item->km == 0)
                                    {{ $item->opt_km }} KM / {{ $totalDuration }}HRS
                                    @else
                                    {{ $item->km }} KM / {{ $totalDuration }}
                                     HRS
                                    @endif
                                </td>
                                    <td class="text-right">{{ number_format($item->total, 2) ?? '0.00' }}
                                        {{ config('app.currency', 'INR') }}</td>
                                    <td>
                                        @if ($item->verification_remarks)
                                            <span
                                                class="badge
                                                @if ($item->verification_remarks == 'Verified') badge badge-success
                                                @elseif($item->verification_remarks == 'KM Not Verified') badge badge-yellow
                                                @elseif($item->verification_remarks == 'Checked') badge badge-alert
                                                @else badge-danger @endif">
                                                {{ $item->verification_remarks }}
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status == 1)
                                            <span class="badge badge-success">Paid ✅</span>
                                        @elseif($item->status == 2)
                                            <span class="badge badge-yellow">On Hold ⏸️</span>
                                        @elseif($item->status == 3)
                                            <span class="badge badge-alert">Pay Pending ⏳</span>
                                        @elseif($item->status == 4)
                                            <span class="badge badge-danger">Rejected ❌</span>
                                        @else
                                            <span class="badge badge-secondary">Pending ⏺️</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div id="error-message" class="text-danger font-weight-bold mt-2" style="display: none;"></div>
            </div>
        </div>
    </div>
    <div id="fixed-scrollbar"
        style="position: fixed; bottom: 0; left: 250px; width: calc(100% - 250px); overflow-x: auto; background: #f8f9fa; z-index: 1000;">
        <div style="width: 2000px; height: 1px;"></div>
    </div>
    </div>

    <!-- Verify KM Modal -->
    <div class="modal fade" id="verifyKmModal" tabindex="-1" role="dialog" aria-labelledby="verifyKmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold" id="verifyKmModalLabel">
                        <i class="fas fa-check-circle mr-2"></i>Conveyance Management
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="verifyKmForm">
                    <div class="modal-body">
                        <div class="form-group mb-4">
                            <label for="verification_action" class="font-weight-bold text-dark mb-3">Verification
                                Action</label>
                            <div class="btn-group-toggle d-flex justify-content-between" data-toggle="buttons">
                                <label class="btn btn-outline-primary rounded-pill px-3 py-2">
                                    <input type="radio" name="verification_action" value="Verified" required>
                                    <i class="fas fa-check mr-2"></i>Verified
                                </label>
                                <label class="btn btn-outline-checked rounded-pill px-3 py-2">
                                    <input type="radio" name="verification_action" value="Checked">
                                    <i class="fas fa-eye mr-2"></i>Checked
                                </label>
                                <label class="btn btn-outline-notVerified rounded-pill px-3 py-2">
                                    <input type="radio" name="verification_action" value="KM Not Verified">
                                    <i class="fas fa-ellipsis-h mr-2"></i>Not Verified
                                </label>
                                <label class="btn btn-outline-reject rounded-pill px-3 py-2">
                                    <input type="radio" name="verification_action" value="Other">
                                    <i class="fas fa-times mr-2"></i>Reject
                                </label>
                            </div>
                        </div>
                        <div class="form-group mb-0 d-none" id="remarks-input-group">
                            <label for="remarks" class="font-weight-bold text-dark">Remarks</label>
                            <textarea id="remarks" name="remarks" class="form-control border-2 py-3" rows="3"
                                placeholder="Please enter your remarks here..."></textarea>
                            <small class="form-text text-muted">Maximum 500 characters</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-paper-plane mr-2"></i>Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Hover color for Verified button */
        .btn-outline-primary:hover {
            background-color: #28a745 !important;
            color: white !important;
            border-color: #28a745 !important;
        }
    </style>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog"
        aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this item? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1" role="dialog" aria-labelledby="exportModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportModalLabel">Export Conveyance Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="exportForm" method="GET" action="{{ route('conveyance.export') }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="export_from_date">From Date</label>
                            <input type="text" class="form-control datepicker" id="export_from_date" name="from_date"
                                placeholder="Select From Date" required>
                        </div>
                        <div class="form-group">
                            <label for="export_to_date">To Date</label>
                            <input type="text" class="form-control datepicker" id="export_to_date" name="to_date"
                                placeholder="Select To Date" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Export</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Initialize date picker with yyyy-mm-dd format
            $('.datepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });

            // Allow users to input dates without separators (ddmmyyyy)
            $('.datepicker').on('input', function() {
                let value = $(this).val().replace(/\D/g, ''); // Remove non-digit characters
                if (value.length === 8) {
                    const day = value.substring(0, 2);
                    const month = value.substring(2, 4);
                    const year = value.substring(4, 8);
                    $(this).val(`${year}-${month}-${day}`);
                }
            });

            // Submit filter form
            $('#data').on('submit', function(e) {
                e.preventDefault();

                var filterByEmp = $("#employee").val();
                var fromDate = $("#from_date").val();
                var toDate = $("#to_date").val();

                if (filterByEmp || fromDate || toDate) {
                    $('#clear-filters').removeClass('d-none'); // Show "Clear" button
                    $('#export-filtered-btn').removeClass('d-none'); // Show "Export Filtered Data" button

                    // Update the export button URL with filter parameters
                    const exportUrl =
                        `{{ route('conveyance.export.filtered') }}?from_date=${fromDate}&to_date=${toDate}&filter_by_emp=${filterByEmp}`;
                    $('#export-filtered-btn').attr('href', exportUrl);
                }

                $.ajax({
                    url: '{{ route('conveyance.filter') }}',
                    type: "GET",
                    data: {
                        filter_by_emp: filterByEmp,
                        filter_from_date: fromDate,
                        to_date: toDate
                    },
                    success: function(response) {
                        $("#filter-result").html(response);
                    },
                    error: function(err) {
                        alert('Error fetching filtered data.');
                    },
                });
            });

            // Handle Verify KM button click
            $(document).on('click', '.verify-km-btn', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');

                $('#verifyKmModalBody').load(url, function() {
                    $('#verifyKmModal').modal('show');
                });
            });

            // Handle form submission via AJAX
            $(document).on('submit', '#updateKmForm', function(e) {
                e.preventDefault();
                var form = $(this);
                var url = form.attr('action');

                $.ajax({
                    type: "POST",
                    url: url,
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#verifyKmModal').modal('hide');
                            // Reload the page to see changes
                            location.reload();
                        }
                    },
                    error: function(err) {
                        $('#verifyKmModalBody').html(err.responseText);
                    }
                });
            });

            // Filter by employee
            $("#employee").change(function() {
                var filterBy = $(this).val();
                console.log(filterBy);

                $.ajax({
                    url: '{{ route('conveyance.filteremp') }}',
                    type: "GET",
                    data: {
                        "filter_by": filterBy
                    },
                    success: function(response) {
                        $("#filter-result").html(response);
                    },
                    error: function(err) {
                        var errors = err.responseJSON.errors;
                    },
                });
            });

            document.getElementById('fixed-scrollbar').addEventListener('scroll', function() {
                document.getElementById('filter-result').scrollLeft = this.scrollLeft;
            });

            document.getElementById('filter-result').addEventListener('scroll', function() {
                document.getElementById('fixed-scrollbar').scrollLeft = this.scrollLeft;
            });

            // Show export modal on button click
            $('#export-btn').click(function(e) {
                e.preventDefault();
                $('#exportModal').modal('show');
            });

            // Close export modal after form submission
            $('#exportForm').submit(function(e) {
                $('#exportModal').modal('hide');
            });

            // Clear filter fields and redirect to index
            $('#clear-filters').click(function() {
                $('#employee').val('');
                $('#from_date').val('');
                $('#to_date').val('');
                $(this).addClass('d-none'); // Hide "Clear" button
                $('#export-filtered-btn').addClass('d-none'); // Hide "Export Filtered Data" button
                window.location.href = "{{ route('conveyance.index') }}";
            });

            // Hide the Export button when the Submit button is clicked
            $('#data').on('submit', function(e) {
                e.preventDefault();
                $('#export-btn').hide(); // Hide the Export button

                // ...existing AJAX code for filter search...
            });

            // Show the Export button when Clear Filters is clicked
            $('#clear-filters').click(function() {
                $('#export-btn').show(); // Show the Export button
                // ...existing code...
            });
        });

        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            var deleteUrl = "{{ route('conveyance.delete', ':id') }}".replace(':id', $(this).data('id'));
            $('#deleteForm').attr('action', deleteUrl);
            $('#deleteConfirmationModal').modal('show');
        });

        // Select/Deselect all checkboxes
        $('#select-all').on('change', function() {
            $('.row-checkbox').prop('checked', $(this).prop('checked'));
        });

        // Edit selected rows
        $('#edit-selected').on('click', function(e) {
            e.preventDefault();

            const selectedIds = $('.row-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedIds.length === 0) {
                showPopup('Error', 'Please select a row to edit.');
                return;
            }

            if (selectedIds.length > 1) {
                showPopup('Error', 'You can only edit one row at a time.');
                return;
            }

            const rowId = selectedIds[0];

            // Send request to the backend to validate attempts
            $.ajax({
                url: '{{ route("conveyance.checkAttempts") }}',
                type: 'POST',
                data: {
                    id: rowId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.redirect_url;
                    } else {
                        showPopup('Error', response.message);
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'An unexpected error occurred. Please try again later.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showPopup('Error', errorMessage);
                }
            });
        });

        // Function to display a styled popup
        function showPopup(title, message) {
            const modalHtml = `
                <div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title" id="errorModalLabel">${title}</h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="font-size: 18px;"> <!-- Increased font size -->
                                ${message}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Append the modal to the body and show it
            $('body').append(modalHtml);
            $('#errorModal').modal('show');

            // Remove the modal from the DOM after it's hidden
            $('#errorModal').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        }

        // Verify KM for selected rows
        $('#verify-km-selected').on('click', function() {
            const selectedIds = $('.row-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedIds.length === 0) {
                showError('No rows selected for verification.');
                return;
            }

            $('#verifyKmModal').modal('show');

            $('#verifyKmForm').off('submit').on('submit', function(e) {
                e.preventDefault();

                const verificationAction = $('input[name="verification_action"]:checked').val();
                const remarks = $('#remarks').val();

                if (!verificationAction) {
                    alert('Please select a verification action.');
                    return;
                }

                if (!remarks) {
                    alert('Remarks are required.');
                    return;
                }

                $.ajax({
                    url: '{{ route('conveyance.verify.km.multiple') }}',
                    type: 'POST',
                    data: {
                        ids: selectedIds,
                        verification_action: verificationAction,
                        remarks: remarks,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            location.reload();
                        } else {
                            alert(response.message || 'Error verifying KM.');
                        }
                    },
                    error: function() {
                        alert('Error verifying KM.');
                    }
                });
            });
        });

        // Delete selected rows
        $('#delete-selected').on('click', function() {
            const selectedIds = $('.row-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedIds.length === 0) {
                showError('No rows selected for deletion.');
                return;
            }

            $.ajax({
                url: '{{ route('conveyance.delete.multiple') }}',
                type: 'POST',
                data: {
                    ids: selectedIds,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        showError(response.message || 'Error deleting rows.');
                    }
                },
                error: function() {
                    showError('Error deleting rows.');
                }
            });
        });

        // Show or hide remarks input based on radio button selection
        $('input[name="verification_action"]').on('change', function() {
            const selectedAction = $(this).val();
            if (selectedAction === 'Other') {
                $('#remarks-input-group').removeClass('d-none');
                $('#remarks').val(''); // Clear remarks input
            } else {
                $('#remarks-input-group').addClass('d-none');
                let defaultRemark = '';
                if (selectedAction === 'Verified') {
                    defaultRemark = 'Verified';
                } else if (selectedAction === 'KM Not Verified') {
                    defaultRemark = 'KM Not Verified';
                } else if (selectedAction === 'Checked') {
                    defaultRemark = 'Checked';
                }
                $('#remarks').val(defaultRemark); // Set default remark
            }
        });

        // Verify KM for selected rows
        $('#verify-km-selected').on('click', function() {
            const selectedIds = $('.row-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedIds.length === 0) {
                showError('No rows selected for verification.');
                return;
            }

            $('#verifyKmModal').modal('show');

            $('#verifyKmForm').off('submit').on('submit', function(e) {
                e.preventDefault();

                const verificationAction = $('input[name="verification_action"]:checked').val();
                const remarks = $('#remarks').val();

                if (!verificationAction) {
                    alert('Please select a verification action.');
                    return;
                }

                if (!remarks) {
                    alert('Remarks are required.');
                    return;
                }

                $.ajax({
                    url: '{{ route('conveyance.verify.km.multiple') }}',
                    type: 'POST',
                    data: {
                        ids: selectedIds,
                        verification_action: verificationAction,
                        remarks: remarks,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            location.reload();
                        } else {
                            alert(response.message || 'Error verifying KM.');
                        }
                    },
                    error: function() {
                        alert('Error verifying KM.');
                    }
                });
            });
        });

        // Function to display error message
        function showError(message) {
            $('#error-message').text(message).show();
            setTimeout(() => {
                $('#error-message').fadeOut();
            }, 3000);
        }
    </script>

    <script>
        $(document).ready(function() {
            let selectedRows = new Set();

            // Handle row selection
            $('#select-all').on('change', function() {
                const isChecked = $(this).prop('checked');
                $('.row-checkbox').each(function() {
                    $(this).prop('checked', isChecked);
                    const rowId = $(this).val();
                    if (isChecked) {
                        selectedRows.add(rowId);
                    } else {
                        selectedRows.delete(rowId);
                    }
                });
            });

            $('.row-checkbox').on('change', function() {
                const rowId = $(this).val();
                if ($(this).prop('checked')) {
                    selectedRows.add(rowId);
                } else {
                    selectedRows.delete(rowId);
                }
            });

            // Preserve selected rows on page change
            $('#datatable').on('draw.dt', function() {
                $('.row-checkbox').each(function() {
                    const rowId = $(this).val();
                    $(this).prop('checked', selectedRows.has(rowId));
                });
            });

            // Select all rows on the current display when pressing Ctrl + A
            $(document).on('keydown', function(e) {
                if (e.ctrlKey && e.key === 'a') {
                    e.preventDefault(); // Prevent default text selection
                    const isChecked = $('#select-all').prop('checked');
                    $('#select-all').prop('checked', !isChecked).trigger('change');
                }
            });

            // Verify KM for selected rows
            $('#verify-km-selected').on('click', function() {
                if (selectedRows.size === 0) {
                    showError('No rows selected for verification.');
                    return;
                }

                $('#verifyKmModal').modal('show');

                $('#verifyKmForm').off('submit').on('submit', function(e) {
                    e.preventDefault();

                    const verificationAction = $('input[name="verification_action"]:checked').val();
                    const remarks = $('#remarks').val();

                    if (!verificationAction) {
                        alert('Please select a verification action.');
                        return;
                    }

                    if (!remarks) {
                        alert('Remarks are required.');
                        return;
                    }

                    $.ajax({
                        url: '{{ route('conveyance.verify.km.multiple') }}',
                        type: 'POST',
                        data: {
                            ids: Array.from(selectedRows),
                            verification_action: verificationAction,
                            remarks: remarks,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert(response.message);
                                location.reload();
                            } else {
                                alert(response.message || 'Error verifying KM.');
                            }
                        },
                        error: function() {
                            alert('Error verifying KM.');
                        }
                    });
                });
            });

            // Delete selected rows
            $('#delete-selected').on('click', function() {
                if (selectedRows.size === 0) {
                    showError('No rows selected for deletion.');
                    return;
                }

                if (confirm('Are you sure you want to delete the selected rows?')) {
                    $.ajax({
                        url: '{{ route('conveyance.delete.multiple') }}',
                        type: 'POST',
                        data: {
                            ids: Array.from(selectedRows),
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                location.reload();
                            } else {
                                showError(response.message || 'Error deleting rows.');
                            }
                        },
                        error: function() {
                            showError('Error deleting rows.');
                        }
                    });
                }
            });
        });
    </script>
@endsection
