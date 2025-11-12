@extends('layouts.master')

@section('title', 'Emails')
@section('style')
<style>
</style>
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Email Configuration</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="">email</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body" >
    <div class="container-fluid px-2">
        <div class="card card-outline card-info" >
            @if(Session::has('flash_message'))
            <div class="alert alert-dismissable alert-success ">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                {{ Session::get('flash_message') }}
            </div>
        @endif
            <div class="col-md-12">
                <div class="card-header">
                    <h4>User Email Account Setup</h4>
                <a href="{{ route('user-email-config.create') }}" class="btn btn-primary float-right btn-sm">Add New</a>
                </div>
                <div class="card-body">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-striped table-bordered nowrap" id="datatable">
                            <thead>
                                <tr align="center">
                                    <th>User Name</th>
                                    <th>Email Id</th>
                                    <th>Host</th>
                                    <th>Port </th>
                                    <th>Encryption </th>
                                    <th>Action </th>
                                </tr>
                            </thead>
                            <tbody class="search-api" align="center">
                                @foreach($accounts as $account)
                                    <tr id="filter_global" >
                                        <td>{{$account->user->first_name }} {{$account->user->last_name }}</td>
                                        <td>{{ $account->username }}</td>
                                        <td>{{ $account->host }}</td>
                                        <td>{{ $account->port }}</td>
                                        <td>{{ $account->encryption }}</td>
                                        @can(['edit_users'])
                                        <td class="text-center">
                                            @include('shared.action',[
                                                'entity' => 'user-email-config',
                                                'id'=>$account->id

                                            ])
                                        </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
@section('scripts')
    <script type="text/javascript">
        function EnableDisableTextBox(checkuser) {
            var userpassword = document.getElementById("addpassword");
            userpassword.disabled = checkuser.checked ? false : true;
            if (!userpassword.disabled) {
                userpassword.focus();
            }
        }
    </script>
@endsection
