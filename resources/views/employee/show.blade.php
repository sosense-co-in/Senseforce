@extends('layouts.master')
@section('title', 'Organizations')
@section('style')
<style>
.avatar-upload {
  position: relative;
  max-width: 205px;
  margin: -15px auto;
}
.avatar-upload .avatar-edit {
  position: absolute;
  right: 12px;
  z-index: 1;
  top: 10px;
}
.avatar-upload .avatar-edit input {
  display: none;
}
.avatar-upload .avatar-edit input + label {
  display: inline-block;
  width: 34px;
  height: 34px;
  margin-bottom: 0;
  border-radius: 100%;
  background: #FFFFFF;
  border: 1px solid transparent;
  box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
  cursor: pointer;
  font-weight: normal;
  transition: all 0.2s ease-in-out;
}
.avatar-upload .avatar-edit input + label:hover {
  background: #f1f1f1;
  border-color: #d6d6d6;
}
/* .avatar-upload .avatar-edit input + label:after {
  content: "\f040";
  font-family: 'FontAwesome';
  color: #757575;
  position: absolute;
  top: 10px;
  left: 0;
  right: 0;
  text-align: center;
  margin: auto;
} */
.avatar-upload .avatar-preview {
  width: 160px;
  height: 160px;
  position: relative;
  border-radius: 100%;
  border: 6px solid #F8F8F8;
  box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.1);
}
.avatar-upload .avatar-preview > div {
  width: 100%;
  height: 100%;
  border-radius: 100%;
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;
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
                    <h4 class="test">Employee Profile</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">MyProfile</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
    <div class="row">
        <div class="col-lg-12">
            <div class="cover-profile">
                <div class="profile-bg-img">
                    <img class="profile-bg-img img-fluid" src="/images/user-profile/bg1.jpg" alt="bg-img">
                    <div class="card-block user-info">
                        <div class="col-md-12">
                            <div class="media-left">
                                <form action="/uploadProfile" method="POST" enctype="multipart/form-data" id="uploadImage">
                                        @csrf @method('PATCH')
                                    <div class="avatar-upload">
                                        <div class="avatar-edit">
                                            <input type='file' id="imageUpload" accept=".png, .jpg, .jpeg" name="profile_image" />
                                            <label for="imageUpload"> <i class="fa fa-pencil-alt pl-2 pt-2"></i> </label>
                                        </div>
                                        <div class="avatar-preview">
                                            <div id="imagePreview" style="background-image: url({{(isset($emp->profile_image))? $emp->profile_image : '/images/avatar.jpg'}});">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            {{-- <a href="#" class="profile-image">
                                <img class="user-img img-radius img-fluid" src="{{(isset($emp->profile_image))? $emp->profile_image : '/images/avatar.jpg'}}" alt="user-img">
                            </a> --}}
                            </div>
                            <div class="media-body row">
                                <div class="col-lg-12">
                                    <div class="user-title">
                                        <h2>{{ $emp->first_name }} {{ $emp->last_name }}</h2>
                                        <span class="text-white">{{ ($emp->designation != null)?$emp->designation['name'] : "" }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="pull-right cover-btn">
                                        <div class=" m-r-10 m-b-5 text-light"><i class="icofont icofont-ui-email"></i> {{$emp->email}}</div>
                                        <span class=" m-r-10 m-b-5 text-light"><i class="icofont icofont-iphone"></i> {{$emp->mobile}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-9">
            <div class="card social-tab">
                <ul class="nav nav-tabs md-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#home3" role="tab">My Profile</a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#profile3" role="tab">Work Details</a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#messages3" role="tab">Contact Details</a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#settings3" role="tab">Account Details</a>
                        <div class="slide"></div>
                    </li>
                </ul>
            </div>
            <div class="tab-content">
                <div class="tab-pane active" id="home3" role="tabpanel">
                    <div class="card mb-2">
                        <div class="card-header">
                            <h5 class="card-header-text">Basic Information</h5>
                        </div>
                        <div class="card-block">
                            <div id="view-info" class="row">
                                <div class="col-lg-12 col-md-12">
                                    <table class="table table-responsive m-b-0">
                                        <tr>
                                            <th class="social-label b-none p-t-0">Full Name</th>
                                            <td class="social-user-name b-none p-t-0 ">: {{ $emp->first_name }} {{ $emp->middle_name }} {{ $emp->last_name }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none">Gender</th>
                                            <td class="social-user-name b-none ">: {{ $emp->gender }}</td>
                                            </tr>
                                        <tr>
                                            <th class="social-label b-none">Birth Date</th>
                                            <td class="social-user-name b-none ">: {{ $emp->date_of_birth }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none">Marital Status</th>
                                            <td class="social-user-name b-none ">: {{ $emp->marital_status }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none ">Permanent Address</th>
                                            <td class="social-user-name b-none ">: {{isset($emp->permanent_addr1) ? $emp->permanent_addr1.',' : ''}} {{ isset($emp->permanent_addr2) ? $emp->permanent_addr2.',' : '' }} {{isset($emp->city['name']) ? $emp->city['name'].',' : ''}} {{isset($emp->state['name']) ? $emp->state['name'].'-' : '' }} {{ $emp->permanent_pincode }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none p-b-0">Correspondant Address</th>
                                            <td class="social-user-name b-none p-b-0 ">: {{isset($emp->temp_addr1) ? $emp->temp_addr1.',' : ''}} {{isset($emp->temp_addr2) ? $emp->temp_addr2.',' : '' }} {{isset($emp->corresp_city['name']) ? $emp->corresp_city['name'].',' : '' }} {{isset($emp->corresp_state['name']) ? $emp->corresp_state['name'].'-' : '' }} {{ $emp->temp_pincode }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-1">
                        <div class="card-header">
                            <h5 class="card-header-text">Bank And Ids</h5>
                        </div>
                        <div class="card-block">
                            <div id="view-info" class="row">
                                <div class="col-lg-12 col-md-12">
                                    <table class="table table-responsive m-b-0">
                                        <tr>
                                            <th class="social-label b-none p-t-0">Bank Name</th>
                                            <td class="social-user-name b-none p-t-0 ">: {{ $emp->bank_name }} </td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none">Account No</th>
                                            <td class="social-user-name b-none ">: {{ $emp->account_no }}</td>
                                            </tr>
                                        <tr>
                                            <th class="social-label b-none">Branch Name</th>
                                            <td class="social-user-name b-none ">: {{ $emp->branch_name }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none">IFSC Code</th>
                                            <td class="social-user-name b-none ">: {{ $emp->ifsc_code }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none ">PAN No</th>
                                            <td class="social-user-name b-none ">: {{ $emp->pan_no }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none p-b-0">Adhar No</th>
                                            <td class="social-user-name b-none p-b-0 ">: {{ $emp->adhar_no }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="profile3" role="tabpanel">
                    <div class="card mb-2">
                        <div class="card-header">
                            <h5 class="card-header-text">Employment Details</h5>
                        </div>
                        <div class="card-block">
                            <div id="view-info" class="row">
                                <div class="col-lg-12 col-md-12">
                                    <table class="table table-responsive m-b-0">
                                        <tr>
                                            <th class="social-label b-none p-t-0">Organization</th>
                                            <td class="social-user-name b-none p-t-0 ">: {{ $emp->organization->org_name }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none">Department</th>
                                            <td class="social-user-name b-none ">: {{ ($emp->fk_department_id != null)? $emp->department['name'] : " " }}</td>
                                            </tr>
                                        <tr>
                                            <th class="social-label b-none">Designation</th>
                                            <td class="social-user-name b-none ">: {{($emp->designation != null)?$emp->designation['name'] : "" }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none">Date of Joining</th>
                                            <td class="social-user-name b-none ">: {{ $emp->date_of_joining }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none ">Role</th>
                                            <td class="social-user-name b-none ">: {{ implode(' , ',$emp->user->getRoleNames()->toArray()) }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none ">Source of Hire</th>
                                            <td class="social-user-name b-none ">: {{ ($emp->sourceofhire != null)?$emp->sourceofhire->name: " " }}</td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none p-b-0">Employee Status</th>
                                            <td class="social-user-name b-none p-b-0 ">: {{ $emp->status['name'] }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-2">
                        <div class="card-header">
                            <h5 class="card-header-text">Education Details</h5>
                        </div>
                        <div class="card-block">
                            <div id="view-info" class="row">
                                <div class="col-md-12">
                                    @if (count($emp->education) > 0)
                                    <table class="table  table-responsive table-striped m-b-0">
                                        <tr>
                                            <th class="">Degree/Diploma</th>
                                            <th class="">School Name</th>
                                            <th class="">Field of Study</th>
                                            <th class="">Completed Date</th>
                                            <th class="">Additional Note</th>
                                        </tr>


                                        @foreach ($emp->education as $item)
                                        <tr>
                                            <td class="">{{ $item->education['name'] }}</td>
                                            <td class="">{{ $item->school_name }}</td>
                                            <td class="">{{ $item->field_of_study }} </td>
                                            <td class="">{{ $item->date_of_completion }}</td>
                                            <td class="">{{ $item->additional_note }}</td>
                                        </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <h6> No data found</h6>
                                @endif

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-2">
                        <div class="card-header">
                            <h5 class="card-header-text">Previous Work History</h5>
                        </div>
                        <div class="card-block">
                            <div id="view-info" class="row">
                                <div class="col-md-12">
                                @if (count($emp->workHistories) > 0)
                                    <table class="table  table-striped m-b-0 table-responsive">
                                        <tr>
                                            <th class="">Company Name</th>
                                            <th class="">Job Title</th>
                                            <th class="">Time Period</th>
                                            <th class="">Job Description</th>
                                        </tr>
                                        @foreach ($emp->workHistories as $item)
                                        <tr>
                                            <td class="">{{ $item->company_name }}</td>
                                            <td class="">{{ $item->job_title }}</td>
                                            <td class="">{{ $item->from_date }} To {{ $item->to_date }}</td>
                                            <td class="">{{ $item->description }}</td>
                                        </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <h6> No data found </h6>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="messages3" role="tabpanel">
                    <div class="card mb-2">
                        <div class="card-header">
                            <h5 class="card-header-text">Emergency Contact Details</h5>
                        </div>
                        <div class="card-block">
                            <div id="view-info" class="row">
                                <div class="col-md-12">
                                @if (count($emp->emergency) > 0)
                                    <table class="table  table-striped m-b-0 table-responsive">
                                        <tr>
                                            <th class="">Full Name</th>
                                            <th class="">Relation</th>
                                            <th class="">Contact No</th>
                                            <th class="">Address</th>
                                        </tr>
                                        @foreach ($emp->emergency as $item)
                                        <tr>
                                            <td class="">{{ $item->name }}</td>
                                            <td class="">{{ $item->ralation }}</td>
                                            <td class="">{{ $item->contact_no }} </td>
                                            <td class="">{{ $item->address }}</td>
                                        </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <h6> No data found</h6>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-2">
                        <div class="card-header">
                            <h5 class="card-header-text">Dependant Details</h5>
                        </div>
                        <div class="card-block">
                            <div id="view-info" class="row">
                                <div class="col-md-12">
                                @if (count($emp->dependants) > 0)
                                    <table class="table  table-striped m-b-0">
                                        <tr>
                                            <th class="">Full Name</th>
                                            <th class="">Relation</th>
                                            <th class="">Contact No</th>
                                            <th class="">Birth Date</th>
                                        </tr>

                                        @foreach ($emp->dependants as $item)
                                        <tr>
                                            <td class="">{{ $item->name }}</td>
                                            <td class="">{{ $item->ralation }}</td>
                                            <td class="">{{ $item->contact_no }}</td>
                                            <td class="">{{ $item->date_of_birth }} </td>
                                        </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <h6>No data found</h6>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="settings3" role="tabpanel">
                    <div class="card mb-2">
                        <div class="card-header">
                            <h5 class="card-header-text">User Account Details</h5>
                        </div>
                        <div class="card-block">
                            <div id="view-info" class="row">
                                <div class="col-lg-12 col-md-12">
                                    <table class="table table-responsive m-b-0">
                                        <tr>
                                            <th class="social-label b-none p-t-0">Username</th>
                                            <td class="social-user-name b-none p-t-0 ">: {{ $emp->email }} </td>

                                        </tr>
                                        <tr>
                                            <th class="social-label b-none p-t-0">Password</th>
                                            {{-- <td class="social-user-name b-none p-t-0 " id="password-label">: ********
                                                <input type="text" id="password_input" value="{{ $emp->password }}" class="d-none">
                                            </td> --}}
                                            <td class="social-user-name b-none p-t-0">:
                                                <span id="password-label" class="">********</span>

                                                {{-- <span class="float-right"><i class="ti-pencil" id="edit-account-info"></i></span> --}}
                                                <input type="password"  id="password_input" value="" class="d-none">
                                            </td>
                                        </tr>
                                        <tr class="d-none" id="newpass-label">
                                            <th class="social-label b-none p-t-0 " >New Password</th>
                                            <td class="social-user-name b-none p-t-0">:
                                                    <span id="password-label" class=""> <input type="password" id="newpass_input" placeholder="New Password" value="" class="d-none"></span>
                                            </td>
                                        </tr>
                                        <tr class="d-none"  id="confirmpass-label">
                                                <th class="social-label b-none p-t-0" >Confirm Password</th>
                                                <td class="social-user-name b-none p-t-0">:
                                                        <span id="password-label" class="">  <input type="password" id="confirmpass_input"  placeholder="Confirm Password" value="" class="d-none"></span>
                                                </td>
                                        </tr>
                                        <tr>
                                                <th class="social-label b-none p-t-0"></th>
                                                <td class="social-user-name b-none p-t-0">
                                                        <span id="password-label" class=""><button class="float-right d-none" data-id = "{{ $emp->user->id }}" id="submit-password">Save</button> </span>
                                                </td>
                                        </tr>
                                        <tr>
                                            <th class="social-label b-none p-t-0">Status</th>
                                            <td class="social-user-name b-none p-t-0 ">: {{ ($emp->is_active == 1) ? "Active" : "Deactive" }}</td>

                                        </tr>
                                    </table>
                                    @if ($emp->user->is_invited != 1)
                                    <a href="{{ url('/invite-user/'.$emp->user->slug )}}" class="mx-2 btn btn-sm" data-toggle="tooltip" data-placement="top" title="Invite User" class="btn btn-primary btn-sm"><i class="fa fa-user "></i>Invite User</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5>Managers</h5>
                </div>
                <div class="card-block user-box">
                    @if (count($emp->managers) != 0)
                        @foreach ($emp->managers as $manager)
                            <div class="media m-b-10">
                                <a class="media-left" href="#!">
                                    <img class="media-object img-radius" src="{{(isset($manager->profile_image))? $manager->profile_image : '/images/avatar.jpg'}}" alt="Generic placeholder image" data-toggle="tooltip" data-placement="top" title="user image">
                                </a>
                                <div class="media-body">
                                    <div class="chat-header">{{$manager->first_name}} {{$manager->last_name}}</div>
                                    <div class="text-muted social-designation">{{$manager->designation['name']}}</div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            @if (count($emp->managees) != 0 )
            <div class="card">
                <div class="card-header">
                    <h5>Managees</h5>
                </div>
                <div class="card-block user-box">

                        @foreach ($emp->managees as $managee)
                            <div class="media m-b-10">
                                <a class="media-left" href="#!">
                                    <img class="media-object img-radius" src="{{(isset($managee->profile_image))? $managee->profile_image : '/images/avatar.jpg'}}" data-toggle="tooltip" data-placement="top" title="user image">
                                </a>
                                <div class="media-body">
                                    <div class="chat-header">{{$managee->first_name}} {{$managee->last_name}}</div>
                                    <div class="text-muted social-designation">{{$managee->designation['name']}}</div>
                                </div>
                            </div>
                        @endforeach

                </div>
            </div>
            @endif
            {{-- <div class="card">
                <div class="card-header">
                    <h5>Quick Links</h5>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Title</h5>
                    <p class="card-text">Content</p>
                </div>
            </div> --}}
        </div>
    </div>
</div>
@endsection
@section('scripts')

@endsection
