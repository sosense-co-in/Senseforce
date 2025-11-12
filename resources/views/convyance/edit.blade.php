@extends('layouts.master')
@section('title', 'Convyance')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Conveyance Update</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('contact.index')}}">Contracts</a> </li>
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
        <div class="card card-info card-outline">
            <div class="card-header">
                <h5 class="d-inline">Conveyance</h5>
            </div>
            <form action="{{ route('conveyance.update', $conveyance->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date">Date <span class="text-danger">*</span></label>
                                <input id="date" class="form-control datepicker" placeholder="Enter Date"
                                       value="{{ old('date', $conveyance->date) }}" type="text" name="date">
                                @error('date')
                                    <small class="form-text text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="company_name">Company Name<span class="text-danger">*</span></label>
                                <input id="company_name" class="form-control" placeholder="Enter Company name"
                                       value="{{ old('company_name', $conveyance->company_name) }}" type="text" name="company_name">
                                @error('company_name')
                                    <small class="form-text text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="purpose">Purpose</label>
                                <textarea id="purpose" class="form-control" name="purpose" placeholder="Enter purpose">{{ old('purpose', $conveyance->purpose) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="from_location">From Location <span class="text-danger">*</span></label>
                                <input id="from_location" class="form-control" placeholder="From Location"
                                       value="{{ old('from_location', $conveyance->from_locations ?? $conveyance->conveyance_locs->first()->from_location ?? '') }}"
                                       type="text" name="from_location">
                                @error('from_location')
                                    <small class="form-text text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="to_location">To Location <span class="text-danger">*</span></label>
                                <input id="to_location" class="form-control" placeholder="To Location"
                                       value="{{ old('to_location', $conveyance->to_locations ?? $conveyance->conveyance_locs->first()->to_location ?? '') }}"
                                       type="text" name="to_location">
                                @error('to_location')
                                    <small class="form-text text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="route">Route</label>
                                <textarea name="route" class="form-control" placeholder="Enter Route">{{ old('route', $conveyance->route) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="second_from_location">From Location</label>
                                <input id="second_from_location" class="form-control" value="{{ old('second_from_location', $conveyance->second_from_location) }}" placeholder="To Location" type="text" name="second_from_location">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="second_to_location">To Location</label>
                                <input id="second_to_location" class="form-control" value="{{ old('second_to_location', $conveyance->second_to_location) }}" placeholder="To Location" type="text" name="second_to_location">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="start_time">Approx. Starting Time</label>
                                <input id="start_time" class="form-control timepicker" placeholder="Enter Starting Time" value="{{ old('approx_starting_time', $conveyance->approx_starting_time) }}" type="text" name="approx_starting_time">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="end_time">Approx. Ending Time</label>
                                <input id="end_time" class="form-control timepicker" placeholder="Enter Ending Time" type="text"  value="{{ old('approx_ending_time', $conveyance->approx_ending_time) }}"  name="approx_ending_time">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="remarks">Remark</label>
                                <textarea  id="remark" class="form-control" name="remark" placeholder="Enter remark">{{ old('remark', $conveyance->remark) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="select_opt_km">Distance <span class="text-danger">*</span></label>
                                <select class="form-control" id="select_opt_km" name="distance_option">
                                    <option selected disabled hidden>Select Option</option>
                                    <option value="meter_reading" {{ $conveyance->opening_reading && $conveyance->closing_reading ? 'selected' : '' }}>Meter Reading</option>
                                    <option value="manual_reading" {{ $conveyance->opt_km ? 'selected' : '' }}>Manual Entry</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row {{ $conveyance->opening_reading && $conveyance->closing_reading ? '' : 'd-none' }}" id="reading_working">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="opening_reading">Opening Reading</label>
                                <input id="opening_reading" class="form-control" value="{{ old('opening_reading', $conveyance->opening_reading) }}" placeholder="Enter Opening Reading" type="text" name="opening_reading">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="closing_reading">Closing Reading</label>
                                <input id="closing_reading" class="form-control" value="{{ old('closing_reading', $conveyance->closing_reading) }}" placeholder="Enter Closing Reading" type="text" name="closing_reading">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="calculated_distance">Calculated Distance (KM)</label>
                                <input id="calculated_distance" class="form-control" value="{{ $conveyance->closing_reading - $conveyance->opening_reading }}" type="text" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="calculated_amount">Calculated Amount (RS)</label>
                                <input id="calculated_amount" class="form-control" value="{{ ($conveyance->closing_reading - $conveyance->opening_reading) * 3.60 }}" type="text" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row {{ $conveyance->opt_km ? '' : 'd-none' }}" id="manual_reading_section">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="manual_distance">Total Distance (KM)</label>
                                <input id="manual_distance" class="form-control" value="{{ old('manual_distance', $conveyance->opt_km) }}" placeholder="Enter Distance" type="text" name="manual_distance">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="manual_amount">Total Amount (RS)</label>
                                <input id="manual_amount" class="form-control" value="{{ $conveyance->opt_km * 3.60 }}" type="text" readonly>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm float-right ml-2">Update</button>
                    <a href="{{ route('conveyance.index') }}" class="btn float-right btn-secondary btn-sm">Back</a>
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

        // Initialize timepicker
        $('.timepicker').timepicker({
            timeFormat: 'HH:mm',
            interval: 30,
            dynamic: false,
            dropdown: true,
            scrollbar: true
        });

        // Show/hide sections based on selected distance option
        $('#select_opt_km').change(function() {
            const selectedOption = $(this).val();
            if (selectedOption === 'manual_reading') {
                $('#manual_reading_section').removeClass('d-none');
                $('#reading_working').addClass('d-none');
            } else if (selectedOption === 'meter_reading') {
                $('#manual_reading_section').addClass('d-none');
                $('#reading_working').removeClass('d-none');
            } else {
                $('#manual_reading_section').addClass('d-none');
                $('#reading_working').addClass('d-none');
            }
        });

        // Calculate distance and amount for meter reading
        $('#opening_reading, #closing_reading').on('input', function() {
            const opening = parseFloat($('#opening_reading').val()) || 0;
            const closing = parseFloat($('#closing_reading').val()) || 0;
            const distance = closing - opening;
            const amount = distance > 0 ? distance * 3.60 : 0;

            $('#calculated_distance').val(distance > 0 ? distance : '');
            $('#calculated_amount').val(amount > 0 ? amount.toFixed(2) : '');
        });

        // Calculate total amount for manual distance
        $('#manual_distance').on('input', function() {
            const distance = parseFloat($(this).val()) || 0;
            const amount = distance * 3.60;
            $('#manual_amount').val(amount.toFixed(2));
        });
    });
</script>
@endsection
