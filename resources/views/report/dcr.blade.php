@extends('layouts.master')
@section('title', 'DCR')
@section('style')

    <style>
    #overlay {
  background: rgb(104, 104, 109);
  width: 100%;
  height: 100%;
  position: absolute;
  top: 0;
  left: 0;
  opacity: .2;
  z-index: 1000;
}
</style>
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Daily Call Report</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">
                        DCR</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
    <div class="container_fluid px-2">
        <div class="card">
            <div class="card-header">
                <h5>Report: Calls,Tasks and Meeting</h5>
            </div>
            <div class="card-body">
                <h6>Search By Filter</h6>
                <div class="row">
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="period"><i class="icofont icofont-clock-time"></i> By Time Period</label>
                            <select id="period" class="form-control" name="period">
                                <option value="">All</option>
                                <option value="today">Today</option>
                                <option value="yesterday">Yesterday</option>
                                <option value="week">This Week</option>
                                <option value="month">This Month</option>
                                <option value="custom">Custom Date</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3 d-none" id="date-picker">
                        <div class="form-group">
                            <label for="custom-date"><i class="icofont icofont-clock-time"></i> Select Date</label>
                            <input id="custom-date" class="form-control datepicker" type="text" name="">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        @hasanyrole('Admin|Manager')
                        <div class="form-group">
                            <label for="sales_person"> <i class="fa fa-user"></i> By Sales Person</label>
                            <select id="sales_person" class="form-control" name="sales_person">
                                <option value="">All</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->first_name." ".$user->last_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        @endhasanyrole
                    </div>

                </div>
                <div id="overlay" class="d-none">
                    <div class="preloader3  loader-block">
                        <div class="circ1"></div>
                        <div class="circ2"></div>
                        <div class="circ3"></div>
                        <div class="circ4"></div>
                        </div>
                </div>
                <div class="table-responsive" id="filter-result">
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
                                        @if (isset($item->taskable) && isset($item->taskable->account))
                                            <a href="/account/{{ $item->taskable->account['id'] }}">{{ $item->taskable->account['name'] }}</a>
                                        @else
                                            {{ '--' }}
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    @if (isset($item->new_callable))
                                        {{ $item->new_callable->account['type'] ?? '--'}}
                                    @elseif(isset($item->meetingable))
                                        {{ $item->meetingable->account['type'] ?? '--'}}
                                    @else
                                        {{ $item->taskable->account['type'] ?? '--'}}
                                    @endif
                                </td>
                                <td>
                                    @if (isset($item->new_callable))
                                        {{ $item->new_callable['mail_addr'] ?? 'NA' }}<br>
                                        {{ $item->new_callable['mail_city'] ?? '' }}<br>
                                        {{ $item->new_callable['mail_zip'] ?? '' }}
                                    @elseif(isset($item->meetingable))
                                        {{ $item->meetingable['mail_addr'] ?? 'NA' }}<br>
                                        {{ $item->meetingable['mail_city'] ?? '' }}<br>
                                        {{ $item->meetingable['mail_zip'] ?? '' }}
                                    @elseif(isset($item->taskable))
                                        {{ $item->taskable['mail_addr'] ?? 'NA' }}<br>
                                        {{ $item->taskable['mail_city'] ?? '' }}<br>
                                        {{ $item->taskable['mail_zip'] ?? '' }}
                                    @else
                                        NA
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
                                        @if (isset($item->taskable) && isset($item->taskable['id']))
                                            <a href="/contact/{{ $item->taskable['id'] }}">{{ $item->taskable['salutation'] ?? '' }} {{ $item->taskable['first_name'] ?? '' }} {{ $item->taskable['last_name'] ?? '' }}</a>
                                        @else
                                            {{ '--' }}
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    @if (isset($item->new_callable))
                                        {{ $item->new_callable['title'] }}
                                    @elseif(isset($item->meetingable))
                                        {{ $item->meetingable['title'] }}
                                    @else
                                        @if (isset($item->taskable) && isset($item->taskable['title']))
                                            {{ $item->taskable['title'] }}
                                        @else
                                            {{ '--' }}
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    @if (isset($item->new_callable))
                                        {{ $item->new_callable['mobile'] }}
                                    @elseif(isset($item->meetingable))
                                        {{ $item->meetingable['mobile'] }}
                                    @elseif(isset($item->taskable) && isset($item->taskable['mobile']))
                                        {{ $item->taskable['mobile'] }}
                                    @else
                                        {{ '--' }}
                                    @endif
                                </td>
                                <td>
                                    @if (isset($item->new_callable))
                                        {{ $item->new_callable->owner['first_name'] }}
                                    @elseif(isset($item->meetingable))
                                        {{ $item->meetingable->owner['first_name'] }}
                                    @elseif(isset($item->taskable) && isset($item->taskable->owner))
                                        {{ $item->taskable->owner['first_name'] }}
                                    @else
                                        {{ '--' }}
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>


    $(function(){
        var postData = {
            'salesPerson':'',
            'customDate':'',
            'period':''
        };

        var salesPerson = $('#sales_person');
        var customDate = $('#custom-date');
        var period = $('#period');

        salesPerson.on('change',function(){
            postData.salesPerson = $(this).val();
            postData.customDate = customDate.val();
            postData.period = period.val();
            if (postData.period !== 'custom') {
                postData.customDate = '';
            }
            // console.log(postData);
            fetchData(postData);
        })

        customDate.on('change',function(){
            postData.customDate = $(this).val();
            postData.salesPerson = salesPerson.val();
            postData.period = period.val();

            // console.log(postData);

            fetchData(postData);
        })
        period.on('change',function(){
            postData.period = $(this).val();
            postData.salesPerson = salesPerson.val();
            postData.customDate = customDate.val();

            if (postData.period == 'custom') {
                $('#date-picker').removeClass('d-none');
            }else{
                postData.customDate = '';
                $('#date-picker').addClass('d-none');
            }
            // console.log(postData);

            fetchData(postData);
        })
        function fetchData(postData){
            console.log(postData);
            $.ajax({
                'type':'GET',
                'url':'/dcr-filter',
                'data':postData,
                beforeSend:function(){
                    $('#overlay').removeClass('d-none');
                },
                success:function(result){
                    // console.log(result);
                    $('#filter-result').html(result);

                },
                complete:function(){
                    $('#overlay').addClass('d-none');
                },
                error:function(err){
                    console.error(err);

                }
            })
        }

        $('#sales_person').select2({
                multiple: false,
            });
    });
</script>
@endsection
