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
            <th>Total</th>
            <th>Remarks</th>
            <th>Status</th>
            @hasanyrole('Employee|')
                <th>Edit</th>
            @endhasanyrole
            @hasanyrole('Admin|HR')
                <th>Action</th>
            @endhasanyrole
        </tr>
    </thead>
    <tbody>
        @php $x = 1; @endphp
        @foreach($quotations as $item)
            <tr>
                <td>{{ $x++ }}</td>
                <td>
                    <a href="{{ route('conveyance.show', $item->id) }}">
                        {{ $item->user->first_name }} {{ $item->user->last_name }}
                    </a>
                </td>
                <td>
                    {{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') }}
                    {{ \Carbon\Carbon::parse($item->date)->format('D') }}
                </td>
                <td>{{ $item->from_locations }}</td>
                <td>{{ $item->to_locations }}</td>
                <td>
                    <a href="{{ route('conveyance.show', $item->id) }}">
                        {{ $item->company_name }}
                    </a>
                </td>
                <td>{{ $item->km ?: $item->opt_km }} KM / {{ $item->duration }} HRS</td>
                <td class="text-right">{{ number_format($item->total, 2) }} {{ config('app.currency', 'INR') }}</td>
                <td>
                    @if ($item->verification_remarks)
                        <span class="badge
                            @if($item->verification_remarks == 'Verified') badge-success
                            @elseif($item->verification_remarks == 'KM Not Verified') badge-yellow
                            @elseif($item->verification_remarks == 'Checked') badge-alert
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
                @hasanyrole('Employee|')
                    <td>
                        <a data-toggle="tooltip" class="mx-2 action-btn" data-placement="top"
                            data-original-title="Edit" href="{{ route('conveyance.edit', $item->id) }}">
                            <i class="fas fa-edit fa-lg"></i>
                        </a>
                    </td>
                @endhasanyrole
                @hasanyrole('Admin|HR')
                    <td>
                        <a data-toggle="tooltip" class="mx-2" data-placement="top"
                            data-original-title="Edit" href="{{ route('conveyance.edit', $item->id) }}">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a data-toggle="tooltip" data-placement="top"
                            class="mx-2 action-btn verify-km-btn" data-original-title="Verify KM"
                            href="{{ route('conveyance.edit.km', $item->id) }}">
                            <i class="fas fa-tools"></i>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" class="mx-1 text-danger action-btn delete-btn"
                            data-original-title="Delete" data-id="{{ $item->id }}">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                @endhasanyrole
            </tr>
        @endforeach
    </tbody>
</table>
