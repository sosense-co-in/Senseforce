@extends('layouts.master')

@section('title', 'QuotationTC')

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Quotation Terms and Conditions</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="{{route('quotationtc.index')}}">QuotationTC</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
        <div class="container-fluid px-2">
                @if(Session::has('flash_message'))
                <div class="alert alert-dismissable alert-success ">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  {{ Session::get('flash_message') }}
                </div>
              @endif
                <div class="row">
                    <div class="col-md-12">

                        <div class="card card-outline card-info">
                            <div class="card-header  py-2 ">

                            <h5 class="d-inline-block">Terms and Conditions: {{count ($quotations)}}</h5>
                                <span class="float-right">
                                        @can('add_users')
                                <a href="{{route('quotationtc.create')}}" class="btn btn-info btn-sm"><i class="glyphicon glyphicon-plus-sign"></i>Add New</a>
                                    @endcan
                                </span>
                            </div>
                            <div class="card-body">
                                    <div class="result-set">
                                    <table class="table table-bordered table-striped table-hover table-responsive" id="datatable">
                                           <thead>
                                             <tr class="text-center">
                                                    <th scope="col">Sr.No</th>
                                                    <th scope="col">Quotation Name </th>
                                                    <th scope="col">Description</th>

                                                    <th scope="col">Created At</th>
                                                    <th scope="col">Action</th>
                                             </tr>
                                           </thead>
                                           <tbody>
                                                @php
                                                $x = 1;
                                                @endphp
                                                 @foreach($quotations as $quotation)

                                                <tr class="text-center">
                                                        <td>{{$x++ }}</td>
                                                        <td>{{$quotation->name}}</td>
                                                        <td>{{$quotation->description }}</td>

                                                        <td>{{$quotation->created_at->toFormattedDateString('Y-M-D')}}</td>
                                                {{-- <td><a href="{{url('quotation\{id}\edit')}}">Edit</a><a href="">Delete</a></td> --}}
                                                        @can(['edit_users','delete_users'])
                                                        <td class="text-center">
                                                                @include('shared.action',[
                                                                    'entity' => 'quotationtc',
                                                                    'id'=>$quotation->id

                                                                ])
                                                        </td>
                                                        @endcan
                                                </tr>
                                               @endforeach
                                           </tbody>
                                        </table>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

</div>
@endsection
