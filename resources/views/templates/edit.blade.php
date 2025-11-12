@extends('layouts.master')

@section('title', 'update')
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
                    <h4>Update Template</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('quotationtemplate.index')}}">Update Template</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
 <!-- /.content-header -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mx-auto">
                <div class="card">
                    <div class="card-header card-info card-outline border-bottom">
                        <h5>Update Template</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('quotationtemplate.update',$temp->id) }}" method="post" enctype="multipart/form-data">
                            @method('PUT') @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="role">Title</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="Template Name" name="title" class="form-control" value="{{ $temp->title }}">
                                                @if ($errors->has('title')) <p class="text-danger">{{ $errors->first('title') }}</p> @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="role">Logo</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="file" placeholder="Template Title" name="logo" class="form-control" value="{{ old('logo') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="role">Company Name</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="Company Name" name="company_name" class="form-control" value="{{ $temp->company_name }}">
                                                @if ($errors->has('company_name')) <p class="text-danger">{{ $errors->first('company_name') }}</p> @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="role">Subtitle</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <input type="text" placeholder="Company Subtitle" name="subtitle" class="form-control" value="{{ $temp->subtitle }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="role">Full Address</label><span class="text-danger">*</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">

                                                <textarea id="my-input" class="form-control" rows="3" name="full_address">{{ $temp->full_address }}</textarea>

                                                @if ($errors->has('full_address')) <p class="text-danger">{{ $errors->first('full_address') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Assign Users</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <select name="emp_id[]" class="form-control " multiple id="emps">
                                                @foreach ($emps as $emp)
                                                    <option value="{{ $emp->id }}"
                                                        @foreach ($temp->employees as $item)
                                                            {{ ($emp->id == $item->id) ? 'selected':'' }}
                                                        @endforeach >
                                                            {{ $emp->first_name." ".$emp->last_name }}</option>


                                                @endforeach
                                                </select>
                                                @if ($errors->has('emp_id'))
                                                        <p class="text-danger">{{ $errors->first('emp_id') }}</p> @endif
                                                </div>
                                            @if ($errors->has('subtitle')) <p class="text-danger">{{ $errors->first('subtitle') }}</p> @endif
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary float-right btn-sm">Update</button>
                                    <a href="{{ url('/quotationtemplate') }}" class="btn btn-sm btn-secondary m-r-5 float-right">Back</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('scripts')
    <script>
        $(function(){
            $('#emps').select2({
                multiple: true,
                placeholder:"Select Employee"
            });
        });
    </script>
@endsection

