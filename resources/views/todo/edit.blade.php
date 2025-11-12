@extends('layouts.master')
@section('title', 'todo')
@section('style')
@endsection
@section('content')

    <!-- Content Header (Page header) -->
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <div class="d-inline">
                        <h4 class="test">Update Todo</h4>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('todo.index') }}">Todo</a> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <div class="page-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mx-auto">
                    <form action="{{ route('todo.update', $todo->id) }}" method="post">
                        @method('PUT') @csrf
                        <div class="card mb-2">
                            <div class="card-header">
                                <div class="card-title">
                                    <h5>Todo Information</h5>
                                </div>
                            </div>
                            <div class="card-block text-dark">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="subject">Subject</label>
                                            <input type="text" placeholder="Subject" name="subject" class="form-control"
                                                id="subject" value="{{ $todo->subject }}">
                                            @if ($errors->has('subject'))
                                                <p class="text-danger">{{ $errors->first('subject') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="subject">Due Date</label>
                                            <input type="text" placeholder="Due Date" name="dueDate"
                                                class="form-control datepicker" value="{{ $todo->due_date }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <a href="{{ route('todo.index') }}"
                                            class="btn btn-sm btn-secondary  m-r-3">Back</a>
                                        <button type="submit" class="btn btn-primary  btn-sm">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@section('scripts')


@endsection
@endsection
