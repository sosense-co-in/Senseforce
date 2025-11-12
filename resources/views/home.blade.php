@extends('layouts.master')
@section('title', 'Dashboard')

@section('styles')
    <link rel="stylesheet" href="/vendor/chart/radial/css/radial.css" type="text/css" media="all">
    <style>
        /* Page load animation */
        .page-body {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Enhanced dashboard tiles */
        .dashboard-tile {
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-radius: 12px;
            transform: translateY(0);
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-tile::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .dashboard-tile:hover, .dashboard-tile:focus {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        
        .dashboard-tile:hover::before {
            opacity: 1;
        }
        
        .dashboard-tile .card-block {
            transition: transform 0.3s ease;
        }
        
        .dashboard-tile:hover .card-block {
            transform: scale(1.03);
        }

        /* Enhanced buttons */
        .btn-outline-secondery {
            border-color: #ddd;
            color: #666;
            background: #fff;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-outline-secondery::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%, -50%);
            transform-origin: 50% 50%;
        }
        
        .btn-outline-secondery:hover, .btn-outline-secondery.active {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.25);
        }
        
        .btn-outline-secondery:hover::after {
            animation: ripple 0.6s ease-out;
        }
        
        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }

        /* List item animations */
        .feed-card .row {
            transition: all 0.3s ease;
            transform: translateX(0);
        }
        
        .feed-card .row:hover {
            transform: translateX(5px);
            background-color: rgba(0, 123, 255, 0.05);
            border-radius: 8px;
        }
        
        .feed-card hr {
            transition: all 0.3s ease;
            margin: 8px 0;
        }
        
        .feed-card .row:hover + hr {
            opacity: 0.5;
        }

        /* Todo list animations */
        .to-do-list {
            transition: all 0.3s ease;
            padding: 8px;
            border-radius: 8px;
        }
        
        .to-do-list:hover {
            background-color: rgba(0, 123, 255, 0.05);
            transform: translateX(3px);
        }
        
        .checkbox-fade {
            transition: all 0.3s ease;
        }
        
        .checkbox-fade:hover {
            transform: scale(1.02);
        }

        /* Table row animations */
        .table-hover tbody tr {
            transition: all 0.3s ease;
        }
        
        .table-hover tbody tr:hover {
            transform: translateX(3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        /* Responsive adjustments */
        @media (max-width: 767px) {
            .dashboard-tile {
                margin-bottom: 16px;
            }
            
            .dashboard-tile:hover {
                transform: translateY(-2px) scale(1.01);
            }
            
            .feed-card .row:hover {
                transform: translateX(2px);
            }
        }
    </style>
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
                            <a href="/home"> <i class="fas fa-home"></i> </a>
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
                {{-- Tiles for both user types --}}
                <div class="col-xl-3 col-md-6 col-12 mb-3">
                    <div class="card bg-c-yellow text-white dashboard-tile" tabindex="0"
                        onclick="window.location.href='/accounts'" title="View Accounts">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Total Accounts</p>
                                    <h4 class="m-b-0">{{ isset($myAccount) ? $myAccount : ($allAccounts ?? '0') }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="fas fa-th-large f-50 text-c-yellow"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12 mb-3">
                    <div class="card bg-c-green text-white dashboard-tile" tabindex="0"
                        onclick="window.location.href='/contacts'" title="View Contacts">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Total Contacts</p>
                                    <h4 class="m-b-0">{{ $myContacts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="fas fa-address-book f-50 text-c-green"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12 mb-3">
                    <div class="card bg-c-pink text-white dashboard-tile" tabindex="0"
                        onclick="window.location.href='/opportunities'" title="View Opportunities">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Opportunities</p>
                                    <h4 class="m-b-0">{{ $myOppts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="fas fa-star f-50 text-c-pink"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12 mb-3">
                    <div class="card bg-c-blue text-white dashboard-tile" tabindex="0"
                        onclick="window.location.href='/quotations'" title="View Quotations">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Quotations</p>
                                    <h4 class="m-b-0">{{ $myQuotes ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="fas fa-file-alt f-50 text-c-blue"></i>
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
                                                class="fas fa-phone {{ $call->is_followed ? 'bg-simple-c-blue' : 'bg-inverse' }} feed-icon"></i>
                                        </div>
                                        <div class="col">
                                            <h6 class="m-b-5">{{ Str::limit($call->subject, 25, '...') }} <a
                                                    href="/followup-status/{{ $call->id }}"><span
                                                        class="float-right pcoded-badge label {{ $call->is_followed ? 'label-success' : 'label-danger' }}"
                                                        data-toggle="tooltip"
                                                        data-original-title="Change status">{{ $call->is_followed ? 'Followed' : 'Not followed' }}</span></a>
                                            </h6>
                                            <p class="m-b-0">To <a
                                                    href="/contact/{{ $call->contact_id }}">{{ $call->contact->first_name }}
                                                    {{ $call->contact->last_name }}</a> from <a
                                                    href="/account/{{ $call->contact->account_id }}">
                                                    {{ $call->contact->account->name }}</a></p>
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
                            <h5>Upcoming Meetings</h5>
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
                            <h5>To Do List</h5>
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
                                                </label>
                                            </div>
                                            <div class="f-right">
                                                <span><i>Due on
                                                        {{ \Carbon\Carbon::parse($todo->due_date)->format('d M') }}</i></span>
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
                {{-- Tiles for both user types --}}
                <div class="col-xl-3 col-md-6 col-12 mb-3">
                    <div class="card bg-c-yellow text-white dashboard-tile" tabindex="0"
                        onclick="window.location.href='/accounts'" title="View Accounts">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Total Accounts</p>
                                    <h4 class="m-b-0">{{ $allAccounts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="fas fa-th-large f-50 text-c-yellow"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12 mb-3">
                    <div class="card bg-c-green text-white dashboard-tile" tabindex="0"
                        onclick="window.location.href='/contacts'" title="View Contacts">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Total Contacts</p>
                                    <h4 class="m-b-0">{{ $myContacts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="fas fa-address-book f-50 text-c-green"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12 mb-3">
                    <div class="card bg-c-pink text-white dashboard-tile" tabindex="0"
                        onclick="window.location.href='/opportunities'" title="View Opportunities">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Opportunities</p>
                                    <h4 class="m-b-0">{{ $myOppts ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="fas fa-star f-50 text-c-pink"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12 mb-3">
                    <div class="card bg-c-blue text-white dashboard-tile" tabindex="0"
                        onclick="window.location.href='/quotations'" title="View Quotations">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col">
                                    <p class="m-b-5">Quotations</p>
                                    <h4 class="m-b-0">{{ $myQuotes ?? '0' }}</h4>
                                </div>
                                <div class="col col-auto text-right">
                                    <i class="fas fa-file-alt f-50 text-c-blue"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-left">
                                <h5>Sales Funnel</h5>
                            </div>
                            {{-- Sales Funnel Card: Update status filter icons to redirect --}}
                            <div class="card-header-right">
                                <div class="btn-group" role="group" aria-label="Status filters">
                                    <button type="button" class="btn btn-sm btn-outline-secondery"
                                        title="Universe"
                                        onclick="window.location.href='/platform?funnel=universe'">
                                        <i class="fas fa-globe"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondery"
                                        title="Market"
                                        onclick="window.location.href='/platform?funnel=market'">
                                        <i class="fas fa-shopping-cart"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondery"
                                        title="Working"
                                        onclick="window.location.href='/platform?funnel=working'">
                                        <i class="fas fa-briefcase"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondery"
                                        title="Buying"
                                        onclick="window.location.href='/platform?funnel=buying'">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-block-big">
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
                                                        <a
                                                            href="/opportunities/{{ $oppt->id }}">{{ $oppt->name }}</a>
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

                    <div class="col-xl-6 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Quotation Status Overview</h5>
                            </div>
                            <div class="card-block">
                                <div id="quotationStatusChart" style="width: 100%; height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<!-- Styles for Calls Created Chart -->
<style>
#calls-created {
  width: 100%;
  height: 300px;
}
</style>

<!-- amCharts 5 Resources -->
<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
<script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>

<script>
am5.ready(function() {
    var root = am5.Root.new("calls-created");
    root.setThemes([am5themes_Animated.new(root)]);

    // Create chart with rotated axes
    var chart = root.container.children.push(am5xy.XYChart.new(root, {
      panX: true,
      panY: true,
      wheelX: "panX",
      wheelY: "zoomY",
      layout: root.verticalLayout
    }));

    // Create Y axis (categories)
    var yRenderer = am5xy.AxisRendererY.new(root, { minGridDistance: 20, inversed: true });
    var yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
      maxDeviation: 0.3,
      categoryField: "month",
      renderer: yRenderer,
      tooltip: am5.Tooltip.new(root, {})
    }));

    // Create X axis (values)
    var xRenderer = am5xy.AxisRendererX.new(root, { strokeOpacity: 0.1 });
    var xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
      maxDeviation: 0.3,
      renderer: xRenderer
    }));

    // Create series
    var series = chart.series.push(am5xy.ColumnSeries.new(root, {
      name: "Calls",
      xAxis: xAxis,
      yAxis: yAxis,
      valueXField: "calls",
      sequencedInterpolation: true,
      categoryYField: "month",
      tooltip: am5.Tooltip.new(root, {
        labelText: "{categoryY}: {valueX}"
      })
    }));

    series.columns.template.setAll({
      cornerRadiusTR: 8,
      cornerRadiusBR: 8,
      strokeOpacity: 0
    });
    series.columns.template.adapters.add("fill", function(fill, target) {
      return chart.get("colors").getIndex(series.columns.indexOf(target));
    });
    series.columns.template.adapters.add("stroke", function(stroke, target) {
      return chart.get("colors").getIndex(series.columns.indexOf(target));
    });

    // Fetch data via AJAX and set to chart
    fetch('/get-call-report')
      .then(response => response.json())
      .then(data => {
        // Data should be [{month: "Jan-2024", calls: 10}, ...]
        yAxis.data.setAll(data);
        series.data.setAll(data);
      });

    // Animate on load
    series.appear(1000);
    chart.appear(1000, 100);
});
</script>

<!-- Pie chart for Quotation Status Overview (unchanged) -->
<script src="https://cdn.amcharts.com/lib/4/core.js"></script>
<script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
<script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>
<script>
am4core.ready(function() {
    am4core.useTheme(am4themes_animated);
    var chart = am4core.create("quotationStatusChart", am4charts.PieChart);
    chart.data = @json(
        collect($statusCounts)->map(function($count, $status) {
            return [
                'status' => $status,
                'count' => $count
            ];
        })->values()
    );
    var pieSeries = chart.series.push(new am4charts.PieSeries());
    pieSeries.dataFields.value = "count";
    pieSeries.dataFields.category = "status";
    pieSeries.slices.template.strokeWidth = 0;
    pieSeries.labels.template.disabled = true;
    pieSeries.ticks.template.disabled = true;
    pieSeries.hiddenState.properties.opacity = 1;
    pieSeries.hiddenState.properties.endAngle = -90;
    pieSeries.hiddenState.properties.startAngle = -90;
    chart.legend = new am4charts.Legend();
    chart.legend.position = "right";
    chart.legend.valueLabels.template.text = "{value.value}";
    pieSeries.slices.template.events.on("hit", function(ev) {
        const status = ev.target.dataItem.category;
        window.location.href = '/quotations?status=' + encodeURIComponent(status);
    });
    pieSeries.slices.template.states.getKey("hover").properties.scale = 1.1;
    pieSeries.slices.template.states.getKey("hover").properties.shiftRadius = 0;
    pieSeries.slices.template.filters.push(new am4core.DropShadowFilter());
    pieSeries.slices.template.filters.getIndex(0).opacity = 0.5;
});
</script>

<script src="https://www.amcharts.com/lib/4/core.js"></script>
<script src="https://www.amcharts.com/lib/4/charts.js"></script>
<script src="https://www.amcharts.com/lib/4/themes/spiritedaway.js"></script>
<script src="/vendor/dashboard/custom-dashboard.js"></script>
<script src="https://cdn.amcharts.com/lib/4/themes/frozen.js"></script>
@endsection
