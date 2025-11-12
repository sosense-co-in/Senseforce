@extends('layouts.master')

@section('title', '')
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
                    <h4>Follow up</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Folllow up</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="card-body">
     <div class="card">
            
            <div class="card-block">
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
                
            <!-- <div class="card-body  border border-secondary">
                <div class="col-sm-12">
                    <table class="table">
                        <tr>
                            <th>#</th>
                            <th>Call Date</th>
                            <th>Call status</th>
                            <th>Follow up date</th>
                            <th>Related to</th>
                            <th>Created at</th>
                            <th>Remark</th>
                        </tr>
                        

                    </table>
                </div>
            </div> -->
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
                    <tbody>
                    @php
                    $x = 1;
                    @endphp
                  {{--   @foreach($followups as $followup)
                        <tr>
                            <td>{{ $x++ }}</td>
                           <td>{{$followup->toFormattedDateString('Y-M-D')}}</td>
                            <td>{{$followup->call_status}}</td>
                              <td>{{$followup->followup_date}}</td>

                            

                           

                            <td>{{$followup->related_to}}</td>

                          

                            <td>{{$followup->remarks}}</td>

                            

                                                <!-- <td>{{$followup->created_at->toFormattedDateString('Y-M-D')}}</td> -->
                           
                            
                            </td>
                           
                        </tr>
                            @endforeach --}}
                    </tbody>
                       
                </table>
                </div>
        </div>
       

    
       
            
        
    <div class="row">
        <div class="col-md-12 mx-auto">
            <div class="card">
                <h5>Follow up call</h5><hr>
                
                <div class="card-body">
               {{--  <form action="{{route('followup.store')}}" method="post"> --}}
                @csrf

           
                <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                               <label for="role">Call Date</label>
                                    <input type="date" placeholder="Call Date" name="call_date" class="form-control" id="role">
                                    @if ($errors->has('date')) <p class="help-block">{{ $errors->first('date') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="role">Call Type</label>
                                    <select class="form-control" id="call_type" name="call_type">
                                        <option value="">Select Type</option>
                                        <option value="1">Inbound</option>
                                        <option value="2">Outbound</option>
                                    </select>
                                         @if ($errors->has('call_type')) <p class="help-block">{{ $errors->first('call_type') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="role">Call Status</label>
                                <select class="form-control" id="call_status" name="call_status">
                                    <option value="">Select Status</option>
                                    <option value="1">Buying</option>
                                    <option value="2">Working</option>
                                    <option value="3">Market</option>
                                    <option value="3">Open</option>


                                </select>
                                    @if ($errors->has('call_status')) <p class="help-block">{{ $errors->first('call_status') }}</p> @endif
                            </div>
                        </div>
                </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="role">Subject</label>
                                 <input type="text" placeholder="Subject" name="subject" class="form-control" id="role">
                                    @if ($errors->has('subject')) <p class="help-block">{{ $errors->first('subject') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group row">
                                <label for="role" class="col-sm-12">Duration(Hours:Minutes)</label>

                                <input type="text" placeholder="Hours"  name="hours" class="form-control col-sm-5 ml-2"  id="role" >
                                @if ($errors->has('hours')) <p class="help-block">{{ $errors->first('hours') }}</p> @endif
                                <select id="my-select" class="form-control ml-2 col-sm-5 d-inline" name="">
                                     <option>Minutes</option>
                                     <option value="1">5</option>
                                     <option value="2">10</option>


                                </select>
                                
                                @if ($errors->has('minutes')) <p class="help-block">{{ $errors->first('minutes') }}</p> @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="role">Related To</label>
                                    <select class="form-control" id="related_to" name="related_to">
                                         <option value="">Select Related Option</option>
                                         <option value="1">Enquiry</option>
                                         <option value="2">Quotation</option>
                                    </select>
                                    @if ($errors->has('related_to')) <p class="help-block">{{ $errors->first('related_to') }}</p> @endif
                            </div>
                        </div>
                    </div>
                       <div class="row">
                            <div class="col-md-4">
                                 <div class="form-group">
                                     <label for="role">FollowUp Date</label>
                                      <input type="date" placeholder="FollowUp Date" name="followup_date" class="form-control" id="role">
                                        @if ($errors->has('followup_date')) <p class="help-block">{{ $errors->first('followup_date') }}</p> @endif
                                  </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role">Remark</label>
                                    <textarea id="description" class="form-control" rows="3" name="remarks"></textarea>

                                  @if ($errors->has('remarks')) <p class="help-block">{{ $errors->first('remarks') }}</p> @endif
                                </div>
                            </div>

                        </div>
                        
                           <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                <a href="" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
                            </div>


                        </div>
                </form>
        </div>
    </div>
</div>
</div>
</div>
       
@endsection