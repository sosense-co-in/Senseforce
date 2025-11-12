@extends('layouts.master')
@section('title', 'Quotation')
@section('style')
<style>
.modal {
  display: none;
  position: fixed;
  /* z-index: 1; */
  padding-top: 100px;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgb(0,0,0);
  background-color: rgba(0,0,0,0.4);
}


.modal-content {
  background-color: #fefefe;

  margin: auto;
  padding: -05px;
  border: 1px solid #888;
  width: 50%;
}


.close {
  color: #ffffff;
  float: right;
  font-size: 28px;
  font-weight: bold;

}

/* .close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
} */
#msg
{
    width: 40;
    height: 30vh;
}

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
                    <h4 class="test text-dark">Quotation</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Quotation</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
    <div class="container_fluid">
        @include('flash::message')
        <div class="card card-info card-outline">
            <div class="card-header">
                <h5 class="d-inline">Quotations</h5>

                <a href="{{route('quotations.create')}}" class="btn float-right btn-info btn-sm">Add New</a>
                <br><br>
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
                            <label for="status"><i class="icofont icofont-filter"></i>By Status</label>
                            <select id="status" class="form-control" name="status">
                                <option value="">All</option>
                                <option value="Draft">Draft</option>
                                <option value="In Review">In Review</option>
                                <option value="Approved">Approved</option>
                                <option value="Rejected">Rejected</option>
                                <option value="Presented">Presented</option>
                                <option value="Accepted">Accepted</option>
                                <option value="Denied">Denied</option>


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
            </div>
            <div class="card-body">
                <div class="table-responsive" id="filter-result">

                    <table class="table table-bordered  nowrap table-striped table-hover" id="quotation" style="width:100%">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>Quotation No.</th>
                            <th>Opportunity</th>
                            <th>Account</th>
                            <th>Contact</th>
                            <th>Date</th>
                            <th>Validity Date</th>
                            <th>Status</th>
                            <th>Revision</th>
                            <th>Quotation Amount(Rs.)</th>
                            <th>Sale Person Name</th>
                            <th>Created On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $x = 1;
                        @endphp
                        @foreach($quotations as $item)

                        <tr>
                        <td>{{$x++}}</td>
                        <td>
                            <a href="{{ route('quotations.show',$item->id) }}">
                                {{$item->quotation_no}}
                              </a>
                        </td>
                        <td>
                            <a href="{{ $item->oppt ? '/opportunities/' . $item->oppt['id'] : '#' }}">
                                {{ $item->oppt['name'] ?? 'N/A' }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ $item->account ? '/account/' . $item->account['id'] : '#' }}">
                                {{ $item->account['name'] ?? 'N/A' }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ $item->contact ? '/contact/' . $item->contact['id'] : '#' }}">
                                {{ $item->contact['first_name'] ?? '' }} {{ $item->contact['last_name'] ?? '' }}
                            </a>
                        </td>
                        <td>{{ date('d/m/Y',strtotime($item->date)) }}</td>
                        <td>
                            {{\Carbon\Carbon::create($item->date)->addDays($item->validity)->format('d-M-Y') }}
                        </td>
                        <td>{{ $item->status }}</td>
                        <td>
                            @foreach ($item->revision as $rev)
                            <a href="/show-revised-quotation/{{ $rev->id }}">{{ $rev->quotation_no }}</a> <br>
                            @endforeach
                        </td>
                        <td>{{$item->items->sum('total_cost')}}</td>
                        <td>{{ $item->user->first_name ?? 'N/A' }}</td>
                        <td>{{ date('d-M-y h:i a',strtotime($item->created_at)) }}</td>
                        <td>
                            {{-- <a data-toggle="tooltip" data-placement="top" data-original-title="View" href="{{route('quotations.show',$item->id)}}" ><i class="fa fa-eye"></i></a> --}}
                            <a data-toggle="tooltip" data-placement="top" data-original-title="Edit" class="mx-2" href="{{route('quotations.edit',$item->id)}}" ><i class="ti-pencil"></i></a>
                            <a data-toggle="tooltip" data-placement="top" data-original-title="Delete" class="mx-2" href="{{url('/quotations/delete',$item->id)}}" ><i class="ti-trash text-danger"></i></a>
                            <a data-toggle="tooltip" data-placement="top" data-original-title="Send Quotation" class=" mx-2" onclick="openMailForm(this)"id="{{ $item->id }}" data-revised="0"  href="#" ><i class="fa fa-envelope"></i></a>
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
<!-- The Modal -->
 <div id="myModal" class="modal pt-3" >

  <!-- Modal content -->
  <div class="modal-content">

  <div class="pb-2" id="head">
          <div class="p-3 mb-2 bg-primary text-white">
              <h6 class="d-inline">Send Quotation</h6>
              {{-- <button type="button" class="close float-right">
                      <span><i class="fa fa-times text-light"></i></span>
              </button> --}}
              {{-- <button type="button" class="close float-right" data-dismiss="modal" id="closebutton">&times;</button> --}}
              <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close">
                    <span aria-hidden="true">&times;</span>
              </button>
          </div>
  </div>

  <div class="col-lg-12 ">
          <div class="mail-body">
          <div class="mail-body">
          <div class="mail-body-content">
          <form name="myForm" onsubmit="return validateForm()">
          <div class="form-group">
          <input type="text" class="form-control" id="to_email" placeholder="To" >
          </div>
          <div class="form-group">
          <div class="row">
          <div class="col-md-6">
            <select name="cc" id="cc" multiple>
            </select>
          </div>
          <div class="col-md-6">
            <select name="bcc" id="bcc" multiple>
            </select>
          </div>
          </div>
          </div>
          <div class="form-group">
          <div class="row">
              <div class="col-md-12">
                    <input id="quotation_no" class="form-control" type="text" name="">
              </div>
          </div>
          </div>
          <div class="form-group">
          <input type="text" class="form-control" placeholder="Subject" id="subject" name="subject">
            <span class="text-danger" id="subject-err"></span>
        </div>
          <div class="form-group">
          {{-- <input type="text" class="form-control" placeholder="" id="msg" > --}}
            <input type="hidden" id="main_quotation" name="quotation_id" value="">
            <input type="hidden" id="revised_quotation_id" name="quotation_id" value="">
            <input type="hidden" id="is_revised" name="is_revised" value="">
          <textarea name="name" class="form-control" id="msg"></textarea>
          </div>
          <div class="form-group">
                <div class="row">
                    <div class="col-md-12 text-right">
                    <button type="button" class="btn  btn-info btn-sm" id="submit" name="send">
                        <i class="fa fa-spinner fa-pulse fa-fw d-none"></i>
                        <span class="sr-only">Loading...</span>
                        <span class="submit-text">Send</span>
                    </button>
                    </div>
                </div>
          </div>
          </form>
          </div>
          </div>
          </div>
          </div>


  </div>

</div>
@section('scripts')
<script src="//cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('msg', {
      uiColor: '#CCEAEE'
    });
    $('#quotation').DataTable({

    });

$(function(){
        var postData ={
            'period': '',
            'customDate': '',
            'status': '',
            'salesPerson': ''
        };

        var period = $('#period');
        var customDate = $('#custom-date');
        var status = $('#status');
        var salesPerson = $('#sales_person');

        period.on('change',function(){
            postData.period = $(this).val();
            postData.customDate = customDate.val();
            postData.status = status.val();
            postData.salesPerson = salesPerson.val();

            if(postData.period == 'custom'){
                $('#date-picker').removeClass('d-none');
            }else{
                postData.customDate = '';
                $('#date-picker').addClass('d-none');
            }

            fetchData(postData);
        })

        customDate.on('change',function(){
            postData.customDate = $(this).val();
            postData.period = period.val();
            postData.status = status.val();
            postData.salesPerson = salesPerson.val();

            fetchData(postData);
        })

        status.on('change',function(){
            postData.status = $(this).val();
            postData.customDate = customDate.val();
            postData.period = period.val();
            postData.salesPerson = salesPerson.val();

            if (postData.period == 'custom') {
                $('#date-picker').removeClass('d-none');
            }else{
                postData.customDate = '';
                $('#date-picker').addClass('d-none');
            }

            fetchData(postData);
        })

        salesPerson.on('change',function(){
            postData.salesPerson = $(this).val();
            postData.customDate = customDate.val();
            postData.period = period.val();
            postData.status = status.val();

            if(postData.period !== 'custom'){
                postData.customDate = '';
            }

            fetchData(postData);
        })

        function fetchData(postData){
            console.log(postData);
            $.ajax({
                'type' : 'GET',
                'url' : '/quotation-filter',
                'data' : postData,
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

@endsection
