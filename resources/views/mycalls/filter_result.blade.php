<table class="table table-bordered table-striped table-hover" id="datatable">
    <thead>
        <tr class="text-center">
            <th>Sr.No</th>
            <th>Call Date</th>
            <th>Subject</th>
            <th>Contact Details</th>
            <th>Contact No.</th>
            <th>Status</th>
            @hasanyrole('Admin|Manager')
            <th>Created By</th>
            @endhasanyrole
            <th>Created at</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody id="filter-result">
        @php
            $x = 1;
        @endphp

        @foreach($data as $mycall)
        <tr class="">
            <td>{{$x++}}</td>
            <td>
                <a href="{{route('mycalls.show',$mycall->id )}}">{{ date('d-M-Y',strtotime($mycall->call_date))  }}</a>
            </td>
            @if($mycall->subject)
                <td>
                    <a href="{{route('mycalls.show',$mycall->id )}}">
                        {{$mycall->subject}}
                    </a>
                </td>
            @else
                <td>---------</td>
            @endif

            @if($mycall->customer->contact_PersonName)
            <td>
                <a href="{{route('mycalls.viewcust',$mycall->fk_cust_id )}}">
                    {{$mycall->customer->company_name}}
                    <br>
                    {{$mycall->customer->contact_PersonName}}
                </a>
            </td>
            @else
            <td>---------</td>
            @endif

            @if($mycall->customer->mobile_no)
                <td>{{$mycall->customer->mobile_no}}</td>
            @else
                <td>---------</td>
            @endif

            @if($mycall->callstatus->callStatus)
                <td>{{$mycall->callstatus->callStatus}}</td>
            @else
                <td>---------</td>
            @endif
            @hasanyrole('Admin|Manager')
            <td>
                <div class=""> {{$mycall->user->first_name}} </div>
            </td>
            @endhasanyrole
            <td> {{ date('d-M-Y, h:i a',strtotime($mycall->created_at)) }} </td>
            <td>
                <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="View" href="{{route('mycalls.show',$mycall->id )}}" >
                <i class="fa fa-eye"></i></a>
                <a data-toggle="tooltip" data-placement="top" data-original-title="Edit"
                    href="{{route('mycalls.edit',$mycall->id)}}" ><i class="ti-pencil"></i></a>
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
