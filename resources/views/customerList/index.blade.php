@extends('layouts.master')
@section('title', 'customer')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Customers</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">Customers</a> </li>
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

                    <div class="col-sm-3">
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
                    
                    <div class="col-sm-5 text-right">
                        <a href="{{url('customers/addcust')}}" class="btn btn-info btn-sm">Add New</a>
                        
                    </div>
                </div>
            </div>
            </div>

                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h5 class="d-inline-block">Total {{ count($data) }} Customers</h5>
                        <span class="float-right">


                    </span>
                    </div>

                <div class="card-body">
                    <div class="table-responsive" id="filter-result">
                        <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                            <tr class="text-center">
                                <th>Sr.No</th>
                                <th>Company Name</th>
                                <th>Contact Person</th>
                                <th>Contact No.</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Created at</th>
                                {{-- <th>Created By</th> --}}

                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                            $x = 1;
                            @endphp

                            @foreach($data as $cust)
                            <tr class="">
                                <td>{{$x++}}</td>
                                <td>
                                    <a href="{{route('mycalls.viewcust',$cust->id)}}">
                                        <strong>{{$cust->company_name}}</strong>
                                    </a>
                            </td>
                                <td>
                                    {{$cust->contact_PersonName}}
                                </td>
                                <td>{{$cust->mobile_no}}</td>
                                <td>{{$cust->email_id}}</td>
                                <td>
                                    <span class="label label-inverse">
                                        {{ $cust->status['callStatus'] ?? 'not available' }}
                                    </span>
                                </td>
                                <td>
                                    {{ date('d-M-Y',strtotime($cust->created_at)) }}
                                </td>
                                <td class="text-center">
                                    <a href="{{route('customerList.edit',$cust->id )}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-alt"></i> Edit</a>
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

    $(function()
    {
        var postData = {
            'status':'',
            'salesPerson':''
        };

        var status = $('#status');
        var salesPerson = $('#sales_person');

        status.on('change',function(){
            postData.status = $(this).val();
            postData.salesPerson = salesPerson.val();
           
            console.log(postData);

            fetchData(postData);
        })

        salesPerson.on('change',function(){
            postData.salesPerson = $(this).val();
            postData.status = status.val();
            console.log(postData);

            fetchData(postData);
        })
        
        function fetchData(postData){

            $.ajax({
                'type':'GET',
                'url':'/customer-filter',
                'data':postData,
                success:function(result){
                     console.log(result);
                    $('#filter-result').html(result);
 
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
