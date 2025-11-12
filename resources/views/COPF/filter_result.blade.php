<table class="table table-bordered table-striped table-hover" id="datatable">
    <thead>
    <tr>
        <th>Sr. No.</th>
        <th>COPF No.</th>
        <th>Date</th>
        <th>Purchase Order No.</th>
        <th>Status</th>
        <th>Account</th>
        <th>Opportunity</th>
        <th>COPF Type</th>
        <th>Period</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Owner</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    @php
        $x = 1;
    @endphp
    @foreach($copfs as $item)
        <tr>
        <td>{{$x++}}</td>
        <td> <a href="{{route('COPF.show',$item->id )}}">{{$item->copf_no}}</a></td>
        <td>{{ \Carbon\Carbon::parse($item->date)->format('d-M-Y') }}</td>
        <td>{{ $item->po_no}}</td>
        <td>{{ $item->status }}</td>
        <td>
            <a href="{{ route('account.show',$item->account->id) }}">{{ $item->account->name }}</a>
        </td>
        <td><a href="{{ route('opportunities.show',$item->opportunity->id) }}">{{ $item->opportunity->name }}</a></td>
        <td>{{ $item->copf_type }} </td>
        <td>{{ $item->period ?? 'N/A' }} </td>
                            <td>{{ ($item->start_date !== null) ? \Carbon\Carbon::parse($item->start_date)->format('d-M-Y') : 'N/A' }}</td>
                            <td>{{ ($item->end_date !== null) ? \Carbon\Carbon::parse($item->end_date)->format('d-M-Y') : 'N/A' }}</td>
        <td>{{ $item->owner->first_name }}</td>
        <td>
        <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Edit" href="{{route('COPF.edit',$item->id )}}" >
        <i class="ti-pencil"></i></a>
        <a data-toggle="tooltip" data-placement="top" data-original-title="Delete"
        href="{{ url('COPF/delete',$item->id ) }}" ><i class="ti-trash"></i></a></td>
        </tr>
    @endforeach
    </tbody>
</table>
<script>
    $(document).ready(function() {
        $('#datatable').DataTable();
    } );
    </script>
