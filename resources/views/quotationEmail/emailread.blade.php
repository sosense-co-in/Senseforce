@extends('layouts.master')

@section('title', 'Emails')
@section('style')
<style>
#card1 {
  box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
  transition: 0.3s;
  width: 100%;
  border-radius: 5px;
}

#card:hover {
  box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
}

#header
{
    height: 5%;
}
#msg
{
    width: 40;
    height: 30vh;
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
                    <h4>Email</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="/email">emails</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid px-2">
    <div class="row">
        <div class="col-md-12">
            <div class="mail-body">
                <div class="mail-body-content email-read">
                    <div class="card">
                    <div class="card-header">
                    <h5>{{ $email->subject }}</h5>
                    <h6 class="f-right">{{ $email->created_at->format('d M Y ,h:i:sa')}}</h6>
                    </div>
                        <div class="card-block">
                            <div class="media m-b-20">
                                {{-- <div class="media-left photo-table">
                                    <a href="#">
                                        <img class="media-object img-radius" src="/images/avatar-3.jpg" alt="E-mail User">
                                    </a>
                                </div> --}}
                                <div class="media-body photo-contant">
                                        <p>To,</p>
                                    <a href="/viewCustomer/{{ $email->customer->id }}" class="mytooltip pt-3">
                                        <span class="tooltip-content5">
                                            <span class="tooltip-text3">
                                                <span class="tooltip-inner2">
                                                    {{ $email->customer->company_name }}<br>
                                                    {{ $email->customer->contact_PersonName }}
                                                </span>
                                            </span>
                                        </span>
                                        <h6 class="user-name txt-primary"> {{ $email->customer->company_name }}</h6>
                                        <h6><span class="" > {{ $email->customer->email_id }}</span></h6>

                                    </a>
                                    @if ($email->cc != null)
                                        <h6 class="">Cc : {{$email->cc}}</h6>
                                    @endif
                                    @if ($email->bcc != null)
                                        <h6 class="">Bcc : {{$email->bcc}}</h6>
                                    @endif
                                <div><hr>
                                    {{-- <h6 class="email-welcome-txt ">Hello Dear...</h6> --}}
                                    <p class="email-content">
                                        {!! $email->message !!}
                                    </p>
                                </div>
                                <div class="m-t-15">
                                    <i class="icofont icofont-clip f-20 m-r-10"></i>Attachments <b>(1)</b>
                                    <div class="row mail-img">
                                        <div class="col-sm-6 ">
                                            <a target="_blank" href="{{($email->quotation_id != null)? route('quotations.download',$email->quotation_id) : route('download.revised',$email->revised_quotation_id)  }}">
                                                <img class=" img-thumbnail rounded  img-responsive" src="/images/invoice_pdf.png" alt="Card image cap">
                                                <h6 class="img-caption pt-3 ">
                                                    {{ $email->quotation_no}}
                                                </h6>

                                            </a>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <a href="/email" class="btn btn-primary btn-sm">Back</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
 $('#reply').on('click',function(){
    $('#reply').hide();
     $('#card1').show();



 });
</script>
@endsection
