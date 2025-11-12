<div class="card-body">
<div class="row mb-2">
    <div class="col-md-6 shadow-lg col-lg-8">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 ">
                    <h6><span class="badge badge-secondary">Total Conveyance</span></h6>
                    <p class="ml-4"><b> {{ count($quotations)}}</b></p>
                </div>
                <div class="col-md-2">
                    <h6><span class="badge badge-secondary">Total KM</span></h6>

                                 @php
                                    $total_km = $meter_km + $manual_km;
                                    $total_amount = $total_km * 3.60; // Ensure consistent calculation
                                    @endphp
                    <p class="ml-4"> <b>{{  $total_km }}</b></p>
                </div>
                <div class="col-md-2">
                    <h6><span class="badge badge-secondary">Reading KM</span></h6>
                    <p class="ml-4"> <b>{{ $meter_km }}</b></p>
                </div>
                <div class="col-md-2">
                    <h6><span class="badge badge-secondary">Manual KM</span></h6>
                    <p class="ml-4"> <b>{{ $manual_km }}</b></p>
                </div>

                <div class="col-md-3">
                    <h6><span class="badge badge-secondary">Total Amount</span></h6>
                    <p class="ml-3"><b>{{ $total_amount }}</b></p>
                </div>

            </div>
        </div>
    </div>
    </div>
<!-- <div class="col-md-2">
            <h6><span class="badge badge-primary">Total Conveyance</span></h6>
            <p>{{ count($quotations)}}</p>
        </div>
        <div class="col-md-1">
            <h6><span class="badge badge-primary">Meter KM</span></h6>
            <p>{{ $meter_km }}</p>
        </div>
        <div class="col-md-1">
            <h6><span class="badge badge-primary">Manual KM</span></h6>
            <p>{{ $manual_km }}</p>
        </div>
        <div class="col-md-1">
            <h6><span class="badge badge-primary">Total KM</span></h6>

                         @php
                            $total_km = $meter_km + $manual_km;
                            $total_amount = $total_km*3.60;
                            @endphp
            <p>{{  $total_km }}</p>
        </div>
        <div class="col-md-1">
            <h6><span class="badge badge-primary">Total Amount</span></h6>
            <p>{{ $total_amount }}</p>
        </div> -->
    </div>
    <div class="table-responsive" id="filter-result">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Created By</th>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Company</th>
                            <th>Dist./Time</th>
                            <th>Remarks</th>
                            <th>Status</th>
                            @hasanyrole('Admin')
                            <th>Action</th>
                         @endhasanyrole
                        </tr>
                        </thead>
                        <tbody>
                            @php
                                $x = 1;
                            @endphp
                            @foreach($quotations as $item)
                                <tr>
                                <td>{{$x++}}</td>
                                <td>
                                    <a href="{{ route('conveyance.show',$item->id) }}">
                                {{ $item->user->first_name}}   {{ $item->user->last_name}}
                                </a></td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') }} {{\Carbon\Carbon::parse($item->date)->format('D')}}
                                </td>
                                <td>
                                    {{ $item->from_locations }}
                                </td>
                                <td>{{ $item->to_locations }}</td>
                                <td>
                                     <a href="{{ route('conveyance.show',$item->id) }}">
                                    {{ $item->company_name }}</td>
                                </a>
                                @php
                                        $st =  date("H:i:s", strtotime($item->approx_starting_time));
                                        $end =  date("H:i:s", strtotime($item->approx_ending_time));

                                        $startTime = \carbon\Carbon::parse( $st);
                                        $endTime = \carbon\Carbon::parse( $end);
                                        $totalDuration = $endTime->diffInHours($startTime);
                                    @endphp
                                <td>
                                    @if ( $item->km == 0)
                                    {{ $item->opt_km }} KM / {{ $totalDuration }}HRS
                                    @else
                                    {{ $item->km }} KM / {{ $totalDuration }}
                                     HRS
                                    @endif
                                </td>
                                @if ($item->updated_km != null)
                                    <td><span class="badge badge-warning">{{ $item->updated_km }} KM</span> </td>
                                @else
                                <td><span class="badge badge-danger">Pending</span></td>
                                @endif
                                @if ($item->status == 0)
                                 <td><span class="text-danger">Pending</span></td>
                                @else
                                <td><span class="text-success">Paid</span></td>
                                @endif


                                @hasanyrole('Admin')
                                <td>
                                <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Edit" href="{{ route('conveyance.edit',$item->id) }}">
                                    <i class="ti-pencil"></i></a>
                                    <a data-toggle="tooltip" data-placement="top"   data-original-title="Change Status" href="{{ route('conveyance.status',$item->id) }}">
                                        <i class="fas fa-sign-in-alt"></i>
                                    </a>
                                    <a data-toggle="tooltip" data-placement="top"  class="mx-2 " data-original-title="Verify KM" href="{{ route('conveyance.edit.km',$item->id) }}"><i class="fas fa-wrench"></i></a>
                                </a>
                                    <a data-toggle="tooltip" onclick="return confirm('Do You Want To Save Changes?')" data-placement="top" class="mx-1 text-danger" onclick="return confirm('Are you sure?')" data-original-title="Delete" href="{{ route('conveyance.delete',$item->id) }}"><i class="ti-trash"></i></a>
                                    </a>
                                    </td>
                            @endhasanyrole
                                </tr>
                            @endforeach
                            </tbody>
                    </table>
                </div>
            </div>
            <script>
    $(document).ready(function() {
  $('#datatable').DataTable();
} );

</script>
<script>
    $(document).ready(function() {
    $("body").tooltip({ selector: '[data-toggle=tooltip]' });
});
</script>
