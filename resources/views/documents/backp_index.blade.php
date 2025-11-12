@extends('layouts.master')
@section('title', 'UPS Documentation')
@section('style')
    <style>
        body {
            background-color: #f8f9fa;
            color: #212529;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px;
            border-radius: 10px 10px 0 0 !important;
        }

        .card-header h5 {
            font-weight: 600;
            margin: 0;
            color: #5a8dee;
        }

        .ups-portal-title {
            text-align: center;
            color: #1e3c72;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .ups-description {
            max-width: 800px;
            margin: 0 auto 30px;
            text-align: center;
            color: #753103;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .document-table {
            width: 100%;
            margin-top: 20px;
        }

        .document-table th {
            background-color: #f1f5fd;
            font-weight: 600;
        }

        .file-icon {
            margin-right: 5px;
        }

        .brand-filter {
            margin-bottom: 20px;
        }

        .btn-file {
            margin: 2px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .brand-badge {
            font-size: 0.8rem;
            padding: 0.35em 0.65em;
        }
    </style>
@endsection

@section('content')
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <div class="d-inline">
                        <h4>Documents Management</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="page-header-breadcrumb">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="/home"> <i class="feather icon-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item active">Documents</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>All Documents</h5>
                <a href="{{ route('documents.create') }}" class="btn btn-primary btn-sm">Add Document</a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form action="{{ route('documents.index') }}" method="GET">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search..."
                                    value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form action="{{ route('documents.index') }}" method="GET">
                            <div class="input-group">
                                <select name="brand" class="form-control">
                                    <option value="">All Brands</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand }}"
                                            {{ request('brand') == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="submit">Filter</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover document-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Brand</th>
                                <th>Description</th>
                                {{-- <th>External Link</th> --}}
                                <th>Files</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($documents as $document)
                                <tr>
                                    <td>{{ $document->product_name }}</td>
                                    <td>
                                        <span class="badge brand-badge"
                                            style="background-color: {{ $document->brand == 'Schneider' ? '#28a745' : ($document->brand == 'Vertiv' ? '#ffc107' : '#17a2b8') }}">
                                            {{ $document->brand }}
                                        </span>
                                    </td>
                                    <td>{{ Str::limit($document->product_description, 50) }}</td>
                                    {{-- <td>
                                        @if ($document->external_link)
                                            <a href="{{ $document->external_link }}" target="_blank">Link</a>
                                        @else
                                            N/A
                                        @endif
                                    </td> --}}
                                    <td>
                                        @if ($document->user_guide_path)
                                            <a href="{{ route('documents.view', ['type' => 'user_guide', 'id' => $document->id]) }}"
                                                target="_blank" class="btn btn-sm btn-file btn-outline-primary">
                                                <i class="fa fa-file"></i> Guide
                                            </a>
                                        @endif
                                        @if ($document->datasheet_path)
                                            <a href="{{ route('documents.view', ['type' => 'datasheet', 'id' => $document->id]) }}"
                                                target="_blank" class="btn btn-sm btn-file btn-outline-secondary">
                                                <i class="fa fa-file"></i> Datasheet
                                            </a>
                                        @endif
                                        @if ($document->brochure_path)
                                            <a href="{{ route('documents.view', ['type' => 'brochure', 'id' => $document->id]) }}"
                                                target="_blank" class="btn btn-sm btn-file btn-outline-info">
                                                <i class="fa fa-file"></i> Brochure
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('documents.edit', $document->id) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('documents.destroy', $document->id) }}" method="POST"
                                            style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    {{ $documents->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
    <div class="page-footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p>&copy; {{ date('Y') }} UPS Documentation Portal. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        // Add any necessary JavaScript here
    </script>
@endsection
