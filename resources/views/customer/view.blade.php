@extends('layouts.master')

@section('title', 'customer')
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
                    <h4>Call History</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Call History</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="card-body">
     <div class="card">
            
            <div class="card-block">
                 <a href="{{route('customer.create')}}" class="btn float-right btn-info btn-sm">Add Followup</a></div>
            <div class="view-info">
            <div class="row">
            <div class="col-lg-12">
                <h5>Customer Information</h5>
            <div class="general-info mt-2">
            <div class="row">
            <div class="col-lg-12 col-xl-6">
            <div class="table-responsive">
            <table class="table m-0">
            <tbody>
                  <tr>
            <th scope="row">Company Name:</th>

            </tr>
            <tr>
            <th scope="row">Contact person name:</th>
                
            </tr>
            <tr>
            <th scope="row">Contact No.:</th>
               
            </tr>
           
            
          
            
            </tbody>
            </table>
            </div>
            </div>
            <div class="col-lg-12 col-xl-6">
                <div class="table-responsive">
                <table class="table">
                <tbody>
                     <tr>
            <th scope="row">Email:</th>
              
            </tr>
                <tr>
                    <th scope="row">Excutive Name </th>
                      
                </tr>
                
                </tbody>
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

    <div class="card-block">
        <h5>Call History</h5><hr>
     
        <div class="card">
          
             <div class="card-body">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                    <thead>
                        <tr>
                            <th>Call Date</th>
                            <th>Call status</th>
                            <th>Follow up date</th>
                            <th>Related to</th>
                            <th>Created at</th>
                            <th>Remark</th>
                                        
                            
                        </tr>
                    </thead>
                   {{-- <tbody>
                    @php
                    $x = 1;
                    @endphp
                    @foreach($followups as $followup)
                        <tr>
                            <td>{{ $x++ }}</td>
                            <td>{{$followup->toFormattedDateString('Y-M-D')}}</td>
                            <td>{{$followup->call_status}}</td>
                            <td>{{$followup->followup_date}}</td>
                            <td>{{$followup->related_to}}</td>
                            <td>{{$followup->remarks}}</td>

                            

                                               
                            
                           
                           
                        </tr>
                            @endforeach 
                    </tbody>--}} 
                       
                </table>
                </div>
        </div>
       

    
       
            
        
   
</div>
</div>
</div>
       
@endsection