<table class="table table-striped table-bordered table-hover" id="datatable">
    <thead class="thead-light">
        <tr>
            <th>Account</th>
            <th>Opportunity</th>
            <th>Amount</th>
            <th>Closing Date</th>
            <th>Stage</th>
            <th>Location</th>
            <th>Sales Executive</th>
            <th>Probability</th>
            <th>Created on</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $oppt)
        <tr>
            <td><a href="/account/{{ $oppt->account['id'] }}">{{ $oppt->account['name'] }}</a></td>
            <td>
                <a href="/opportunities/{{ $oppt->id }}"> {{ $oppt->name }}</a>
            </td>
            <td>{{ $oppt->amount }}</td>
            <td>{{ date('d / m / Y', strtotime($oppt->close_date)) }}</td>
            <td>{{ $oppt->stage }}</td>
            <td>{{ $oppt->account['bill_city'] }}</td>
            <td>{{ $oppt->owner['first_name'] }} {{ $oppt->owner['last_name'] }}</td>
            <td>{{ $oppt->probability ?? '00' }} % </td>
            <td>{{ date('d / m / Y h:i a', strtotime($oppt->created_at)) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<script>
    $(document).ready(function() {
        $('#datatable').DataTable();
    } );
    </script>
