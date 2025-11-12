@extends('layouts.master')

@section('title', 'Template')
@section('style')
<style>
    label{
        font-weight:600;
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
                    <h4>Quotation Template</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('quotationtemplate.index')}}">Quotation Template</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="page-body">

 
    <div class="row">
    <div class="col-sm-12">
    <div class="card">
        <h5 class="card-header">
            <a data-toggle="collapse" href="#call-info" aria-expanded="true" aria-controls="call-info" id="heading-example" class="d-block">
                <i class="fa fa-chevron-down float-right"></i>
                    <h5>Quotation Template</h5> 
            </a>
        </h5>
        <div id="call-info" class="collapse show" aria-labelledby="heading-example">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div id="view-info">
                        <div class="row">
                            <div class="col-lg-6">
                                <table class="table table-responsive m-b-0">
                                    <tr>
                                        <th class="social-label b-none p-t-0">Template Title</th>
                                        <td class="social-user-name b-none p-t-0 ">:{{$data->title}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Company Name</th>
                                        <td class="social-user-name b-none ">:{{$data->company_name}}</td> 
                                        </tr>
                                    <tr>
                                        <th class="social-label b-none">Assign Users</th>
                                        <td class="social-user-name b-none ">:
                                        @foreach($data->employees as $emp)
                                        {{ $loop->first ? '' : ', ' }}
                                        {{$emp->first_name}} {{$emp->last_name}}
                                        @endforeach
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-lg-6">
                                <table class="table table-responsive m-b-0">
                                    <tr>
                                        <th class="social-label b-none p-t-0">Subtitle Name</th>
                                        <td class="social-user-name b-none p-t-0 ">:{{$data->subtitle}}</td>
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Address</th>
                                        <td class="social-user-name b-none ">:{{$data->full_address}}</td> 
                                    </tr>
                                    <tr>
                                        <th class="social-label b-none">Company Logo</th>
                                        <td class="social-user-name b-none ">:<img src="{{ $data->logo }}" alt="Logo Pic" height="60" width="60"></td> 
                                    </tr>
                                </table>
                            </div>
                        </div>  
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
    </div>
    </div>
</div>
@endsection