@extends('layouts.master')
@section('title', 'COPF')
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
                    <h4 class="test text-dark">COPF</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">COPF</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
    <div class="container_fluid px-2">
        @if (Session::has('msg'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>Success!</strong> {{ Session::get('msg') }}.
        </div>
        @endif
        <div class="card card-info card-outline">
            <div class="card-header">
                <h5 class="d-inline-block">Total : {{count($copfs)}}</h5>

                <a href="{{url('/COPF/create')}}" class="btn float-right btn-info btn-sm">Create New COPF</a>
                @can('accountant')
                          <a href="{{route('exportCopf')}}" class="btn float-right btn-success btn-sm">Export</a>
                        @endcan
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
                        <div class="form-group">
                            <label for="copf_type">Copf Type</label>
                            <select id="copf_type" class="form-control" name="copf_type">
                                <option value="">All</option>
                                <option value="AMC">AMC</option>
                                <option value="Warranty">Warranty</option>
                                <option value="Rent">Rent</option>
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
                <div id="overlay" class="d-none">
                    <div class="preloader3  loader-block">
                        <div class="circ1"></div>
                        <div class="circ2"></div>
                        <div class="circ3"></div>
                        <div class="circ4"></div>
                    </div>
                </div>
                <div class="table-responsive" id="filter-result">

                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>COPF No.</th>
                            <th>Date</th>
                            <th>Purchase Order No.</th>
                            <th>Status</th>
                            <th>Account</th>
                            <th>Opportunity</th>
                            <th>COPF Type</th>
                            <th>Period</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Owner</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $x = 1;
                        @endphp
                        @foreach($copfs as $item)
                            <tr>
                            <td>{{$x++}}</td>
                            <td> <a href="{{route('COPF.show',$item->id )}}">{{$item->copf_no}}</a></td>
                            <td>{{ \Carbon\Carbon::parse($item->date)->format('d-M-Y') }}</td>
                            <td>{{ $item->po_no}}</td>
                            <td>{{ $item->status }}</td>
                            <td>
                                <a href="{{ route('account.show',$item->account->id) }}">{{ $item->account->name }}</a>
                            </td>
                            <td><a href="{{ route('opportunities.show',$item->opportunity->id) }}">{{ $item->opportunity->name }}</a></td>
                            <td>{{ $item->copf_type }} </td>
                            <td>{{ $item->period ?? 'N/A' }} </td>
                            <td>{{ ($item->start_date !== null) ? \Carbon\Carbon::parse($item->start_date)->format('d-M-Y') : 'N/A' }}</td>
                            <td>{{ ($item->end_date !== null) ? \Carbon\Carbon::parse($item->end_date)->format('d-M-Y') : 'N/A' }}</td>
                            <td>{{ $item->owner->first_name }}</td>
                            <td>
                                @can('accountant')
                                <a data-toggle="tooltip" data-placement="top"   data-original-title="Account" class="btn btn-sm btn-success" href="{{ url('/copf/accountant',$item->id ) }}" ><i class="ti-pencil-alt"></i> Account</a>
                                @else
                                <a data-toggle="tooltip" class="btn btn-info btn-sm mx-2" data-placement="top" data-original-title="Edit" href="{{route('COPF.edit',$item->id )}}" ><i class="ti-pencil"></i> Edit</a>
                                <a data-toggle="tooltip" class="btn btn-sm btn-danger" data-placement="top"   data-original-title="Delete" href="{{ url('COPF/delete',$item->id ) }}" ><i class="ti-trash"></i>Delete</a>
                                @endcan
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
            'period':'',
            'copfType':''
        };

        var salesPerson = $('#sales_person');
        var customDate = $('#custom-date');
        var period = $('#period');
        var copfType = $('#copf_type');

        salesPerson.on('change',function(){
            postData.salesPerson = $(this).val();
            postData.customDate = customDate.val();
            postData.period = period.val();
            postData.copfType = copfType.val();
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
            postData.copfType = copfType.val();

            // console.log(postData);

            fetchData(postData);
        })
        period.on('change',function(){
            postData.period = $(this).val();
            postData.salesPerson = salesPerson.val();
            postData.customDate = customDate.val();
            postData.copfType = copfType.val();

            if (postData.period == 'custom') {
                $('#date-picker').removeClass('d-none');
            }else{
                postData.customDate = '';
                $('#date-picker').addClass('d-none');
            }
            // console.log(postData);

            fetchData(postData);
        })
        copfType.on('change',function(){
            postData.copfType = $(this).val();
            postData.period = period.val();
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
                'url':'/copf-filter',
                'data':postData,
                beforeSend:function(){
                    $('#overlay').removeClass('d-none');
                },
                success:function(result){
                    console.log(result);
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
