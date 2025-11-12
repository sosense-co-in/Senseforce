@extends('layouts.master')

@section('title', 'Quotation Templates')

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8"> 
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Quotation Templates</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="{{route('quotationtemplate.index')}}">Quotation Templates</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
        <div class="container-fluid px-2">
                <!-- @include('flash::message') -->
                @if(Session::has('flash_message'))
                <div class="alert alert-dismissable alert-success ">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  {{ Session::get('flash_message') }}
                </div>
                @endif
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-info">
                            <div class="card-header  py-2 ">
                                <h5 class="d-inline-block">Quotation Templates : {{ count($temps) }}</h5>
                                <span class="float-right">
                                    @can('add_users')
                                        {{-- <a href="{{ ('') }}"  --}}
                                        <a href="{{route('quotationtemplate.create')}}"class="btn btn-info btn-sm"> <i class="glyphicon glyphicon-plus-sign"></i> Create Template</a>
                                    @endcan
                                </span>
                            </div>

                            <div class="card-body">
                                <div class="result-set">
                                    <table class="table table-bordered table-striped table-hover" id="datatable">
                                        <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Title</th>
                                            <th>Logo</th>
                                            <th>Company Name</th>
                                            <th>Created At</th>
                                            @can('edit_users', 'delete_users')
                                            <th class="text-center">Actions</th>
                                            @endcan
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $x = 1;
                                            @endphp
                                        @foreach($temps as $temp)
                                            <tr>
                                                <td>{{ $x++ }}</td>
                                                <td><a href="{{route('quotationtemplate.show',$temp->id )}}">{{$temp->title}}</a></td>
                                                <td>
                                                    <img src="{{$temp->logo}}" alt="">

                                                </td>
                                                <td>{{ $temp->company_name }}</td>
                                                <td>{{$temp->created_at->toFormattedDateString('Y-M-D')}}</td>
                                                @can(['edit_users','delete_users'])
                                                <td class="text-center">
                                                    @include('shared.action',[
                                                        'entity' => 'quotationtemplate',
                                                        'id'=>$temp->id
                                                    ])
                                                </td>
                                                @endcan
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>

                                    {{-- <div class="text-center">
                                        {{ $result->links() }}
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
</div>
@endsection
