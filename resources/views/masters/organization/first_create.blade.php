<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Senseforce</title>

    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <link rel="icon" href="https://colorlib.com//polygon/adminty/files/assets/images/favicon.ico" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,800" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="/icon/themify-icons/themify-icons.css">

    <link rel="stylesheet" type="text/css" href="/icon/icofont/css/icofont.css">
<link rel="stylesheet" type="text/css" href="/css/style.css">
<link rel="stylesheet" type="text/css" href="/css/jquery.mCustomScrollbar.css">
<link rel="stylesheet" href="/vendor/select2/css/select2.min.css" />

</head>
<body>
    <div id="pcoded" class="pcoded load-height">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
            <nav class="navbar header-navbar pcoded-header auth-header" header-theme="theme1">
                <div class="navbar-wrapper">
                    <div class="navbar-logo" logo-theme="theme1">
                        <a class="mobile-menu" id="mobile-collapse" href="#!">
                            <i class="feather icon-menu"></i>
                        </a>
                        <a href="/home">
                            <h3 class=""><em>SenseForce</em></h3>
                        </a>
                        <a class="mobile-options">
                            <i class="feather icon-more-horizontal"></i>
                        </a>
                    </div>
                   <!--  <h3 class=""><em>Sensefox</em></h3> -->
                    <div class="navbar-container container-fluid">
                        <ul class="nav-left">
                            <li class="header-search">
                                <div class="main-search morphsearch-search">
                                    <div class="input-group">
                                    <span class="input-group-addon search-close"><i class="feather icon-x"></i></span>
                                    <input type="text" class="form-control">
                                    <span class="input-group-addon search-btn"><i class="feather icon-search"></i></span>
                                    </div>
                                </div>
                            </li>
                            <li>
                            <a href="#!" onclick="javascript:toggleFullScreen()">
                                <i class="feather icon-maximize full-screen"></i>
                            </a>
                            </li>
                        </ul>
                        <ul class="nav-right">
                            <li class="user-profile header-notification">
                                <div class="dropdown-primary dropdown">
                                    <div class="dropdown-toggle" data-toggle="dropdown">
                                        <img src="/images/avatar-4.jpg" class="img-radius" alt="User-Profile-Image">
                                        <span>{{ auth()->user()->name }}</span>
                                        <i class="feather icon-chevron-down"></i>
                                    </div>
                                    <ul class="show-notification profile-notification dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
                                        <li>
                                            <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                            document.getElementById('logout-form').submit();">
                                            <i class="feather icon-log-out"></i> Logout
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                    @csrf
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
        <section class="with-header">
            <div class="container mt-5">
                @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <ul>
                        <li>
                            {{ $error }}
                        </li>
                    </ul>
                @endforeach
        @endif
                <div class="card mt-3">
                    <div class="card-header">
                        <h4 class="text-muted">Please fill the Organization Details</h>
                    </div>


            <div class="card-body">
                    <form action="{{ route('organizations.store') }}" method="post">
                           @csrf
                        <div class="row px-5">
                           <div class="col-md-4">
                                <div class="form-group">
                                     <label for="org_name">Organization Name</label>
                                         <input id="org_name" class="form-control" type="text" name="org_name" placeholder="Organization Name"  value="{{ old('org_name') }}">
                                            @if ($errors->has('org_name')) <p class="text-danger">{{   $errors->first('org_name') }}</p> @endif

                                </div>
                           </div>


                                <div class="form-group col-md-4">
                                      <label for="">Email</label>
                                      <input id="" class="form-control" type="text" name="email" placeholder="Email"  value="{{ old('email') }}">
                                        @if ($errors->has('email')) <p class="text-danger">{{ $errors->first('email') }}</p> @endif


                                </div>
                                <div class="form-group col-md-4">
                                      <label for="">Mobile No</label>
                                      <input id="" class="form-control" type="text" name="mobile_no" placeholder="Mobile No"  value="{{ old('mobile_no') }}">
                                        @if ($errors->has('mobile_no')) <p class="text-danger">{{ $errors->first('mobile_no') }}</p> @endif


                                </div>
                                 <div class="form-group col-md-4">
                                    <label for="inputAddress">Website</label>
                                    <input type="text" class="form-control" id="" name="website" placeholder="Website" value="{{old('website')}}">
                                    @if ($errors->has('website')) <p class="text-danger">{{ $errors->first('website') }}</p> @endif
                                </div>
                                <div class="form-group col-md-4">
                                      <label for="">Address Line 1</label>
                                      <input id="" class="form-control" type="text" name="address_line1" placeholder="Address Line 1"  value="{{ old('address_line1') }}">
                                        @if ($errors->has('address_line1')) <p class="text-danger">{{ $errors->first('address_line1') }}</p> @endif


                                </div>
                                <div class="form-group col-md-4">
                                      <label for="">Address Line 2</label>
                                      <input id="" class="form-control" type="text" name="address_line2" placeholder="Address Line 2"  value="{{ old('address_line2') }}">
                                        @if ($errors->has('address_line2')) <p class="text-danger">{{   $errors->first('address_line2') }}</p> @endif


                                </div>
                                <div class="form-group col-md-4">
                                    <label for="">Country</label>
                                    {!! Form::select('country', $countries, old('country'), ['class'=>'form-control','placeholder' => 'Please Select','id'=>'country-perm'  ]) !!}

                                    @if ($errors->has('country')) <p class="text-danger">{{ $errors->first('country') }}</p> @endif
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="">state</label>
                                    {!! Form::select('state', [''=>'Select State'], old('state'), ['class'=>'form-control search-state','id'=>'state-perm','data-desc'=>'perm']) !!}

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

                        </div>
                </div>
                     </div>
                </div>
            </div>
        </section>


<script src="{{ asset('js/app.js') }}"></script>
        <script type="text/javascript" src="/vendor/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="/vendor/advance-elements/custom.js"></script>
    </body>
</html>
