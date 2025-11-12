@extends('layouts.master')
@section('title', 'Emails')
@section('style')
<style>
#header
{
    margin: -05%;

    margin-top: -06%;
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
                    <h4 >Compose mail</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="">email</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body" >
    <div class="container-fluid px-2" style="width:500px">
        <div class="row" >
            <div class="card card-outline card-info" >
                <div class="card-header" id="card-header">
                    <div id="head" >
                        <div class="p-2 bg-primary text-white" id="header">
                                <h6 class="d-inline">Send Quotation</h6>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mail-body">
                        <div class="mail-body-content">
                            <form name="myForm" action="" method="GET"  onsubmit="return validateForm()">
                                <div class="form-group">
                                    {!! Form::select('customer', [''=>'Company or Customer Name'], null, ['class'=>'form-control search-customer','id'=>'search-customer-email']) !!}
                                    {{-- <input type="text" class="form-control" id="to_email" placeholder="To" name="to_email"> --}}
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="email" class="form-control" id="cc" placeholder="Cc">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" class="form-control" id="bcc" placeholder="Bcc">
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-12">
                                                <textarea name="name" class="form-control" id="msg">

                                            {{-- <select class="form-control">

                                                <option value="">Select Quotation</option>
                                                <option value="1"> PVIPL/PRI/Nov/2018-19/0001</option>
                                                <option value="2"> PVIPL/PRI/Nov/2018-19/0002</option>
                                            </select>
                                        </textarea>
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Subject" id="subject" name="subject">
                                </div>
                                <div class="form-group">
                                    <input type="hidden" id="quotation_id" name="quotation_id" value="">
                                    <textarea name="name" class="form-control" id="msg"></textarea>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-12 text-right">
                                            <button type="submit" class="btn  btn-info btn-sm" id="submit" name="send">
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
</div>

@endsection
