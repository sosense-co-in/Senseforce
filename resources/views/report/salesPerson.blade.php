@extends('layouts.master')
@section('title', 'Salse Persons')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Sales Person</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">
                        Sales Person</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body position-relative">
    <div class="container_fluid px-2 ">
        <div class="table-responsive">
            <table class="table table-light table-striped">
                <thead class="thead-light">
                    <tr>
                        <th>Name</th>
                        <th>Total Calls</th>
                        <th>Total Accounts</th>
                        <th>Total Sales</th>
                        <th>Total Opportunity</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($salesPersons as $person)
                    <tr>
                        <td>
                            <a href="/sales-person-report/{{ $person->id }}">
                                <div class="media">
                                    <img class="align-self-left img-50" src="/images/avatar.jpg" alt="">
                                    <div class="media-body ml-2">
                                        <div class=""><strong> {{ $person->first_name }} {{ $person->last_name }}</strong></div>
                                        {{ $person->employee->designation['name']  }}
                                    </div>
                                </div>
                            </a>
                        </td>
                        <td>{{ $person->calls_count }}</td>
                        <td>{{ $person->oppts->sum('amount') }}</td>
                        <td>{{ $person->accounts_count }}</td>
                        <td>{{ $person->oppts_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>

</script>
@endsection
