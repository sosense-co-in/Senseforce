@extends('layouts.master')
@section('title', 'Organizations')
@section('style')


@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test">Add Organization</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('organizations.index')}}">Add Organization</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->
<div class="page-body">
    <div class="card">
        <div class="card-header card-info card-outline border-bottom"><h5>Add Organization Details</h5>
                    </div>
        <div class="card-body">
        <form action="{{ route('organizations.store') }}" method="post">
            @csrf
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="org_name">Organization Name</label>
                        <input id="org_name" class="form-control" type="text" name="org_name" placeholder="Organization Name"  value="{{ old('org_name') }}">
                         @if ($errors->has('org_name')) <p class="text-danger">{{ $errors->first('org_name') }}</p> @endif

                    </div>
                </div>

                <div class="form-group col-md-4">
                        <label for="">Line of Buisness</label>
                        {!! Form::select('line_of_business', $line_of_business, null, ['class'=>'form-control','placeholder' => 'Please Select']) !!}

                        @if ($errors->has('line_of_business')) <p class="text-danger">{{ $errors->first('line_of_business') }}</p> @endif
                </div>
                <div class="form-group col-md-4">
                      <label for="email">Email</label>
                      <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="{{old('email')}}">
                      @if ($errors->has('email')) <p class="text-danger">{{ $errors->first('email') }}</p> @endif

                    </div>
                    <div class="form-group col-md-4">
                      <label for="inputPassword3">Mobile No.</label>
                      <input type="text" class="form-control" id="inputPassword3" name="mobile_no" placeholder="Mobile No." value="{{old('mobile_no')}}">
                        @if ($errors->has('mobile_no')) <p class="text-danger">{{ $errors->first('mobile_no') }}</p> @endif

                    </div>

                  <div class="form-group col-md-4">
                    <label for="inputAddress">Website</label>
                    <input type="text" class="form-control" id="" name="website" placeholder="Website" value="{{old('website')}}">
                    @if ($errors->has('website')) <p class="text-danger">{{ $errors->first('website') }}</p> @endif
                  </div>

                      <div class="form-group col-md-4">
                        <label for="">Address line 1</label>
                        <input type="" class="form-control" id="" name="address_line1" placeholder="Address" value="{{old('address_line1')}}">
                        @if ($errors->has('address_line1')) <p class="text-danger">{{ $errors->first('address_line1') }}</p> @endif
                      </div>

                    <div class="form-group col-md-4">
                      <label for="inputAddress">Address line 2</label>
                      <input type="text" class="form-control" id="" placeholder="Address" name="address_line2" value="{{old('address_line2')}}">
                      @if ($errors->has('address_line2')) <p class="text-danger">{{ $errors->first('address_line2') }}</p> @endif
                    </div>
                    <div class="form-group col-md-4">
                            <label for="">Country</label>
                            {!! Form::select('country', $countries, null, ['class'=>'form-control','placeholder' => 'Please Select','id'=>'country-perm'  ]) !!}

                            @if ($errors->has('country')) <p class="text-danger">{{ $errors->first('country') }}</p> @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="">state</label>
                            {!! Form::select('state', [''=>'Select State'], null, ['class'=>'form-control search-state','id'=>'state-perm','data-desc'=>'perm']) !!}

                            @if ($errors->has('state')) <p class="text-danger">{{ $errors->first('state') }}</p> @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="">City</label>
                            {!! Form::select('city', [''=>'Select City'], null, ['class'=>'form-control select-city','data-desc'=>'perm','id'=>'city-perm']) !!}
                            @if ($errors->has('city')) <p class="text-danger">{{ $errors->first('city') }}</p> @endif
                        </div>


                         <div class="form-group col-md-4">
                            <!-- <label for="inputEmail3">Location</label> -->
                          {!! Form::label('location', 'Location') !!}
                                    {!! Form::select('location', [''=>'Select City'], null, ['class'=>'form-control select-location','data-desc'=>'perm','id'=>'location-perm']) !!}
                          @if ($errors->has('location')) <p class="text-danger">{{ $errors->first('location') }}</p> @endif
                    </div>
                        <div class="form-group col-md-4">
                          <label for="inputZip">Zip Code</label>
                          <input type="text" class="form-control" name="zipcode" id="inputZip" placeholder="Zip code" value="{{old('zipcode')}}">
                          @if ($errors->has('zipcode')) <p class="text-danger">{{ $errors->first('zipcode') }}</p> @endif
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary float-right">Submit</button>
                            <a href="{{route('organizations.index')}}" class="btn btn-secondary float-right m-r-5">Back</a>
                        </div>

            </div>
        </form>
      </div>
    </div>
</div>






@endsection
