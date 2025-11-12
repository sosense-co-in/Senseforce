@extends('layouts.master')
@section('title', 'Platform')
@section('style')
<style>
    #overlay {
        background: rgb(216, 216, 224);
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        opacity: .2;
        z-index: 1000;
    }

    tr.universe  {
        color: #000080;
        background-color: rgba(0, 0, 128, 0.1);
    }
    tr.market  {
        color: #008000;
        background-color: rgba(0, 128, 0, 0.1);
    }
    tr.working  {
        color: #a37000;
        background-color: rgba(255, 165, 0, 0.1);
    }
    tr.buying  {
        color: #800080;
        background-color: rgba(128, 0, 128, 0.1);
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
                    <h4 class="test text-dark">Platform</h4>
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
                        Platform</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
    <div class="container_fluid px-2">
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card mb-2" style="background-color: rgba(0, 0, 128, 0.1);">
                    <div class="card-block">
                        <div class="col-auto text-center">
                            <h5 class="text-inverse m-b-10" style="color: #000080;">Universe</h5>
                            <h4 class="m-b-0" id="universe" style="color: #000080;"></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card mb-2" style="background-color: rgba(0, 128, 0, 0.1);">
                    <div class="card-block">
                        <div class="col-auto text-center">
                            <h5 class="text-info m-b-10" style="color: #008000;">Market</h5>
                            <h4 class="m-b-0" id="market" style="color: #008000;"></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card mb-2" style="background-color: rgba(255, 165, 0, 0.1);">
                    <div class="card-block">
                        <div class="col-auto text-center">
                            <h5 class="text-warning m-b-10" style="color: #a37000;">Working</h5>
                            <h4 class="m-b-0" id="working" style="color: #a37000;"></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card mb-2" style="background-color: rgba(128, 0, 128, 0.1);">
                    <div class="card-block">
                        <div class="col-auto text-center">
                            <h5 class="text-success m-b-10" style="color: #800080;">Buying</h5>
                            <h4 class="m-b-0" id="buying" style="color: #800080;"></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-1">
            <div class="card-body ">
                <h6>Search By Filter</h6>
                <div class="row">

                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="status"><i class="icofont icofont-chart-histogram-alt"></i> By Status</label>
                            <select id="status" class="form-control" name="status">
                                <option value="">All</option>
                                <option value="Universe" >Universe</option>
                                <option value="Market" >Market</option>
                                <option value="Working" >Working</option>
                                <option value="Buying" >Buying</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="period"><i class="icofont icofont-clock-time"></i> By Date</label>
                            <select id="period" class="form-control" name="period">
                                <option value="">All</option>
                                <option value="today">Today</option>
                                <option value="yesterday">Yesterday</option>
                                <option value="week">This Week</option>
                                <option value="month">This Month</option>
                            </select>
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
            </div>
        </div>

        <div class="card">

            <div class="card-body">
                <div id="overlay" class="d-none">
                    <div class="preloader3  loader-block">
                        <div class="circ1"></div>
                        <div class="circ2"></div>
                        <div class="circ3"></div>
                        <div class="circ4"></div>
                        </div>
                </div>
                <div class="table-responsive"  id="filter-result">

                <div class="table-responsive" id="filter-result">
                    <table class="table table-striped table-bordered table-hover" id="datatable">
                        <thead >
                            <tr>
                                <th class="created_by">Created By</th>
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
                            @foreach ($oppts as $oppt)

                            <tr class="{{ strtolower($oppt->stage) }}">
                            <td>{{ $oppt->owner['first_name'] }} {{ $oppt->owner['last_name'] }}</td>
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
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
@section('scripts')
<script>
    $(function(){
        getPlatformAmount(null);


    });
    $(function(){
        var postData = {
            'salesPerson':'',
            'status':'',
            'period':''
        };

        var salesPerson = $('#sales_person');
        var status = $('#status');
        var period = $('#period');

        salesPerson.on('change',function(){
            postData.salesPerson = $(this).val();
            postData.status = status.val();
            postData.period = period.val();
            // console.log(postData);

            fetchData(postData);
            getPlatformAmount(postData.salesPerson);

        })

        status.on('change',function(){
            postData.status = $(this).val();
            postData.salesPerson = salesPerson.val();
            postData.period = period.val();

            // console.log(postData);

            fetchData(postData);
        })
        period.on('change',function(){
            postData.period = $(this).val();
            postData.salesPerson = salesPerson.val();
            postData.status = status.val();

            // console.log(postData);

            fetchData(postData);
        })
        function fetchData(postData){

            $.ajax({
                'type':'GET',
                'url':'/platform-filter',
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

    function getPlatformAmount(salesPerson){
        $.ajax({
            url:'/get-platform-total-amount',
            data:{'salesPerson':salesPerson},
            type: 'GET',
            success: result => {
                // console.log(result);
                $('#universe').text(result.universe);
                $('#market').text(result.market);
                $('#working').text(result.working);
                $('#buying').text(result.buying);
            },
            error: err => {return console.log(err);}
        })

        }
</script>
@endsection
@extends('layouts.master')
@section('title', 'Platform')
@section('style')
    <style>
        #overlay {
            background: rgb(216, 216, 224);
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            opacity: .2;
            z-index: 1000;
        }

        tr.universe {
            color: #000080;
            background-color: rgba(0, 0, 128, 0.1);
        }

        tr.market {
            color: #008000;
            background-color: rgba(0, 128, 0, 0.1);
        }

        tr.working {
            color: #a37000;
            background-color: rgba(255, 165, 0, 0.1);
        }

        tr.buying {
            color: #800080;
            background-color: rgba(128, 0, 128, 0.1);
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
                        <h4 class="test text-dark">Platform</h4>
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
                                Platform</a> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->
    <div class="page-body">
        <div class="container_fluid px-2">
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card mb-2" style="background-color: rgba(0, 0, 128, 0.1);">
                        <div class="card-block">
                            <div class="col-auto text-center">
                                <h5 class="text-inverse m-b-10" style="color: #000080;">Universe</h5>
                                <h4 class="m-b-0" id="universe" style="color: #000080;"></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card mb-2" style="background-color: rgba(0, 128, 0, 0.1);">
                        <div class="card-block">
                            <div class="col-auto text-center">
                                <h5 class="text-info m-b-10" style="color: #008000;">Market</h5>
                                <h4 class="m-b-0" id="market" style="color: #008000;"></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card mb-2" style="background-color: rgba(255, 165, 0, 0.1);">
                        <div class="card-block">
                            <div class="col-auto text-center">
                                <h5 class="text-warning m-b-10" style="color: #a37000;">Working</h5>
                                <h4 class="m-b-0" id="working" style="color: #a37000;"></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card mb-2" style="background-color: rgba(128, 0, 128, 0.1);">
                        <div class="card-block">
                            <div class="col-auto text-center">
                                <h5 class="text-success m-b-10" style="color: #800080;">Buying</h5>
                                <h4 class="m-b-0" id="buying" style="color: #800080;"></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-1">
                <div class="card-body ">
                    <h6>Search By Filter</h6>
                    <div class="row">

                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="status"><i class="icofont icofont-chart-histogram-alt"></i> By Status</label>
                                <select id="status" class="form-control" name="status">
                                    <option value="">All</option>
                                    <option value="Universe">Universe</option>
                                    <option value="Market">Market</option>
                                    <option value="Working">Working</option>
                                    <option value="Buying">Buying</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="period"><i class="icofont icofont-clock-time"></i> By Date</label>
                                <select id="period" class="form-control" name="period">
                                    <option value="">All</option>
                                    <option value="today">Today</option>
                                    <option value="yesterday">Yesterday</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            @hasanyrole('Admin|Manager')
                                <div class="form-group">
                                    <label for="sales_person"> <i class="fa fa-user"></i> By Sales Person</label>
                                    <select id="sales_person" class="form-control" name="sales_person">
                                        <option value="">All</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->first_name . ' ' . $user->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            @endhasanyrole
                        </div>

                    </div>
                </div>
            </div>

            <div class="card">

                <div class="card-body">
                    <div id="overlay" class="d-none">
                        <div class="preloader3  loader-block">
                            <div class="circ1"></div>
                            <div class="circ2"></div>
                            <div class="circ3"></div>
                            <div class="circ4"></div>
                        </div>
                    </div>
                    <div class="table-responsive" id="filter-result">

                        <div class="table-responsive" id="filter-result">
                            <table class="table table-striped table-bordered table-hover" id="datatable">
                                <thead>
                                    <tr>
                                        @hasanyrole('Admin|Manager')
                                            <th>Created By</th>
                                        @endhasanyrole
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
                                    @foreach ($oppts as $oppt)
                                        <tr class="{{ strtolower($oppt->stage) }}">
                                            @hasanyrole('Admin|Manager')
                                                <td>{{ $oppt->owner['first_name'] }} {{ $oppt->owner['last_name'] }}</td>
                                            @endhasanyrole
                                            <td><a
                                                    href="/account/{{ $oppt->account['id'] }}">{{ $oppt->account['name'] }}</a>
                                            </td>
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
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endsection
    @section('scripts')
        <script>
            $(function() {
                getPlatformAmount(null);


            });
            $(function() {
                var postData = {
                    'salesPerson': '',
                    'status': '',
                    'period': ''
                };

                var salesPerson = $('#sales_person');
                var status = $('#status');
                var period = $('#period');

                salesPerson.on('change', function() {
                    postData.salesPerson = $(this).val();
                    postData.status = status.val();
                    postData.period = period.val();
                    // console.log(postData);

                    fetchData(postData);
                    getPlatformAmount(postData.salesPerson);

                })

                status.on('change', function() {
                    postData.status = $(this).val();
                    postData.salesPerson = salesPerson.val();
                    postData.period = period.val();

                    // console.log(postData);

                    fetchData(postData);
                })
                period.on('change', function() {
                    postData.period = $(this).val();
                    postData.salesPerson = salesPerson.val();
                    postData.status = status.val();

                    // console.log(postData);

                    fetchData(postData);
                })

                function fetchData(postData) {

                    $.ajax({
                        'type': 'GET',
                        'url': '/platform-filter',
                        'data': postData,
                        beforeSend: function() {
                            $('#overlay').removeClass('d-none');
                        },
                        success: function(result) {
                            // console.log(result);
                            $('#filter-result').html(result);

                        },
                        complete: function() {
                            $('#overlay').addClass('d-none');
                        },
                        error: function(err) {
                            console.error(err);

                        }
                    })
                }

                $('#sales_person').select2({
                    multiple: false,
                });
            });

            function getPlatformAmount(salesPerson) {
                $.ajax({
                    url: '/get-platform-total-amount',
                    data: {
                        'salesPerson': salesPerson
                    },
                    type: 'GET',
                    success: result => {
                        // console.log(result);
                        $('#universe').text(result.universe);
                        $('#market').text(result.market);
                        $('#working').text(result.working);
                        $('#buying').text(result.buying);
                    },
                    error: err => {
                        return console.log(err);
                    }
                })

            }
        </script>
    @endsection
