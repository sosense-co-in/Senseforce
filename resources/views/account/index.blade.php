@extends('layouts.master')
@section('title', 'Accounts')
@section('style')
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <div class="d-inline">
                        <h4 class="test text-dark">Accounts</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="">Accounts</a> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->
    <div class="page-body">
        <div class="container_fluid px-2">
            @if (Session::has('msg'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong>Success!</strong> {{ Session::get('msg') }}.
                </div>
            @endif
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h5 class="d-inline-block">All Accounts : {{ count($accounts) }}</h5>
                    <a href="{{ route('account.create') }}" class="btn float-right btn-info btn-sm">Add New</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover" id="datatable">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th class="px-4 py-2">Customer Code</th>
                                    <th>Account Name</th>
                                    <th>Phone No.</th>
                                    <th>Fax No.</th>
                                    <th>industry</th>
                                    <th>Website</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $x = 1;
                                @endphp
                                @foreach ($accounts as $account)
                                    <tr>
                                        <td>{{ $x++ }}</td>
                                        <td class="border px-4 py-2">{{ $account->customer_code }}</td>

                                        <td>
                                            <a href="{{ route('account.show', $account->id) }}">{{ $account->name }}</a>
                                        </td>
                                        <td>{{ $account->phone }}</td>
                                        <td>{{ $account->fax_no }}</td>
                                        <td>{{ $account->industry }}</td>
                                        <td>{{ $account->website }}</td>
                                        <td>
                                            <a data-toggle="tooltip" class="mx-2" data-placement="top"
                                                data-original-title="Edit" href="{{ route('account.edit', $account->id) }}">
                                                <i class="ti-pencil"></i></a>
                                            <a data-toggle="tooltip" data-placement="top" data-original-title="Delete"
                                                href="/account/delete/{{ $account->id }}"><i class="ti-trash"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script></script>
@endsection
