@extends('layouts.master')
@section('title', 'users')
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Users</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="/users">users</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
  <div class="page-body">
        <div class="container_fluid px-2">
                @include('flash::message')
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-info">
                            <div class="card-header  py-2 ">
                                @if(Session::has('success'))

                                    <div class="alert alert-success">

                                    <strong>Success: </strong>{{ Session::get('success') }}

                                    </div>

                                    @endif
                                <h5 class="d-inline-block"> {{ str_plural('User', $result->count()) }}</h5>
                                <span class="float-right">
                                    @can('add_users')
                                        <a href="{{ route('users.create') }}" class="btn btn-info btn-sm"> <i class="glyphicon glyphicon-plus-sign"></i> Add a New User</a>
                                    @endcan
                                </span>
                            </div>

                            <div class="card-body">
                                <div class="">
                                    <table class="table table-bordered table-striped table-hover" id="datatable">
                                        <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Name</th>
                                            <th>Mobile No</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Created at</th>
                                            @can('edit_users', 'delete_users')
                                            <th class="text-center">Actions</th>
                                            @endcan
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($result as $item)
                                            <tr>
                                                <td>{{ $item->id }}</td>
                                                <td>
                                                    <a href="#">
                                                    <div class="media">
                                                        <img class="align-self-left img-50" src="{{(isset($item->employee->profile_image))? $item->employee->profile_image : '/images/avatar.jpg'}}" alt="">
                                                        <div class="media-body ml-2">
                                                            <div class=""><strong> {{$item->first_name}}  {{$item->last_name}}, {{$item->id}}</strong></div>
                                                            {{$item->email}}
                                                        </div>
                                                    </div>
                                                    </a>

                                                    <!-- <a href="#">
                                                        <div class="media">
                                                            <img class="align-self-left img-50" src="/images/user.png" alt="">
                                                            <div class="media-body ml-2">
                                                                <div class=""><strong> {{$item->first_name}} {{$item->last_name}}, {{$item->id}}</strong></div>
                                                                {{ $item->email }}
                                                            </div>
                                                        </div>
                                                    </a> -->
                                                </td>
                                                <td>{{ $item->mobile }}</td>
                                                <td>{{ $item->roles->implode('name', ', ') }}</td>
                                                <td>{{ ($item->is_active == 1)? 'Acive':'Deactivated' }}</td>
                                                <td>{{ $item->created_at->toFormattedDateString() }}</td>

                                                @can(['edit_users','delete_users'])
                                                <td >

                                                    @can('edit_users')
                                                    <a href="{{ route('users.edit',$item->id)  }}" data-toggle="tooltip" data-placement="top" title="Edit User" class="text-info">
                                                           <i class="fa fa-pencil-alt"></i>
                                                        </a>

                                                    <a href="{{ url('/change-status/'.$item->slug )}}" class="mx-2 " data-toggle="tooltip" data-placement="top" title="{{ ($item->is_active != 1)? 'Unlock Employee' : 'Lock Employee' }} "><i class="fa  fa-lg {{ ($item->is_active != 1)? 'fa-lock' : 'fa-unlock' }} " ></i></a>


                                                    @endcan
                                                    @if ($item->is_invited != 1)
                                                    <a href="{{ url('/invite-user/'.$item->slug )}}" class="mx-2" data-toggle="tooltip" data-placement="top" title="Invite User"><i class="far fa-user-circle fa-lg"></i></a>
                                                    @endif
                                                    {{-- @include('shared._actions', [
                                                        'entity' => 'users',
                                                        'id' => $item->slug
                                                    ]) --}}
                                                </td>
                                                @endcan
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>

                                    <div class="text-center">
                                      
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
  </div>
@endsection
