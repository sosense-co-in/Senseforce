@extends('layouts.master')
@section('title', 'Conveyance')
@section('style')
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
            <form action="{{ route('conveyance.store') }}" method="POST">
                @csrf
            <div class="card-body">
                <div id="contact" class="collapse show" aria-labelledby="heading-example">
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date">Date <span class="text-danger">*</span></label>
                            <input id="date" class="form-control datepicker" placeholder="Enter Date" value="{{ old('date') }}" type="text" name="date">
                            @error('date')
                            <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
                <div id="emer-contact-form" class="demo-wrap">
                    <div class="row toclone">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="from_location">From Location <span class="text-danger">*</span></label>
                                <input id="from_location" class="form-control" value="{{ old('from_location[]') }}" placeholder="From Location" type="text" name="from_location[]">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="to_location">To Location <span class="text-danger">*</span></label>
                                <input id="to_location" class="form-control" value="{{ old('to_location[]') }}"  placeholder="To Location" type="text" name="to_location[]">

                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="company_name">Company Name<span class="text-danger">*</span></label>
                                <input id="company_name" class="form-control"  value="{{ old('company_name[]') }}" placeholder="Enter Company name" type="text" name="company_name[]">

                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="route">Route</label>
                                <textarea name="route[]" class="form-control"  placeholder="Enter Route">{{ old('route[]') }}
                                </textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="purpose">Purpose</label>
                            <textarea name="purpose[]" class="form-control" cols="19"  placeholder="Enter Route">{{ old('purpose[]') }}
                            </textarea>
                        </div>
                            <a href="#" class="clone ml-3 mt-5"><i class="fa fa-plus"></i></a>
                            <a href="#" class="delete mx-2 mt-5"><i class="fa fa-minus"></i></a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                           <label for="start_time">Approx. Starting Time</label>
                            <input id="start_time" class="form-control timepicker" value="{{ old('approx_starting_time') }}"  placeholder="Enter Starting Time" type="text" name="approx_starting_time">
                         </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="end_time">Approx. Ending Time</label>
                        <input id="end_time" class="form-control timepicker" value="{{ old('approx_ending_time') }}" placeholder="Enter Starting Time" type="text"   name="approx_ending_time">
                </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="remarks">Remark</label>
                        <textarea  id="remark" class="form-control" name="remark" placeholder="Enter remark">{{ old('remark') }}
                        </textarea>
                    </div>
                </div>
                </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="select_opt_km">Distance <span class="text-danger">*</span></label>
                        <select class="form-control" id="select_opt_km" name="distance_option">
                            <option selected disabled hidden>Select Option</option>
                            <option value="meter_reading">Meter Reading</option>
                            <option value="manual_reading">Manual Entry</option>
                        </select>
                      </div>
                </div>
            </div>
            <div class="row d-none" id="reading_working">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="opening_reading">Opening Reading</label>
                        <input id="opening_reading" class="form-control" value="{{ old('opening_reading') }}" placeholder="Enter Opening Reading" type="text" name="opening_reading">
                        @error('opening_reading')
                        <small class="form-text text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="closing_reading">Closing Reading</label>
                        <input id="closing_reading" class="form-control" value="{{ old('closing_reading') }}" placeholder="Enter Closing Reading" type="text" name="closing_reading">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="calculated_distance">Calculated Distance (KM)</label>
                        <input id="calculated_distance" class="form-control" type="text" readonly>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="calculated_amount">Calculated Amount (RS)</label>
                        <input id="calculated_amount" class="form-control" type="text" readonly>
                    </div>
                </div>
            </div>
            <div class="row d-none" id="manual_reading_section">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="manual_distance">Total Distance (KM)</label>
                        <input id="manual_distance" class="form-control" placeholder="Enter Distance" type="text" name="manual_distance">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="manual_amount">Total Amount (RS)</label>
                        <input id="manual_amount" class="form-control" type="text" readonly>
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-none" id="reading_not_working">
                <div class="form-group">
                    <label for="total_km">Total Kilometers</label>
                    <input id="total_km" class="form-control" value="{{ old('opt_km') }}" placeholder="Enter distance travelled" type="text" name="opt_km">
                </div>
            </div>
        <button type="submit" id="confirm" class="btn btn-primary btn-sm float-right ml-2 ">Submit</button>
        <a href="{{ route('conveyance.index') }}" class="btn float-right btn-secondary btn-sm ">Back</a>

     </div>
        </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            // Initialize date picker with DD-MM-YYYY format
            $('.datepicker').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                todayHighlight: true
            });

            // Allow users to input dates without separators (DDMMYYYY)
            $('.datepicker').on('input', function() {
                let value = $(this).val().replace(/\D/g, ''); // Remove non-digit characters
                if (value.length === 8) {
                    const day = value.substring(0, 2);
                    const month = value.substring(2, 4);
                    const year = value.substring(4, 8);
                    $(this).val(`${day}-${month}-${year}`);
                }
            });
        });
    </script>
    <script>
        $(document).ready(function(){
            $('#confirm').click(function(){
                confirm("You want To Confirm");
            });

            $("#select_opt_km").change(function(){
                var select_km = $(this).val();
                if (select_km == 'meter_reading') {
                    $('#reading_working').removeClass('d-none');
                    $('#reading_not_working').addClass('d-none');
                } else if (select_km == 'manual_reading') {
                    $('#reading_not_working').removeClass('d-none');
                    $('#reading_working').addClass('d-none');
                } else {
                    $('#reading_working').removeClass('d-none');
                    $('#reading_not_working').removeClass('d-none');
                }
            });

            // Calculate distance and amount
            $('#opening_reading, #closing_reading').on('input', function() {
                var opening = parseFloat($('#opening_reading').val()) || 0;
                var closing = parseFloat($('#closing_reading').val()) || 0;
                var distance = closing - opening;
                var amount = distance > 0 ? distance * 3.60 : 0;

                $('#calculated_distance').val(distance > 0 ? distance : '');
                $('#calculated_amount').val(amount > 0 ? amount.toFixed(2) : '');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // Show/hide manual reading section based on selection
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

            // Calculate total amount based on manual distance
            $('#manual_distance').on('input', function() {
                const distance = parseFloat($(this).val()) || 0;
                const amount = distance * 3.60; // Assuming rate is 3.60 per KM
                $('#manual_amount').val(amount.toFixed(2));
            });
        });
    </script>
@endsection
