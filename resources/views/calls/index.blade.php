@extends('layouts.master')
@section('title', 'Calls')
@section('style')
<!-- Add custom styles for export button and modal -->
<style>
    .btn-export {
        background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
        color: #fff;
        border: none;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        margin-right: 10px;
    }
    .btn-export:hover {
        background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
        color: #fff;
    }
    .btn-import {
        background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
        color: #fff;
        border: none;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        margin-right: 10px;
    }
    .btn-import:hover {
        background: linear-gradient(90deg, #38f9d7 0%, #43e97b 100%);
        color: #fff;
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
                    <h4 class="test text-dark">Calls</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('calls.index')}}">Calls</a> </li>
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
            <h5 class="d-inline-block">All Calls : {{ count($calls) }}</h5>

                <!-- Import Calls Button -->
                <button type="button" class="btn btn-import btn-sm float-right" data-toggle="modal" data-target="#importModal">
                    <i class="fa fa-upload"></i> Import Calls (Upload DCR)
                </button>
                <!-- Export by Date Button -->
                <button type="button" class="btn btn-export btn-sm float-right" data-toggle="modal" data-target="#exportModal">
                    <i class="fa fa-file-excel-o"></i> Export by Date
                </button>
                <a href="{{route('calls.create')}}" class="btn float-right btn-info btn-sm" style="margin-right:10px;">Add New</a>
            </div>

            <!-- Import Modal -->
            <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <form method="POST" action="{{ route('calls.importDcr') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="importModalLabel">Import Calls (Upload DCR Excel)</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <div class="form-group">
                            <label for="dcr_file">Select Excel File</label>
                            <input type="file" class="form-control" name="dcr_file" accept=".xlsx,.xls" required>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-import">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                      </div>
                    </div>
                </form>
              </div>
            </div>

            <!-- Export Modal -->
            <div class="modal fade" id="exportModal" tabindex="-1" role="dialog" aria-labelledby="exportModalLabel" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <form method="POST" action="{{ route('calls.exportByDate') }}">
                    @csrf
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exportModalLabel">Export Calls by Date</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" class="form-control" name="start_date" required>
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" class="form-control" name="end_date" required>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-export">Export</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                      </div>
                    </div>
                </form>
              </div>
            </div>

                <div class="card-body">
                	<div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                        <tr >
                            <th>Sr. No.</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Call Date</th>
                            <th>Company</th>
                            <th>Contact Person</th>
                            <th>Call Type</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $x = 1;
                        @endphp
                        @foreach($calls as $call)
                            <tr >
                            <td>{{$x++}}</td>
                            <td>
                                <a href="{{route('calls.show',$call->id )}}">{{$call->subject}} </a>
                            </td>
                            <td>{{$call->status}}</td>
                            <td>
                                {{ $call->call_date ? \Carbon\Carbon::parse($call->call_date)->format('Y-m-d') : '-' }}
                            </td>
                           <td>
                               @if ($call->new_callable)
                                   @if ($call->new_callable_type == 'App\Lead')
                                       {{ $call->new_callable['company_name'] ?? '-' }}
                                   @else
                                       {{ $call->new_callable->account['name'] ?? '-' }}
                                   @endif
                               @else
                                   <span class="text-muted">-</span>
                               @endif
                           </td>
                            <td>
                                @if ($call->new_callable)
                                    @if ($call->new_callable_type == 'App\Contact')
                                        <a href="{{ url('/contact', $call->new_callable['id']) }}">
                                            {{$call->new_callable['salutation']}} {{$call->new_callable['first_name']}}  {{$call->new_callable['last_name']}}
                                        </a>
                                    @else
                                        <a href="{{ url('/lead', $call->new_callable['id']) }}">
                                            {{$call->new_callable['salutation']}} {{$call->new_callable['first_name']}}  {{$call->new_callable['last_name']}}
                                        </a>
                                    @endif
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>{{$call->type}}</td>
                            <td><a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Edit" href="{{route('calls.edit',$call->id)}}" >
                            <i class="ti-pencil"></i></a>
                            <a data-toggle="tooltip" data-placement="top" data-original-title="Delete"
                            href="/call/delete/{{ $call->id }}" ><i class="ti-trash"></i></a>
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
<script>
    // Optionally, add JS for modal or validation if needed
</script>
@endsection
