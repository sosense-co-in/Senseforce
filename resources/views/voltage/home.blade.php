@extends('layouts.master')
@section('title', 'Dashboard')

@section('styles')
    <link rel="stylesheet" href="/vendor/chart/radial/css/radial.css" type="text/css" media="all">
@endsection
@section('content')
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <div class="d-inline">
                        <h4>Welcome {{ Auth::user()->first_name }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        {{-- <li class="breadcrumb-item"><a href="#!">D</a> </li> --}}
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        @if (!Auth::user()->hasRole('Admin|Manager'))
            <div class="row ">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-c-yellow text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Total Accounts</p>
                                    <h4 class="m-b-0">{{ $myAccount ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="feather icon-grid f-50 text-c-yellow"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-c-green text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Total Contacts</p>
                                    <h4 class="m-b-0">{{ $myContacts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="feather icon-book f-50 text-c-green"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card  bg-c-pink text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Opportunities</p>
                                    <h4 class="m-b-0">{{ $myOppts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="feather icon-star f-50 text-c-pink"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-c-blue text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Quotations</p>
                                    <h4 class="m-b-0">{{ $myQuotes ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="feather icon-file f-50 text-c-blue"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-left ">
                                <h5>Calls Created</h5>
                            </div>
                        </div>
                        <div class="card-block-big">
                            <div id="calls-created" style="height: 370px"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feed-card" style="max-height: 500px">
                        <div class="card-header">
                            <h5>Today's Followup Calls</h5>
                        </div>
                        <div class="card-block">
                            @if (count($myFollowups) > 0)

                                @foreach ($myFollowups as $call)
                                    <div class="row ">
                                        <div class="col-auto pt-3 p-r-0">
                                            <i
                                                class="feather icon-phone {{ $call->is_followed ? 'bg-simple-c-blue' : 'bg-inverse' }}  feed-icon"></i>
                                        </div>
                                        <div class="col">
                                            <h6 class="m-b-5">{{ Str::limit($call->subject, 25, '...') }} <a
                                                    href="/followup-status/{{ $call->id }}"><span
                                                        class="float-right pcoded-badge label  {{ $call->is_followed ? 'label-success' : 'label-danger' }}"
                                                        data-toggle="tooltip"
                                                        data-original-title="Change status">{{ $call->is_followed ? 'Followed' : 'Not followed' }}</span></a>
                                            </h6>
                                            <p class=" m-b-0">To <a
                                                    href="/contact/{{ $call->contact_id }}">{{ $call->contact->first_name }}
                                                    {{ $call->contact->last_name }}</a> from <a
                                                    href="/account/{{ $call->contact->account_id }}">
                                                    {{ $call->contact->account->name }}</a></p>
                                            {{-- <p class="text-c-pink m-b-0"> Due in {{ date('d M', strtotime($call->followup_date)) }} {{ $call->followup_time }}</p> --}}
                                            <p class="m-b-0 text-danger"><i>Due in<strong>
                                                        {{ $call->followup_time }}</strong></i></p>
                                        </div>

                                    </div>
                                    <hr>
                                @endforeach
                                <div class="text-center">
                                    <a href="/followup-list" class="b-b-primary text-primary">View all</a>
                                </div>
                            @else
                                <h6>No follow up Calls</h6>
                            @endif

                        </div>

                    </div>
                </div>
                <div class="col-xl-6 col-md-6">
                    <div class="card feed-card">
                        <div class="card-header">
                            <h5>Upcoming Meetings </h5>
                            <a href="/meetings" class="float-right b-b-primary text-primary">View All</a>
                        </div>
                        <div class="card-block" id="meeting-list">

                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-6">
                    <div class="card feed-card">
                        <div class="card-header">
                            <h5>Upcoming Task</h5>
                            <a href="/tasks" class="float-right b-b-primary text-primary">View All</a>
                        </div>
                        <div class="card-block" id="task-list">

                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-12">
                    <!-- To Do List card start -->
                    <div class="card">
                        <div class="card-header">
                            <h5>To Do List
                            </h5>
                            <label class="label label-success">Today</label>
                            <a href="/todo" class="float-right">View all</a>
                        </div>
                        <div class="card-block">
                            @if (count($todos) > 0)
                                <div class="new-task">
                                    @foreach ($todos as $todo)
                                        <div class="to-do-list">
                                            <div
                                                class="checkbox-fade fade-in-{{ $todo->is_complete ? 'success' : 'primary' }}">
                                                <label class="check-task {{ $todo->is_complete ? 'done-task' : '' }}">
                                                    <input type="checkbox" class="todo-checkbox"
                                                        id="{{ $todo->id }}" value=""
                                                        {{ $todo->is_complete ? 'checked' : '' }}>
                                                    <span class="cr">
                                                        <i class="cr-icon icofont icofont-ui-check txt-primary"></i>
                                                    </span>
                                                    <span>{{ $todo->subject }}</span>
                                                    {{-- <span><i>{{ $todo->updated_at->diffForHumans() }}</i></span> --}}
                                                </label>
                                            </div>
                                            <div class="f-right">
                                                <span><i>
                                                        Due on
                                                        {{ \Carbon\Carbon::parse($todo->due_date)->format('d M') }}</i>
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <h5>No todo found</h5>
                            @endif
                        </div>
                    </div>
                    <!-- To Do List card end -->
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-c-yellow text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Total Accounts</p>
                                    <h4 class="m-b-0">{{ $allAccounts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="feather icon-grid f-50 text-c-yellow"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-c-green text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Total Contacts</p>
                                    <h4 class="m-b-0">{{ $myContacts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="feather icon-book f-50 text-c-green"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card  bg-c-pink text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Opportunities</p>
                                    <h4 class="m-b-0">{{ $myOppts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="feather icon-star f-50 text-c-pink"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-c-blue text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Quotations</p>
                                    <h4 class="m-b-0">{{ $myQuotes ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="feather icon-file f-50 text-c-blue"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-left ">
                                <h5>Sales Funnel</h5>
                            </div>
                        </div>
                        <div class="card-block-big">
                            {{-- <div id="monthly-graph" style="height:250px"></div> --}}
                            <div id="chartdiv" style="height:300px"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-left ">
                                <h5>Calls Created</h5>
                            </div>
                        </div>
                        <div class="card-block-big">
                            <div id="calls-created" style="height: 300px"></div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Opportinities Created</h5>
                </div>
                <div class="card-body">
                    <div id="oppts-created" style="height: 400px"></div>
                </div>
            </div>
        </div> --}}
                @if (count($opptsToClose) > 0)
                    <div class="col-xl-6 col-md-12">
                        <div class="card table-card">
                            <div class="card-header">
                                <h5>Top Opportunities to close</h5>
                            </div>
                            <div class="card-block" style="height: 300px">
                                <div class="table-responsive">
                                    <table class="table table-hover table-borderless">
                                        <thead>
                                            <tr>
                                                <th>Status</th>
                                                <th>Opportunities</th>
                                                <th>Amount</th>
                                                <th>Owner</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($opptsToClose as $oppt)
                                                <tr>
                                                    <td><label for=""
                                                            class="label label-info">{{ $oppt->stage }}</label></td>
                                                    <td>
                                                        <a href="/opportunities/{{ $oppt->id }}">
                                                            {{ $oppt->name }}</a>
                                                    </td>
                                                    <td>{{ $oppt->amount }}</td>
                                                    <td>{{ $oppt->owner['first_name'] }}</td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                {{-- <div class="col-xl-3 col-md-12">
            <div class="card feed-card" style="height: 380px">
                <div class="card-header">
                    <h5>Meeting List</h5>
                </div>
                <div class="card-block" id="meeting-list">

                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-12">
            <div class="card feed-card" style="height: 380px">
                <div class="card-header">
                    <h5>Task List</h5>
                </div>
                <div class="card-block">
                    <div class="row m-b-25">
                        <div class="col-auto p-r-0">
                            <img src="../images/01.jpg" alt="" class="img-fluid img-50">
                        </div>
                        <div class="col">
                            <h6 class="m-b-5">ABC</h6>
                            <p class="text-c-pink m-b-0">Dua Date:02-02-2020</p>
                        </div>
                        </div>
                        <div class="row m-b-25">
                            <div class="col-auto p-r-0">
                                <img src="../images/02.jpg" alt="" class="img-fluid img-50">
                            </div>
                            <div class="col">
                                <h6 class="m-b-5">New</h6>
                                <p class="text-c-pink m-b-0">Dua Date:02-02-2020</p>
                            </div>
                        </div>
                        <div class="row m-b-25">
                            <div class="col-auto p-r-0">
                                <img src="../images/03.jpg" alt="" class="img-fluid img-50">
                            </div>
                            <div class="col">
                                <h6 class="m-b-5">PQR</h6>
                                <p class="text-c-pink m-b-0">Dua Date:02-02-2020</p>
                            </div>
                        </div>
                </div>
            </div>
        </div> --}}
                {{-- <div class="col-xl-4 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Team Members</h5>
                </div>
                <div class="card-block user-box">
                    @if (!empty($emp->managees))
                    @foreach ($emp->managees as $managee)
                        <div class="media m-b-10">
                            <a class="media-left" href="#!">
                                <img class="media-object img-radius" src="{{(isset($managee->profile_image))? $managee->profile_image : '/images/avatar.jpg'}}" >
                            </a>
                            <div class="media-body">
                                <div class="chat-header">{{$managee->first_name}} {{$managee->last_name}}</div>
                                <div class="text-muted social-designation">{{$managee->designation['name']}}</div>
                            </div>
                        </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div> --}}
                <div class="col-xl-4 col-md-12">
                    <div class="card p-4" style="height:372px;width: 515px;">
                        <h5>Quotation Status Overview</h5>
                        <div class="d-flex h-100 align-items-center">
                            <div style="flex:1; display:flex; align-items:center; justify-content:center; height:100%;">
                                <canvas id="quotationStatusChart"
                                    style="height:240px; width:100%; max-width:160px; min-width:0;"></canvas>
                            </div>
                            <div class="d-flex flex-column justify-content-center align-items-start ps-3"
                                style="height:240px; min-width:120px;">
                                @php
                                    $total = array_sum($statusCounts);
                                @endphp
                                @foreach ($statusCounts as $status => $count)
                                    <span class="small mb-2">
                                        {{ $status }}:
                                        <strong>{{ $total > 0 ? round(($count / $total) * 100) : 0 }}%</strong>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
        @endif


    </div>
    </div>
@section('scripts')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const statusCounts = @json($statusCounts);

        const ctx = document.getElementById('quotationStatusChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: Object.keys(statusCounts),
                datasets: [{
                    label: 'Quotation Status',
                    data: Object.values(statusCounts),
                    backgroundColor: [
                        '#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false // Hide legend in chart, use custom legend
                    },
                    title: {
                        display: true,
                        text: 'Quotations by Status'
                    }
                }
            }
        });

        // Redirect to quotations index with status filter on pie segment click
        document.getElementById('quotationStatusChart').onclick = function(evt) {
            const points = chart.getElementsAtEventForMode(evt, 'nearest', {
                intersect: true
            }, true);
            if (points.length) {
                const idx = points[0].index;
                const status = chart.data.labels[idx];
                window.location.href = '/quotations?status=' + encodeURIComponent(status);
            }
        };
    </script>


    <!-- Resources -->
    <script src="https://www.amcharts.com/lib/4/core.js"></script>
    <script src="https://www.amcharts.com/lib/4/charts.js"></script>
    <script src="https://www.amcharts.com/lib/4/themes/spiritedaway.js"></script>
    <script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>
    <script src="/vendor/dashboard/custom-dashboard.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/themes/frozen.js"></script>

@endsection
@endsection
