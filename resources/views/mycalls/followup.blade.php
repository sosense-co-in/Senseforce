@extends('layouts.master')
@section('title', 'followup')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Followup</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Followup</a> </li>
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

  <div class="card card-info card-outline">
    <div class="card-header">
      <h5 class="d-inline-block">Followup List</h5>
      <div class="card-body">
        <table class="table table-bordered table-striped table-hover" id="datatable">
        <thead>
          <tr class="text-center">
            <th>Sr.No</th>
            <th>Follow up date</th>
            <th>
                    Subject
                </th>
            <th>Call Date</th>

            <th>Contact No.</th>
            <th>Customer Details</th>
            @hasanyrole('Admin|Manager')
            <th>Created By</th>
            @endhasanyrole
          </tr>
        </thead>

        <tbody>
          @php
            $x = 1;
          @endphp
          @foreach($data as $det)

            @if($det->followup_date > $cd)
              <tr class="text-center">
                <td>{{$x++}}</td>
                <td>{{$det->followup_date}}</td>
                <td>
                        <a href="{{route('mycalls.show',$det->id )}}">
                            {{$det->subject}}
                        </a>
                    </td>
                <td>

                   {{$det->call_date}}
                </td>

                <td> {{$det->customer->mobile_no}} </td>

                <td>
                    <strong> {{$det->customer->company_name}}</strong> <br>
                    {{$det->customer->contact_PersonName}}
                </td>
                @hasanyrole('Admin|Manager')
                <td>
                    <div class="">{{$det->user->first_name}} </div>
                </td>
                @endhasanyrole
              </tr>
            @endif
          @endforeach
        </tbody>
        </table>
      </div>
    </div>
  </div>
  </div>
</div>
@endsection
