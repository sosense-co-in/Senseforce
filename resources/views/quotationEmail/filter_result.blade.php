<table class="table table-light table-striped" id="datatable">
    <thead class="thead-light">
        <tr>
            <th>#</th>
            <th>Date</th>
            <th>Customer Name</th>
            <th>Subject</th>
            <th>Quotation No</th>
            @hasanyrole('Admin|Manager')
            <th>Sent by</th>
            @endhasanyrole
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($emails as $email)
        <tr>
            <td>1</td>
        <td>{{ $email->created_at->format('d M Y')}} <br> {{ $email->created_at->diffForHumans()}}</td>
        <td>{{ $email->customer->company_name }}</td>
            <td>
                <a href="{{route('email.read',$email->id)}}">
                    {{ $email->subject }}
                </a>
            </td>
            <td>{{ $email->quotation_no }}</td>
            @hasanyrole('Admin|Manager')
            <td>{{ $email->sentBy->first_name }}</td>
            @endhasanyrole
            <td>
                <a data-toggle="tooltip" data-placement="top" data-original-title="Read Email" href="{{route('email.read',$email->id)}}" >
                    <i class="fa fa-eye"></i></a>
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
