<table class="table table-bordered table-striped table-hover" id="datatable">
    <thead>
        <tr class="text-center">
            <th>Sr.No</th>
            <th>Company Name</th>
            <th>Contact Person</th>
            <th>Contact No.</th>
            <th>Email</th>
            <th>Status</th>
            <th>Created at</th>
            {{-- <th>Created By</th> --}}

            <th>Action</th>
        </tr>
    </thead>

    <tbody id="filter-result">
        @php
        $x = 1;
        @endphp

        @foreach($data as $cust)
        <tr class="">
            <td>{{$x++}}</td>
            <td>
                <a href="{{route('mycalls.viewcust',$cust->id)}}">
                    <strong>{{$cust->company_name}}</strong>
                </a>
        </td>
            <td>
                {{$cust->contact_PersonName}}
            </td>
            <td>{{$cust->mobile_no}}</td>
            <td>{{$cust->email_id}}</td>
            <td>
                <span class="label label-inverse">
                    {{ $cust->status['callStatus'] ?? 'not available' }}
                </span>
            </td>
            <td>
                {{ date('d-M-Y',strtotime($cust->created_at)) }}
            </td>
            <td class="text-center">
                <a href="{{route('customerList.edit',$cust->id )}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-alt"></i> Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<script>
    $(document).ready(function() {
        $('#datatable').DataTable();
    } );
</script>
