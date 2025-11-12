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
                    <h4 class="test"> Update Organization</h4>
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
            <div class="card-header card-info card-outline border-bottom"><h5>Update Organization Details</h5>
                    </div>
            <div class="card-body">
            <form action="{{ route('organizations.update', $organization->id) }}" method="post">
                    @method('PUT') @csrf
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="org_name">Organization Name</label>
                            <input id="org_name" class="form-control" type="text" name="org_name" value="{{ $organization->org_name }}">
                            @if ($errors->has('org_name')) <p class="text-danger">{{ $errors->first('org_name') }}</p> @endif

                        </div>
                    </div>
                    <div class="form-group col-md-3">
                            <label for="">Line of Buisness</label>
                            {!! Form::select('line_of_business', $line_of_business, $organization->line_of_business, ['class'=>'form-control','placeholder' => 'Select Line of Business','id'=>'country-perm'  ]) !!}

                           <!--  <select class="form-control" id="" name="line_of_business" value="{{$organization->line_of_business}}">
                              <option value="">Select Line of Business</option>
                              <option value="1" @if($organization->line_of_business == 1)  selected @endif>Software</option>
                              <option value="2" @if($organization->line_of_business == 2) selected  @endif>Marketing</option>
                              <option value="3" @if($organization->line_of_business == 3) selected  @endif>Hardware</option>
                              <option value="4" @if($organization->line_of_business == 4) selected  @endif>Networking</option>
                            </select> -->
                             @if ($errors->has('line_of_business')) <p class="text-danger">{{ $errors->first('line_of_business') }}</p> @endif
                    </div>
                    <div class="form-group col-md-3">
                          <label for="email">Email</label>
                          <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="{{ $organization->email }}">
                          @if ($errors->has('email')) <p class="text-danger">{{ $errors->first('email') }}</p> @endif

                        </div>
                        <div class="form-group col-md-3">
                          <label for="inputPassword3">Mobile No.</label>
                          <input type="text" class="form-control" id="inputPassword3" name="mobile_no" placeholder="Mobile No." value="{{ $organization->mobile_no }}">
                          @if ($errors->has('mobile_no')) <p class="text-danger">{{ $errors->first('mobile_no') }}</p> @endif

                        </div>

                      <div class="form-group col-md-3">
                        <label for="inputAddress">Website</label>
                        <input type="text" class="form-control" id="" name="website" placeholder="Website" value="{{ $organization->website }}">
                        @if ($errors->has('website')) <p class="text-danger">{{ $errors->first('website') }}</p> @endif

                      </div>

                          <div class="form-group col-md-3">
                            <label for="">Address line 1</label>
                            <input type="" class="form-control" id="" name="address_line1" placeholder="Address" value="{{ $organization->address_line1 }}">
                        @if ($errors->has('address_line1')) <p class="text-danger">{{ $errors->first('address_line1') }}</p> @endif

                          </div>

                        <div class="form-group col-md-3">
                          <label for="inputAddress">Address line 2</label>
                          <input type="text" class="form-control" id="" placeholder="Address" name="address_line2" value="{{ $organization->address_line2 }}">
                        @if ($errors->has('address_line2')) <p class="text-danger">{{ $errors->first('address_line2') }}</p> @endif

                        </div>
                        <div class="form-group col-md-3">
                            <label for="">Country</label>
                            {!! Form::select('country', $countries, $organization->country_id, ['class'=>'form-control','placeholder' => 'Please Select','id'=>'country-perm'  ]) !!}

                            @if ($errors->has('country')) <p class="text-danger">{{ $errors->first('country') }}</p> @endif

                            </div>
                            <div class="form-group col-md-3">
                                <label for="">state</label>
                            {!! Form::select('state', [''=>'Select State'], null, ['class'=>'form-control search-state','id'=>'state-perm','data-desc'=>'perm']) !!}
                            <input type="hidden" name="perm_state_id" id="perm_state_id" value="{{$organization->state['id']}}">
                            <input type="hidden" name="perm_state_name" id="perm_state_name" value="{{$organization->state['name']}}">

                            @if ($errors->has('state')) <p class="text-danger">{{ $errors->first('state') }}</p> @endif
                            </div>
                            <div class="form-group col-md-3">
                                <label for="">City</label>
                                {!! Form::select('city', [''=>'Select City'], null, ['class'=>'form-control select-city','data-desc'=>'perm','id'=>'city-perm']) !!}
                                <input type="hidden" name="perm_city_id" id="perm_city_id" value="{{$organization->city['id']}}">
                                    <input type="hidden" name="perm_city_name" id="perm_city_name" value="{{$organization->city['name']}}">
                                @if ($errors->has('city')) <p class="text-danger">{{ $errors->first('city') }}</p> @endif
                            </div>
                            <div class="form-group col-md-3">
                                {!! Form::label('location', 'Location') !!}
                                {!! Form::select('location', [''=>'Select City'], null, ['class'=>'form-control select-location','data-desc'=>'perm','id'=>'location']) !!}
                                <input type="hidden" name="location_id" id="location_id" value="{{$organization->location['id']}}">
                                <input type="hidden" name="location_name" id="location_name" value="{{$organization->location['name']}}">
                                @if ($errors->has('location')) <p class="text-danger">{{ $errors->first('location') }}</p> @endif
                            </div>
                            <div class="form-group col-md-3">
                              <label for="inputZip">Zip</label>
                              <input type="text" class="form-control" name="zipcode" id="inputZip" value="{{ $organization->zipcode }}">
                              @if ($errors->has('zipcode')) <p class="text-danger">{{ $errors->first('zipcode') }}</p> @endif
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary float-right">Update</button>
                                <a href="{{route('organizations.index')}}" class="btn btn-secondary float-right m-r-5">Back</a>
                            </div>

                </div>
            </form>
          </div>
        </div>
    </div>







@endsection
