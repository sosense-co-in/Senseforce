<table class="table  nowrap table-striped table-hover" id="quotation" style="width:100%">
    <thead>
        <tr>
            <th>Sr.No</th>
            <th>Quotation No.</th>
            <th>Opportunity</th>
            <th>Account</th>
            <th>Contact</th>
            <th>Date</th>
            <th>Validity Date</th>
            <th>Status</th>
            <th>Revision</th>
            <th>Quotation Amount(Rs.)</th>
            <th>Sale Person Name</th>
            <th>Action</th>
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
            <a href="{{ route('quotations.show',$item->id) }}">
                {{$item->quotation_no}}
              </a>
        </td>
        <td>
            <a href="/opportunities/{{ $item->oppt['id'] }}">{{ $item->oppt['name'] }}</a>
        </td>
        <td>
            <a href="/account/{{ $item->account['id'] }}">{{ $item->account['name'] }}</a>
        </td>
        <td>
            <a href="/contact/{{ $item->contact['id'] }}">{{ $item->contact['first_name'] }}</a>
        </td>
        <td>{{ date('d /m /Y',strtotime($item->date)) }}</td>
        <td>
            {{\Carbon\Carbon::create($item->date)->addDays($item->validity)->format('d-M-Y') }}
        </td>
        <td>{{ $item->status }}</td>
        <td>
            @foreach ($item->revision as $rev)
            <a href="/show-revised-quotation/{{ $rev->id }}">{{ $rev->quotation_no }}</a> <br>
            @endforeach
        </td>
        <td>{{ $item->items->sum('total_cost')}}</td>
        <td>{{ $item->user->first_name }}</td>
        <td>
            {{-- <a data-toggle="tooltip" data-placement="top" data-original-title="View" href="{{route('quotations.show',$item->id)}}" ><i class="fa fa-eye"></i></a> --}}
            <a data-toggle="tooltip" data-placement="top" data-original-title="Edit" class="mx-2" href="{{route('quotations.edit',$item->id)}}" ><i class="ti-pencil"></i></a>
            <a data-toggle="tooltip" data-placement="top" data-original-title="Delete" class="mx-2" href="{{url('/quotations/delete',$item->id)}}" ><i class="ti-trash text-danger"></i></a>
            <a data-toggle="tooltip" data-placement="top" data-original-title="Send Quotation" class=" mx-2" onclick="openMailForm(this)"id="{{ $item->id }}" data-revised="0"  href="#" ><i class="fa fa-envelope"></i></a>
        </td>
        </tr>
        @endforeach
    </tbody>
</table>
<script>
    $(document).ready(function() {
        $('#quotation').DataTable();
    } );
</script>
