@extends('layouts.master')
@section('title', 'Task')
@section('style')

<style>
    label{
        font-weight:600;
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
                    <h4 class="test">Update Task</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('tasks.index')}}">Task</a> </li>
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
                <form action="{{route('tasks.update',$task->id)}}" method="post">
                    @method('PUT')        @csrf
                <div class="card mb-2">
                    <div class="card-header">
                        <div class="card-title">
                            <h5>Task Information</h5>
                        </div>
                    </div>
                    <div class="card-block text-dark">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="subject">Subject</label><span class="text-danger">*</span>
                                    <input type="text" placeholder="Subject" name="subject" class="form-control" id="subject" value="{{ $task->subject }}">
                                    @if ($errors->has('subject'))
                                        <p class="text-danger">{{ $errors->first('subject') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value=""  >Select status</option>
                                        <option value="Open" {{ "Open" == $task->status ? 'selected' : ''}}>Open</option>
                                        <option value="Completed" {{ "Completed" == $task->status ? 'selected' : ''}}>Completed</option>
                                    </select>
                                    @if ($errors->has('status'))
                                        <p class="text-danger">{{ $errors->first('status') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="contact">Contact</label><span class="text-danger">*</span>
                                <div class="form-group">
                                    <select name="contact" id="" class="form-control">
                                        <option value="">Search contact</option>
                                        @foreach($contacts as $contact)
                                        <option value="{{ $contact->id }}" {{ $contact->id == $task->taskable_id ? 'selected' : ''}} > {{ $contact->first_name}}</option>
                                        @endforeach

                                        @if ($errors->has('contact'))
                                        <p class="text-danger">{{ $errors->first('contact') }}</p>
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="priority">Priority</label><span class="text-danger">*</span>
                                    <select class="form-control" id="priority" name="priority">
                                        <option value=""  >Select priority</option>
                                        <option value="Low" {{ "Low" == $task->priority ? 'selected' : ''}}>Low</option>
                                        <option value="High" {{ "High" == $task->priority ? 'selected' : ''}}>High</option>
                                        <option value="Normal" {{ "Normal" == $task->priority ? 'selected' : ''}}>Normal</option>
                                    </select>
                                    @if ($errors->has('priority'))
                                        <p class="text-danger">{{ $errors->first('priority') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dua_date">Due Date</label><span class="text-danger">*</span>
                                    <input id="dua_date" class="form-control datepicker" type="text" name="dua_date" value="{{$task->due_date}}">

                                    @if ($errors->has('dua_date'))
                                        <p class="text-danger">{{ $errors->first('dua_date') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="description">Call Description</label>
                                <textarea id="description" class="form-control" rows="3" name="description">{{ $task->description }}</textarea>
                                    @if ($errors->has('description'))
                                        <p class="text-danger">{{ $errors->first('description') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <h5>Additional Information</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input id="task_reminder" class="form-check-input" type="checkbox" name="task_reminder" value="true">
                                    <label for="my-input" class="form-check-label">Set Reminder</label>
                                </div>
                                <div class="form-group task_date" style="display:none">
                                    <label for="rem_date " >Date</label>
                                    <input id="rem_date" class="form-control datepicker" type="text" name="rem_date" value="{{$task->date}}">

                                    @if ($errors->has('rem_date'))
                                        <p class="text-danger">{{ $errors->first('rem_date') }}</p>
                                    @endif
                                </div>

                                <div class="form-group task_time" style="display:none">
                                    <label for="rem_time " >Time</label>
                                    <input id="rem_time" class="form-control timepicker" type="text" name="rem_time" value="{{$task->time}}">

                                    @if ($errors->has('rem_time'))
                                        <p class="text-danger">{{ $errors->first('rem_time') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-secondary float-right m-r-5">Back</a>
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
    <script>
$(function(){
        var date=new Date();
    $('#closed_date').datepicker({
            format: 'yyyy-mm-dd',
            language: 'en',
            // startDate : new Date('2015-01-01'),
            endDate :  date,
            autoclose:true,
            todayHighlidht:true,
            clearBtn: true,
            // todayBtn: true

        });
});
    </script>

@endsection
@endsection
