@extends('layouts.master')
@section('title', 'Contact')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Contacts</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('contact.index')}}">Contacts</a> </li>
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
            <h5 class="d-inline-block">All Contacts : {{count($contacts)}}</h5>

                <a href="{{route('contact.create')}}" class="btn float-right btn-info btn-sm">Add New</a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="datatable">
                    <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Name</th>
                        <th>Account</th>
                        <th>Title</th>
                        <th>Mobile No.</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $x = 1;
                    @endphp
                    @foreach($contacts as $contact)
                        <tr>
                        <td>{{$x++}}</td>
                        <td>
                            <a href="{{ route('contact.show',$contact->id) }}">{{ $contact->salutation }} {{ $contact->first_name }}  {{ $contact->last_name }}</a>
                        </td>
                        <td>
                            @if(isset($contact->account))
                                <a href="{{ url('account', $contact->account['id']) }}">{{ $contact->account['name'] }}</a>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $contact->title }}</td>
                        <td>{{ $contact->mobile }}</td>
                        <td>{{ $contact->email_id }}</td>
                        <td>
                        <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Edit" href="{{route('contact.edit', $contact->id )}}" >
                        <i class="ti-pencil"></i></a>
                        <a data-toggle="tooltip" data-placement="top" data-original-title="Delete"
                        href="/contact/delete/{{ $contact->id }}" ><i class="ti-trash"></i></a></td>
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
<script>
</script>
@endsection
