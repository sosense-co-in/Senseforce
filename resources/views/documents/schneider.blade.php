@extends('layouts.master')
@section('title', 'Documents Management')
@section('style')
    <style>
        .file-icon {
            font-size: 1.5rem;
            margin-right: 5px;
        }

        .pdf-icon {
            color: #e74c3c;
        }

        .word-icon {
            color: #2b579a;
        }

        .excel-icon {
            color: #1d6f42;
        }

        .powerpoint-icon {
            color: #d04424;
        }

        .image-icon {
            color: #e67e22;
        }

        .description-cell {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: middle;
        }

        .product-name-cell {
            font-weight: bold;
            vertical-align: middle;
        }

        .resource-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.125);
            border-radius: 10px;
        }

        .resource-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(90, 141, 238, 0.08);
            border-color: #5a8dee;
        }

        /* Modern table styles */
        .table-modern {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .table-modern thead th {
            background-color: #5a8dee;
            color: white;
            font-weight: 500;
            padding: 12px 15px;
            border: none;
            text-align: left;
        }

        .table-modern tbody tr {
            transition: all 0.2s ease;
        }

        .table-modern tbody tr:hover {
            background-color: rgba(90, 141, 238, 0.05);
        }

        .table-modern tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        .table-responsive {
            border-radius: 8px;
        }

        .badge-not-uploaded {
            background-color: #f8f9fa;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }
    </style>
@endsection

@php use Illuminate\Support\Str; @endphp

@section('content')
    <!-- Content Header (Page header) -->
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
    <!-- /.content-header -->

    <div class="page-body">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong>Success!</strong> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong>Error!</strong> {{ session('error') }}
                </div>
            @endif

            <div class="card card-info card-outline">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="d-inline">Documents List</h5>
                    <a href="{{ route('documents.create') }}" class="btn btn-primary btn-sm">Add Document</a>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('documents.bulk-action') }}" id="bulk-action-form">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-modern table-hover">
                                <thead>
                                    <tr>
                                        <th width="5%">Sr No</th>
                                        <th width="20%">
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'product_name', 'direction' => request('sort') === 'product_name' && request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                                                style="color: white;">
                                                Product Name
                                                @if (request('sort') === 'product_name')
                                                    <i
                                                        class="feather {{ request('direction') === 'asc' ? 'icon-chevron-up' : 'icon-chevron-down' }}"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th width="25%">Description</th>
                                        <th width="15%">User Guide</th>
                                        <th width="15%">Datasheet</th>
                                        <th width="15%">Brochure</th>
                                        <th width="5%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($documents as $index => $document)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td class="product-name-cell">
                                                @if ($document->external_link)
                                                    <a href="{{ $document->external_link }}" target="_blank"
                                                        rel="noopener noreferrer" title="View product info">
                                                        {{ $document->product_name }}
                                                        <i class="feather icon-external-link"
                                                            style="font-size: 12px; margin-left: 3px;"></i>
                                                    </a>
                                                @else
                                                    {{ $document->product_name }}
                                                @endif
                                            </td>
                                            <td class="description-cell" data-toggle="tooltip"
                                                title="{{ $document->product_description }}">
                                                {{ $document->product_description ? Str::limit($document->product_description, 5000) : 'N/A' }}
                                            </td>
                                            <td>
                                                @if ($document->user_guide_path && \Illuminate\Support\Facades\Storage::exists($document->user_guide_path))
                                                    <a href="{{ route('documents.download', ['type' => 'user_guide', 'id' => $document->id]) }}"
                                                        class="btn btn-sm btn-outline-primary" title="User Guide">
                                                        <i class="feather {{ $document->getFileIcon($document->user_guide_path) }} file-icon"></i>
                                                        User Guide
                                                    </a>
                                                @else
                                                    <span class="badge badge-not-uploaded">Not Uploaded</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($document->datasheet_path && \Illuminate\Support\Facades\Storage::exists($document->datasheet_path))
                                                    <a href="{{ route('documents.download', ['type' => 'datasheet', 'id' => $document->id]) }}"
                                                        class="btn btn-sm btn-outline-primary" title="Datasheet">
                                                        <i class="feather {{ $document->getFileIcon($document->datasheet_path) }} file-icon"></i>
                                                        Datasheet
                                                    </a>
                                                @else
                                                    <span class="badge badge-not-uploaded">Not Uploaded</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($document->brochure_path && \Illuminate\Support\Facades\Storage::exists($document->brochure_path))
                                                    <a href="{{ route('documents.download', ['type' => 'brochure', 'id' => $document->id]) }}"
                                                        class="btn btn-sm btn-outline-primary" title="Brochure">
                                                        <i class="feather {{ $document->getFileIcon($document->brochure_path) }} file-icon"></i>
                                                        Brochure
                                                    </a>
                                                @else
                                                    <span class="badge badge-not-uploaded">Not Uploaded</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('documents.edit', $document->id) }}"
                                                        class="btn btn-sm btn-warning" title="Replace Files">
                                                        <i class="feather icon-edit"></i>
                                                    </a>
                                                    <form action="{{ route('documents.destroy', $document->id) }}"
                                                        method="POST" style="display:inline-block;"
                                                        onsubmit="return confirm('Are you sure you want to delete this document?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                            <i class="feather icon-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">No documents found. <a
                                                    href="{{ route('documents.create') }}">Create one now</a>.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($documents->hasPages())
                            <div class="d-flex justify-content-center">
                                {{ $documents->links() }}
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-info card-outline" style="background: rgba(255,255,255,0.92);">
        <div class="card-header">
            <h5 class="mb-0">All Documents by Brand</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <a href="{{ route('documents.schneider') }}" class="btn btn-block btn-outline-success mb-2">Schneider
                        Documents</a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('documents.vertiv') }}" class="btn btn-block btn-outline-warning mb-2">Vertiv
                        Documents</a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('documents.delta') }}" class="btn btn-block btn-outline-info mb-2">Delta
                        Documents</a>
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
            $(document).ready(function() {
                // Initialize tooltips
                $('[data-toggle="tooltip"]').tooltip();

                // Resource card hover effects
                $('.resource-card').hover(
                    function() {
                        $(this).addClass('shadow-sm').css('border-color', '#5a8dee');
                    },
                    function() {
                        $(this).removeClass('shadow-sm').css('border-color', '');
                    }
                );
            });
        </script>
    @endpush

@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();

            $('#select-all').on('change', function(e) {
                let checkboxes = document.querySelectorAll('input[name="selected_docs[]"]');
                checkboxes.forEach(checkbox => checkbox.checked = e.target.checked);
            });
        });
    </script>
@endsection
