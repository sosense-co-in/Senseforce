@extends('layouts.master')

@section('title', 'Price List')
@section('styles')

@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Price List</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{route('priceLists.index')}}">Price List</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        @include('flash::message')
        <div class="card card-outline card-info">
            <div class="card-body">
                <embed id="pdf" src="{{ $priceList->price_catalogue }}#toolbar=0&navpanes=0&scrollbar=0" width="100%" height="600px">
                    {{-- <iframe id="myFrame" src = "{{ $priceList->price_catalogue }}" style="width:500px; height:300px;"></iframe> --}}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        // document.addEventListener('contextmenu', event => event.preventDefault());
        // document.onmousedown = disableRightclick;
        // var message = "Right click not allowed !!";
        // function disableRightclick(evt){
        //     if(evt.button == 2){
        //         alert(message);
        //         return false;
        //     }
        // }
        //         $(document).ready(function() {
        //     $("#pdf").bind("contextmenu",function(){
        //        alert('functionality blocked');
        //    return false;
        //     });
        // });
        $("body").on("contextmenu", function () {
            return false;
        });
    </script>
@endsection
