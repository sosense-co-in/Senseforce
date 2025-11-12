@extends('layouts.master')
@section('title', 'Sales')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">MyCalls</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('mycalls.index')}}">MyCalls</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mx-auto">
                <div class="card">
                    <div class="card-header text-dark card-info card-outline border-bottom">Update MyCalls Details</div>
            <div class="card-body text-dark">

{!! Form::model($data, ['route' => ['mycalls.update', $data->id], 'method' => 'patch']) !!}
<!-- @method('PUT') -->
@csrf

<h6><b>Call Details</b></h6><br>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="call_date">Call Date</label><span class="text-danger">*</span>
            {{Form::text('call_date',null,['class'=>'form-control datepicker' ,'id' =>'call_date', 'placeholder' => 'Select Date'])}}
            @if ($errors->has('call_date'))
                <p class="text-danger">{{ $errors->first('call_date') }}</p>
            @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="role">Call Type</label>
        {!!Form::select('call_type',['Cold'=>'Cold','Warm'=>'Warm','Hot\Lead'=>'Hot\Lead'],null,['class'=>'form-control', 'placeholder'=>'Select Type','id'=>'call_type'])!!}

        @if ($errors->has('call_type'))
            <p class="text-danger">{{ $errors->first('call_type') }}</p>
        @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="call_state">Opportunities</label><span class="text-danger">*</span>
            {!!Form::select('fk_callStatus',$callstatus,null,['class'=>'form-control', 'placeholder'=>'Select call Status', 'id'=>'call_state'])!!}

            @if ($errors->has('fk_callStatus')) <p class="text-danger">{{ $errors->first('fk_callStatus') }}</p> @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="role">Visit Type</label>
        {!!Form::select('visit_type',['Telephone'=>'Telephone','Visit'=>'Visit','Inward Call'=>'Inward Call'],null,['class'=>'form-control', 'placeholder'=>'Select Type','id'=>'visit_type'])!!}

        @if ($errors->has('visit_type'))
            <p class="text-danger">{{ $errors->first('visit_type') }}</p>
        @endif
        </div>
    </div>

    <div class="col-md-4">
            <div class="form-group">
                <label for="role">Subject</label>
                {{Form::text('subject',null,['class'=>'form-control' ,'id' =>'subject', 'placeholder' => 'enter subject'])}}
                @if ($errors->has('subject')) <p class="text-danger">{{ $errors->first('subject') }}</p> @endif
            </div>
    </div>

    <div class="col-md-4">
            <div class="form-group row">
                <label for="role" class="col-sm-12">Duration(Hours:Minutes)</label>
                {{Form::text('hours',null,['class'=>'form-control col-sm-5 ml-2' ,'id' =>'hours', 'placeholder' => 'Hours'])}}

                @if ($errors->has('hours'))
                    <p class="text-danger">{{ $errors->first('hours') }}</p>
                @endif

                {{Form::text('minute',null,['class'=>'form-control col-sm-5 ml-2' ,'id' =>'minute', 'placeholder' => 'Minutes'])}}


                <!-- {!!Form::select('minute',['1'=>'15','2'=>'30','3'=>'45'], null,['class'=>'form-control ml-2 col-sm-5 d-inline', 'placeholder'=>'Select Minute', 'id'=>'minute'])!!} -->

                @if ($errors->has('minute'))
                    <p class="text-danger">{{ $errors->first('minute') }}</p>
                @endif
            </div>
    </div>

    <div class="col-md-4">
            <div class="form-group">
                <label for="role">Related To</label><span class="text-danger">*</span>

                {!!Form::select('fk_relatedTo',$relatedto,null,['class'=>'form-control', 'placeholder'=>'Select Relatedto', 'id'=>'relate'])!!}

                @if ($errors->has('fk_relatedTo'))
                    <p class="text-danger">{{ $errors->first('fk_relatedTo') }}</p>
                @endif
            </div>
    </div>

    <div class="col-md-4">
            <div class="form-group">
                <label for="followup">FollowUp Date</label>
                    {{Form::text('followup_date',null,['class'=>'form-control followup' ,'id' =>'followup', 'placeholder' => 'FollowUp Date'])}}
                    @if ($errors->has('followup_date'))
                        <p class="text-danger">
                            {{ $errors->first('followup_date') }} </p>
                    @endif
            </div>
    </div>




</div>
    
    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label for="product">Products to be Pitched</label>
                {!!Form::textarea('pitched_product',null,['class'=>'form-control','placeholder'=>'Products to be Pitched', 'id'=>'product', 'rows'=>'3','cols'=>'2'])!!}

                @if ($errors->has('product'))
                    <p class="text-danger"> {{ $errors->first('product') }} </p>
                @endif
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group">
                <label for="role">Call Description</label>
                {!!Form::textarea('discription',null,['class'=>'form-control','placeholder'=>'decription', 'id'=>'discp', 'rows'=>'3','cols'=>'2'])!!}

                @if ($errors->has('discription'))
                    <p class="text-danger"> {{ $errors->first('discription') }} </p>
                @endif
            </div>
        </div>

    </div>
    </div>
    </div>
    <div class="card">
    <div class="card-body text-dark">
    <h6><b>Customer Details</b></h6><br>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Company Name</label><span class="text-danger">*</span>

                {{Form::text('company_name',null,['class'=>'form-control' ,'id' =>'Comp Name', 'placeholder' => 'Company Name'])}}

                @if ($errors->has('company_name'))
                    <p class="text-danger">
                        {{ $errors->first('company_name') }} </p>
                @endif
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Type of Company</label>

                {{Form::text('type_of_company',null,['class'=>'form-control' ,'id' =>'type_of_company', 'placeholder' => 'Type of Company'])}}
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Customer Type</label>
            {!!Form::select('type_of_customer',['Contractor'=>'Contractor','Consultant'=>'Consultant','End Customer'=>'End Customer'],null,['class'=>'form-control', 'placeholder'=>'Select call Type','id'=>'type_of_customer'])!!}

            @if ($errors->has('type_of_customer'))
                <p class="text-danger">{{ $errors->first('type_of_customer') }}</p>
            @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Department</label>

                {{Form::text('department',null,['class'=>'form-control' ,'id' =>'department', 'placeholder' => 'Department'])}}
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Contact Person name</label><span class="text-danger">*</span>

                {{Form::text('contact_PersonName',null,['class'=>'form-control' ,'id' =>'PersonName', 'placeholder' => 'Person name'])}}

                @if ($errors->has('contact_PersonName'))
                    <p class="text-danger">
                        {{ $errors->first('contact_PersonName') }} </p>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Email</label> 

                {{Form::text('email_id',null,['class'=>'form-control' ,'id' =>'email', 'placeholder' => 'Enter Email'])}}

                @if ($errors->has('email_id'))
                    <p class="text-danger"> {{ $errors->first('email_id') }} </p>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Contact No.</label><span class="text-danger">*</span>

                {{Form::text('mobile_no',null,['class'=>'form-control' ,'id' =>'number', 'placeholder' => 'Person number'])}}

                @if ($errors->has('mobile_no'))
                    <p class="text-danger"> {{ $errors->first('mobile_no') }} </p>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="role">LandLine </label> 

                {{Form::text('landline_no',null,['class'=>'form-control' ,'id' =>'landline_no', 'placeholder' => 'LandLine Number'])}}

                @if ($errors->has('landline_no'))
                    <p class="text-danger"> {{ $errors->first('landline_no') }} </p>
                @endif
            </div>
        </div>

        
        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Address Line 1 </label> <span class="text-danger">*</span>
                <input type="text" placeholder="Address Line 1" name="addr1" class="form-control" id="role" value="{{ $data->address_line1 }}">
                @if ($errors->has('addr1'))
                    <p class="text-danger">{{ $errors->first('addr1') }}</p>
                @endif
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Address Line 2</label>
                <input type="text" placeholder="Address Line 2" name="addr2" class="form-control" id="role" value="{{ $data->address_line2 }}">
                @if ($errors->has('addr2'))
                    <p class="text-danger">{{ $errors->first('addr2') }}</p>
                @endif
            </div>
        </div>
        {{-- <div class="col-md-6">
                <div class="form-group">
                    <label for="address">Address</label>
                <textarea id="address" class="form-control" rows="3" name="address">{{ $data->address }}</textarea>
                    @if ($errors->has('address'))
                        <p class="text-danger">{{ $errors->first('address') }}</p>
                    @endif
                </div>
        </div> --}}
        </div>


    <div class="col-sm-12">
        <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
        <a href="{{ route('mycalls.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
    </div>
</div>
{!!Form::close()!!}
</div>
                        </div>
        </div>
        </div>
    </div>
    </div>
    </div>
</div>


@section('scripts')
    <script>
    let d = new Date;



    $('.followup').datepicker({
        autoclose: true,
        format: 'yyyy-mm-dd',
        startDate: d
        });

    </script>

@endsection
@endsection
