{{-- filepath: e:\Devanand Files\sensefox.git\sensefox\resources\views\calls\upload.blade.php --}}
@extends('layouts.master')
@section('title', 'Upload Calls (DCR)')
@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Upload Calls (DCR)</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('calls.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="file">Select Excel/CSV File</label>
                    <input type="file" name="file" class="form-control" required accept=".xlsx,.xls,.csv">
                </div>
                <button type="submit" class="btn btn-success">Upload</button>
                <a href="{{ route('calls.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection