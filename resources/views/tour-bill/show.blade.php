@extends('layouts.master')
@section('title', 'Tour Bill')
@section('style')
    <style>
        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }

        .slide-up {
            animation: slideUp 0.5s ease-out;
        }

        .pulse-badge {
            animation: pulse 2s infinite;
        }

        /* Keyframes */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(15px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.4);
            }

            70% {
                box-shadow: 0 0 0 8px rgba(0, 123, 255, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(0, 123, 255, 0);
            }
        }

        /* Color Enhancements */
        .card-header-enhanced {
            background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
            color: white;
        }

        .amount-card {
            border-left: 4px solid #28a745;
            background-color: #f8f9fa;
        }

        .people-card {
            border-left: 4px solid #17a2b8;
            background-color: #f8f9fa;
        }

        .expense-card {
            border-left: 4px solid #6f42c1;
            background-color: #f8f9fa;
        }

        .badge-pill {
            padding: 0.5em 1em;
        }

        .signature-display {
            font-family: 'Dancing Script', cursive;
            font-size: 1.5em;
            color: #333;
        }
    </style>
@endsection

@section('content')
    <!-- Content Header (Page header) -->
    <div class="page-header slide-up">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <div class="d-inline">
                        <h4>Tour Bill</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('tour-bill.index') }}">Tour Bills</a> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <div class="page-body fade-in">
        @if (Session::has('msg'))
            <div class="alert alert-success alert-dismissible fade show slide-up">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong>Success!</strong> {{ Session::get('msg') }}.
            </div>
        @endif

        <div class="container-fluid">
            <div class="container-fluid">
                <!-- Action Buttons -->
                <div class="row mb-3">
                    <div class="col-md-12 text-right">
                        <div class="btn-group" role="group">
                            <a href="{{ route('tour-bill.index') }}" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Back to List
                            </a>
                            @can('update', $tourBill)
                                <a href="{{ route('tour-bill.edit', $tourBill->id) }}" class="btn btn-warning">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                            @endcan
                            <a href="{{ route('tour-bill.download', $tourBill->id) }}" class="btn btn-primary"
                                target="_blank">
                                <i class="fa fa-download"></i> View PDF
                            </a>
                            @can('delete', $tourBill)
                                <form action="{{ route('tour-bill.destroy', $tourBill->id) }}" method="POST"
                                    style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this tour bill?')">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
                <div class="card mb-2">
                    <div class="card-header border-bottom card-header-enhanced">
                        <h4>Tour Bill Details <span
                                class="badge badge-primary text-white pulse-badge">#{{ $tourBill->id }}</span></h4>
                    </div>
                    <div class="card-body pb-0">
                        <div class="row">
                            <div class="col-sm-3">
                                <h6>Created By : </h6>
                                <p class="text-inverse font-weight-bold">
                                    @if ($tourBill->user)
                                        {{ $tourBill->user->first_name }} {{ $tourBill->user->last_name }}
                                    @else
                                        {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                                    @endif
                                </p>
                            </div>
                            <div class="col-sm-3">
                                <h6>Designation : </h6>
                                <p class="text-inverse font-weight-bold">
                                    {{ $tourBill->user->designation ?? 'Employee' }}
                                </p>
                            </div>
                            <div class="col-sm-2">
                                <h6>Date : </h6>
                                <p class="text-inverse font-weight-bold">
                                    {{ $tourBill->date->format('d-M-Y') }}
                                </p>
                            </div>
                            <div class="col-sm-2">
                                <h6>Status : </h6>
                                <p class="text-inverse font-weight-bold">
                                    @if ($tourBill->status == 'Paid')
                                        <span class="badge badge-success">Paid</span>
                                    @elseif($tourBill->status == 'Pay-Pending')
                                        <span class="badge badge-primary">Pay-Pending</span>
                                    @elseif($tourBill->status == 'Recheck')
                                        <span class="badge badge-danger">Recheck</span>
                                    @elseif($tourBill->balance > 0)
                                        <span class="badge badge-warning">To Return</span>
                                    @elseif($tourBill->balance < 0)
                                        <span class="badge badge-info">To Receive</span>
                                    @else
                                        <span class="badge badge-success">Settled</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-sm-2">
                                <h6>Contact No : </h6>
                                <p class="text-inverse font-weight-bold">
                                    {{ auth()->user()->mobile }}
                                </p>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-sm-12">
                                <div class="card mt-3">
                                    <h5 class="card-header shadow-sm card-header-enhanced">
                                        Tour Information
                                    </h5>
                                    <div class="card-body">
                                        <div class="row border bg-light">
                                            <div class="col-md-3 border">
                                                <b>From Date</b>
                                                <p>{{ $tourBill->tour_from_date->format('d-M-Y') }}</p>
                                            </div>
                                            <div class="col-md-3 border">
                                                <b>To Date</b>
                                                <p>{{ $tourBill->tour_to_date->format('d-M-Y') }}</p>
                                            </div>
                                            <div class="col-md-3 border">
                                                <b>Total Days</b>
                                                <p>{{ $tourBill->tour_from_date->diffInDays($tourBill->tour_to_date) + 1 }}
                                                    Days</p>
                                            </div>
                                            <div class="col-md-3 border">
                                                <b>Company</b>
                                                <p>{{ $tourBill->company }}</p>
                                            </div>
                                        </div>
                                        <div class="row border bg-light mt-0">
                                            <div class="col-md-12 border">
                                                <b>Location</b>
                                                <p>{{ $tourBill->tour_location }}, {{ $tourBill->tour_city }},
                                                    {{ $tourBill->tour_state }}</p>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <b>Purpose</b>
                                                <p>{{ $tourBill->purpose }}</p>
                                                @if ($tourBill->other_purpose)
                                                    <p><b>Other Purpose:</b> {{ $tourBill->other_purpose }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if ($tourBill->people_names)
                                    <div class="card mt-3">
                                        <h5 class="card-header shadow-sm card-header-enhanced">
                                            Included People
                                        </h5>
                                        <div class="card-body people-card">
                                            <div class="row">
                                                @php
                                                    $people = is_array($tourBill->people_names)
                                                        ? $tourBill->people_names
                                                        : json_decode($tourBill->people_names, true) ?? [];
                                                @endphp
                                                @foreach ($people as $person)
                                                    <div class="col-md-3 mb-2">
                                                        <span
                                                            class="badge badge-info badge-pill">{{ $person }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Expense Details Section -->
                                <div class="card mt-3">
                                    <h5 class="card-header shadow-sm card-header-enhanced">
                                        Expense Details
                                    </h5>
                                    <div class="card-body expense-card">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Description</th>
                                                        <th>Ticket</th>
                                                        <th>Conveyance</th>
                                                        <th>Food</th>
                                                        <th>Misc</th>
                                                        <th>Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        // Get expense details from either 'rows' or 'expense_details'
                                                        $expenses = [];
                                                        if (isset($tourBill->rows)) {
                                                            $expenses = is_array($tourBill->rows)
                                                                ? $tourBill->rows
                                                                : json_decode($tourBill->rows, true);
                                                        } elseif (isset($tourBill->expense_details)) {
                                                            $expenses = is_array($tourBill->expense_details)
                                                                ? $tourBill->expense_details
                                                                : json_decode($tourBill->expense_details, true);
                                                        }
                                                    @endphp

                                                    @if (is_array($expenses) && count($expenses) > 0)
                                                        @foreach ($expenses as $row)
                                                            <tr>
                                                                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-M-Y') }}
                                                                </td>
                                                                <td>{{ $row['description'] }}</td>
                                                                <td>₹{{ number_format($row['ticket'] ?? 0, 2) }}</td>
                                                                <td>₹{{ number_format($row['conveyance'] ?? 0, 2) }}</td>
                                                                <td>₹{{ number_format($row['food'] ?? 0, 2) }}</td>
                                                                <td>₹{{ number_format($row['misc'] ?? 0, 2) }}</td>
                                                                @php
                                                                    $rowTotal =
                                                                        ($row['ticket'] ?? 0) +
                                                                        ($row['conveyance'] ?? 0) +
                                                                        ($row['food'] ?? 0) +
                                                                        ($row['misc'] ?? 0);
                                                                @endphp
                                                                <td>₹{{ number_format($rowTotal, 2) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="7" class="text-center">No expense details
                                                                available</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="card mt-3">
                                    <h5 class="card-header shadow-sm card-header-enhanced">
                                        Amount Summary
                                    </h5>
                                    <div class="card-body amount-card">
                                        <div class="row">
                                            <div class="col-md-4 border-right">
                                                <h6>Subtotal Amount</h6>
                                                <p class="font-weight-bold">
                                                    ₹{{ number_format($tourBill->subtotal_total, 2) }}
                                                </p>
                                            </div>
                                            <div class="col-md-4 border-right">
                                                <h6>Advance Taken</h6>
                                                <p class="font-weight-bold">₹{{ number_format($tourBill->advance, 2) }}</p>
                                                @if ($tourBill->advance_date)
                                                    <small class="text-muted">Date:
                                                        {{ $tourBill->advance_date->format('d-M-Y') }}</small>
                                                @endif
                                            </div>
                                            <div class="col-md-4">
                                                <h6>Balance</h6>
                                                @if ($tourBill->balance > 0)
                                                    <p class="font-weight-bold text-danger">To Return:
                                                        ₹{{ number_format($tourBill->balance, 2) }}</p>
                                                @elseif($tourBill->balance < 0)
                                                    <p class="font-weight-bold text-warning">To Receive:
                                                        ₹{{ number_format(abs($tourBill->balance), 2) }}</p>
                                                @else
                                                    <p class="font-weight-bold text-success">Settled</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Verification Information Section -->
                                <div class="card mt-3">
                                    <h5 class="card-header shadow-sm card-header-enhanced">
                                        Verification Information
                                    </h5>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Verified By</h6>
                                                @if ($tourBill->verification_info['verified_by'] !== 'N/A')
                                                    <p class="font-weight-bold">
                                                        {{ $tourBill->verification_info['verified_by'] }}</p>
                                                    <small class="text-muted">
                                                        Verified on: {{ $tourBill->verification_info['verified_at'] }}
                                                    </small>
                                                @else
                                                    <p class="text-muted">Not verified yet</p>
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Verification Status</h6>
                                                @if ($tourBill->verification_info['is_verified'])
                                                    <span class="badge badge-success">Verified</span>
                                                @elseif($tourBill->verification_info['status'] === 'in_process')
                                                    <span class="badge badge-info">In Process</span>
                                                @elseif($tourBill->verification_info['status'] === 'not_valid')
                                                    <span class="badge badge-danger">Not Valid</span>
                                                @else
                                                    <span class="badge badge-warning">Pending Verification</span>
                                                @endif
                                            </div>

                                        </div>
                                        @if ($tourBill->verification_info['remarks'] !== 'N/A')
                                            <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <h6>Remarks</h6>
                                                    <p>{{ $tourBill->verification_info['remarks'] }}</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <a href="{{ route('tour-bill.index') }}" class="btn btn-secondary">Back to List</a>
                        @can('update', $tourBill)
                            <a href="{{ route('tour-bill.edit', $tourBill->id) }}" class="btn btn-warning">Edit</a>
                        @endcan
                        @can('delete', $tourBill)
                            <form action="{{ route('tour-bill.destroy', $tourBill->id) }}" method="POST"
                                style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this tour bill?')">Delete</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    @endsection
