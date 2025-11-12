@extends('layouts.master')
@section('title', 'Mycalls')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">MyCalls</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('mycalls.index')}}">MyCalls</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
    <div class="container_fluid px-2">
        @if(Session::has('flash_message'))
            <div class="alert alert-dismissable alert-success ">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                {{ Session::get('flash_message') }}
            </div>
        @endif

        <div class="card mb-1">
            <div class="card-body ">
                <h6>Search By Filter</h6>
                <div class="row">

                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="status"><i class="icofont icofont-chart-histogram-alt"></i> By Status</label>
                            <select id="status" class="form-control" name="status">
                                <option value="">All</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->id }}" >{{ $status->callStatus }}</option>
                                @endforeach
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
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="period"><i class="icofont icofont-clock-time"></i> By Custom Date</label>
                            <input type="text" name="custom" id="by_custom_date" class="form-control ">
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
                    <div class="col-sm-3 text-right">
                        <a href="{{route('mycalls.create')}}" class="btn btn-info btn-sm">Add New</a>
                        <a href="{{route('mycalls.export')}}" class="btn btn-success mx-2 btn-sm">Export</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card card-info card-outline">
            <!-- <div class="card-header">
                <h5>Total {{ count($data) }} results</h5>


            </div> -->
            <div class="card-body">
                <div class="table-responsive" id="filter-result">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                            <tr class="text-center">
                                <th>Sr.No</th>
                                <th>Call Date</th>
                                <th>Subject</th>
                                <th>Contact Details</th>
                                <th>Contact No.</th>
                                <th>Opportunities</th>
                                @hasanyrole('Admin|Manager')
                                <th>Created By</th>
                                @endhasanyrole
                                <th>Created at</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody >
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>

    $(function(){
        var date=new Date();
        $('#by_custom_date').datepicker({
            format: 'yyyy-mm-dd',
            language: 'en',
            // startDate : new Date('2015-01-01'),
            endDate :  date,
            autoclose:true,
            todayHighlidht:true,
            clearBtn: true,
            // todayBtn: true

        });
        
        var postData = {
            'salesPerson':'',
            'status':'',
            'period':'',
            'custom_date':''
        };

        var salesPerson = $('#sales_person');
        var status = $('#status');
        var period = $('#period');
        var custom_date = $('#by_custom_date');

        salesPerson.on('change',function(){
            postData.salesPerson = $(this).val();
            postData.status = status.val();
            postData.period = period.val();
            postData.custom_date = custom_date.val();
            // console.log(postData);

            fetchData(postData);
        })

        status.on('change',function(){
            postData.status = $(this).val();
            postData.salesPerson = salesPerson.val();
            postData.period = period.val();
            postData.custom_date = custom_date.val();

            // console.log(postData);

            fetchData(postData);
        })
        period.on('change',function(){
            postData.period = $(this).val();
            postData.salesPerson = salesPerson.val();
            postData.status = status.val();
            postData.custom_date = custom_date.val();

            // console.log(postData);

            fetchData(postData);
        })
        custom_date.on('change',function(){
            postData.custom_date = $(this).val();
            postData.salesPerson = salesPerson.val();
            postData.status = status.val();
            postData.period = period.val();
            // console.log(postData);

            fetchData(postData);
        })

        function fetchData(postData){

            $.ajax({
                'type':'GET',
                'url':'/mycalls-filter',
                'data':postData,
                success:function(result){
                    // console.log(result);
                    $('#filter-result').html(result);

                },
                error:function(err){
                    console.error(err);

                }
            })
        }

        $('#sales_person').select2({
                multiple: false,
                // placeholder:"Select"
            });
    });
</script>
@endsection
