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
                    <h4 class="test">Employee Profiles</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('employees.index')}}">Employees</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
    <!-- @include('flash::message') -->
     @if (Session::has('msg'))
    <div class="alert alert-success alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Success!</strong> {{ Session::get('msg') }}.
    </div>
    @endif
    <div class="card">
        <div class="card-header border-bottom pb-2">
            Tatal Employee {{count($employees)}}
        <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm float-right">Add Employee Profile</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="datatable">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Joining Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                  $x = 1;
                ?>
                    @foreach ($employees as $item)
                    <tr>
                        <td>{{$x++}}</td>
                        <td>
                        <a href="{{ route('employees.show',$item->id) }}">
                                <div class="media">
                                    <img class="align-self-left img-50" src="{{(isset($item->profile_image))? $item->profile_image : '/images/avatar.jpg'}}" alt="">
                                    <div class="media-body ml-2">
                                        <div class=""><strong> {{$item->first_name}}  {{$item->last_name}}, {{$item->id}}</strong></div>
                                        @if(isset($item->designation) && isset($item->designation['name']))
                                            {{$item->designation['name']}}
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </td>
                        <td>
                            @if(isset($item->department) && isset($item->department['name']))
                                {{$item->department['name']}}
                            @endif
                        </td>
                        <td>{{ date('d-M-Y',strtotime($item->date_of_joining))}}</td>
                        <td>{{ ($item->is_active == 1)? 'Active':'Deactivated' }}</td>
                        <td>
                            @can('edit_users')
                                <a href="{{ route('employees.edit',$item->id)  }}" data-toggle="tooltip" data-placement="top" title="Edit" class="text-info">
                                <i class="fa fa-pencil-alt"></i>
                            </a>
                            <a href="{{ url('/change-status/'.$item->user->slug )}}" class="mx-2" data-toggle="tooltip" data-placement="top" title="{{ ($item->is_active != 0)? 'Deactive Employee' : 'Active Employee' }}"><i class="fa  fa-lg {{ ($item->is_active != 1)? 'fa-lock' : 'fa-unlock' }}"></i></a>
                            @endcan
                            @if ($item->user->is_invited != 1)
                                <a href="{{ url('/invite-user/'.$item->user->slug )}}" class="mx-2" data-toggle="tooltip" data-placement="top" title="Invite User"><i class="far fa-user-circle fa-lg"></i></a>
                            @endif
                            {{-- @include('shared.action',[
                                'entity'=>'employees',
                                'id' => $item->id
                            ]) --}}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@section('scripts')

@endsection
