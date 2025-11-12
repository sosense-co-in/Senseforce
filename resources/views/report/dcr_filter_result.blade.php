<table class="table table-striped table-hover" id="datatable">
    <thead class="thead-light">
        <tr>
            <th>Date</th>
            <th>Account Name</th>
            <th>Account Type</th>
            <th>Address</th>
            <th>Activity</th>
            <th>Subject</th>
            <th>Call Type</th>
            <th>Task Priority</th>
            <th>Due Date</th>
            <th>Meeting Date</th>
            <th>Meeting Location</th>
            <th>Status</th>
            <th>Contact Person</th>
            <th>Department</th>
            <th>Contact No</th>
            <th>Owner</th>
            <th>Created_at</th>
            <th>Updated_at</th>
            <th>Remark</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($records as $item)
        <tr>
            <td>{{ date('d/m/Y',strtotime($item->created_at )) }}</td>
            <td>
                @if (isset($item->new_callable))
                    @if ($item->new_callable_type == 'App\Lead')
                        {{ $item->new_callable['company_name'] }}

                    @else

                    <a href="/account/{{ $item->new_callable->account['id'] }}">{{ $item->new_callable->account['name'] }}</a>
                    @endif
                @elseif(isset($item->meetingable))
                    @if ($item->meetingable_type == 'App\Lead')
                        {{  $item->meetingable['company_name'] }}

                    @else

                    <a href="/account/{{ $item->meetingable->account['id'] }}">{{ $item->meetingable->account['name'] ?? $item->meetingable['company_name'] }}</a>
                    @endif
                @else
                    @if ($item->taskable_type == 'App\Lead')
                        {{ $item->taskable['company_name'] }}
                    @else
                        <a href="/account/{{ $item->taskable->account['id'] }}">{{ $item->taskable->account['name']}}</a>
                    @endif
                @endif
            </td>
            <td>
                @if (isset($item->new_callable))
                    {{ $item->new_callable->account['type'] ?? 'Lead'}}
                @elseif(isset($item->meetingable))
                    {{ $item->meetingable->account['type'] ?? 'Lead'}}
                @else
                    {{ $item->taskable->account['type'] ?? 'Lead'}}
                @endif
            </td>
            <td >
                @if (isset($item->new_callable))
                    {{ $item->new_callable['mail_addr'] ?? 'NA' }}<br>
                    {{ $item->new_callable['mail_city'] }}<br>
                    {{ $item->new_callable['mail_zip'] }}
                @elseif(isset($item->meetingable))
                    {{ $item->meetingable['mail_addr'] ?? 'NA' }}<br>
                    {{ $item->meetingable['mail_city'] }}<br>
                    {{ $item->meetingable['mail_zip'] }}
                @else
                    {{ $item->taskable['mail_addr']?? 'NA' }}<br>
                    {{ $item->taskable['mail_city'] }}<br>
                    {{ $item->taskable['mail_zip'] }}
                @endif
            </td>
            <td>
                @if (isset($item->new_callable))
                {{ 'Call' }}
                @elseif(isset($item->meetingable))
                {{ 'Meeting' }}
                @else
                {{ 'Task' }}
                @endif
            </td>
            <td>
                @if (isset($item->new_callable))
                    <a href="/calls/{{ $item->id }}">{{ $item->subject }}</a>
                @elseif(isset($item->meetingable))
                    <a href="/meetings/{{ $item->id }}">{{ $item->subject }}</a>
                @else
                    <a href="/tasks/{{ $item->id }}">{{ $item->subject }}</a>
                @endif
            </td>
            <td>
                @if (isset($item->new_callable))
                {{ $item->type }}
                @else
                {{ '--' }}
                @endif
            </td>
            <td>
                @if (isset($item->taskable))
                {{ $item->priority }}
                @else
                {{ '--' }}
                @endif
            </td>
            <td>
                @if (isset($item->taskable))
                {{ date('d/m/Y',strtotime($item->due_date)) }}
                @else
                {{ '--' }}
                @endif
            </td>
            <td>
                @if (isset($item->meetingable))
                    {{ date('d/m/Y h:i a',strtotime($item->start)) }}
                @else
                {{ '--' }}
                @endif
            </td>
            <td>
                @if (isset($item->meetingable))
                    {{ $item->location }}
                @else
                {{ '--' }}
                @endif
            </td>
            <td>
                {{ $item->status }}
            </td>
            <td>
                @if (isset($item->new_callable))
                    @if ($item->new_callable_type == 'App\Lead')
                    <a href="/lead/{{ $item->new_callable['id'] }}">{{ $item->new_callable['salutation'] }} {{ $item->new_callable['first_name'] }} {{ $item->new_callable['last_name'] }}</a>

                    @else

                    <a href="/contact/{{ $item->new_callable['id'] }}">{{ $item->new_callable['salutation'] }} {{ $item->new_callable['first_name'] }} {{ $item->new_callable['last_name'] }}</a>
                    @endif
                @elseif(isset($item->meetingable))
                    @if ($item->meetingable_type == 'App\Lead')
                    <a href="/Lead/{{ $item->meetingable['id'] }}">{{ $item->meetingable['salutation'] }} {{ $item->meetingable['first_name'] }} {{ $item->meetingable['last_name'] }}</a>

                    @else

                    <a href="/contact/{{ $item->meetingable['id'] }}">{{ $item->meetingable['salutation'] }} {{ $item->meetingable['first_name'] }} {{ $item->meetingable['last_name'] }}</a>
                    @endif
                @else
                    @if ($item->taskable_type == 'App\Lead')
                    <a href="/Lead/{{ $item->taskable['id'] }}">{{ $item->taskable['salutation'] }} {{ $item->taskable['first_name'] }} {{ $item->taskable['last_name'] }}</a>

                    @else

                    <a href="/contact/{{ $item->taskable['id'] }}">{{ $item->taskable['salutation'] }} {{ $item->taskable['first_name'] }} {{ $item->taskable['last_name'] }}</a>
                    @endif
                @endif
            </td>
            <td>
                @if (isset($item->new_callable))
                    {{ $item->new_callable['title'] }}
                @elseif(isset($item->meetingable))
                    {{ $item->meetingable['title'] }}
                @else
                    {{ $item->taskable['title'] }}
                @endif
            </td>
            <td>
                @if (isset($item->new_callable))
                    {{ $item->new_callable['mobile'] }}
                @elseif(isset($item->meetingable))
                    {{ $item->meetingable['mobile'] }}
                @else
                    {{ $item->taskable['mobile'] }}
                @endif
            </td>
            <td>
                @if (isset($item->new_callable))
                    {{ $item->new_callable->owner['first_name'] }}
                @elseif(isset($item->meetingable))
                    {{ $item->meetingable->owner['first_name'] }}
                @else
                    {{ $item->taskable->owner['first_name'] }}
                @endif
            </td>
            <td>
                {{ date('d/m/Y h:i a',strtotime($item->created_at)) }}
            </td>
            <td>
                {{ date('d/m/Y h:i a',strtotime($item->updated_at)) }}
            </td>
            <td>
                {{ $item->description }}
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
