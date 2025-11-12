@extends('layouts.master')
@section('title', 'UPS Documentation')
@section('style')
    <style>
        body {
            background-color: #f8f9fa;
            color: #212529;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('/images/document_b.jpg');
            background-size: cover;
            background-position: center;
            padding: 80px 0;
            margin-bottom: 30px;
            border-radius: 10px;
            margin-top: -20px;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .card-header {
            background-color: #5a8dee;
            color: white;
            border-bottom: none;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0 !important;
        }

        .card-header h5 {
            font-weight: 600;
            margin: 0;
            color: white;
        }

        .document-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .document-table th {
            background-color: #f1f5fd;
            font-weight: 600;
            border: none;
            padding: 12px 15px;
        }

        .document-table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-top: 1px solid #e9ecef;
            border-bottom: 1px solid #e9ecef;
        }

        .document-table tr:first-child td {
            border-top: none;
        }

        .document-table tr:last-child td {
            border-bottom: none;
        }

        .document-table tbody tr {
            transition: all 0.2s ease;
            background-color: white;
            border-radius: 8px;
        }

        .document-table tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        /* Fixed column widths */
        .document-table th:nth-child(1),
        .document-table td:nth-child(1) {
            width: 250px; /* Fixed width for product name */
        }

        .document-table th:nth-child(3),
        .document-table td:nth-child(3) {
            width: 300px; /* Fixed width for description */
        }

        .document-table td:nth-child(1),
        .document-table td:nth-child(3) {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 0;
        }

        /* Tooltip styles */
        .tooltip-inner {
            max-width: 500px;
            white-space: pre-wrap;
            text-align: left;
        }

        .brand-badge {
            font-size: 0.8rem;
            padding: 0.35em 0.65em;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
        }

        .badge img {
            vertical-align: middle;
            margin-right: 5px;
            height: 32px;
        }

        .btn-group .btn {
            padding: 0.25rem 0.5rem;
            border-radius: 4px !important;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .floating-action {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }

        .floating-action .btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .empty-state img {
            width: 150px;
            margin-bottom: 20px;
            opacity: 0.7;
        }

        .pagination .page-item.active .page-link {
            background-color: #5a8dee;
            border-color: #5a8dee;
        }

        .file-btn {
            min-width: 80px;
        }

        /* Modal Styles */
        .modal-xl {
            max-width: 1140px;
        }

        .modal-content {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background-color: #5a8dee;
            color: white;
            border-radius: 10px 10px 0 0;
            padding: 15px 20px;
        }

        .modal-header .close {
            color: white;
            opacity: 0.8;
            text-shadow: none;
        }

        .modal-body {
            padding: 25px;
        }

        /* File Upload Styles */
        .file-upload-container {
            position: relative;
            overflow: hidden;
            border: 2px dashed #ccc;
            border-radius: 5px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .file-upload-container:hover {
            border-color: #5a8dee;
            background-color: #f0f5ff;
        }

        .file-upload-container.active {
            border-color: #5a8dee;
            background-color: #f0f5ff;
        }

        .file-upload-container i {
            font-size: 2rem;
            color: #5a8dee;
            margin-bottom: 10px;
        }

        .file-upload-container .file-info {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .file-upload-container .btn-upload {
            margin-top: 10px;
        }

        .upload-progress {
            display: none;
            margin-top: 15px;
        }

        .file-preview {
            margin-top: 10px;
            font-size: 0.85rem;
        }

        .modal-footer {
            border-top: 1px solid #e9ecef;
            padding: 15px 20px;
        }
    </style>
@endsection

@section('content')
    <div class="hero-section">
        <div class="container text-center text-white">
            <h1 class="display-4"><i class="fas fa-file-alt mr-2"></i> UPS Documentation Portal</h1>
            <p class="lead">Centralized repository for all UPS product documentation</p>
        </div>
    </div>

    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <div class="d-inline">
                        <h4> Documents Management</h4>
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
                <strong><i class="fas fa-check-circle mr-2"></i>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-file-alt mr-2"></i> All Documents</h5>
                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#createDocumentModal">
                    <i class="fas fa-plus mr-1"></i> Add Document
                </button>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form action="{{ route('documents.index') }}" method="GET">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                                <input type="text" name="search" class="form-control" placeholder="Search documents..."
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
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-filter"></i></span>
                                </div>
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

                @if ($documents->isEmpty())
                    <div class="empty-state">
                        <img src="{{ asset('images/empty-state.png') }}" alt="No documents">
                        <h4>No documents found</h4>
                        <p class="text-muted">Start by adding your first document</p>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#createDocumentModal">
                            <i class="fas fa-plus mr-1"></i> Add Document
                        </button>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover document-table">
                            <thead class="thead-light">
                                <tr>
                                    <th><i class="fas fa-cube mr-2"></i>Product Name</th>
                                    <th><i class="fas fa-tag mr-2"></i>Brand</th>
                                    <th><i class="fas fa-align-left mr-2"></i>Description</th>
                                    <th><i class="fas fa-paperclip mr-2"></i>Files</th>
                                    <th><i class="fas fa-cogs mr-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documents as $document)
                                    <tr>
                                        <td data-toggle="tooltip" data-placement="top" title="{{ $document->product_name }}">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('images/ups-icon.png') }}" width="30" class="mr-2">
                                                {{ $document->product_name }}
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge brand-badge inline-flex items-center justify-center text-black font-semibold border rounded px-2"
                                                style="width: 170px; height: 45px;  color:{{ $document->brand == 'Delta' ? '#19bde6' : '#ffffff' }}; background-color:{{ $document->brand == 'Schneider' ? '#28a745' : ($document->brand == 'Vertiv' ? '#ffffff' : '#ffffff') }};">
                                                @if ($document->brand == 'Schneider')
                                                    <img src="{{ asset('images/schneider_logo0.png') }}" alt="Schneider"
                                                        class="h-5 mr-2">
                                                @elseif($document->brand == 'Vertiv')
                                                    <img src="data:image/png;base64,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" alt="Vertiv"
                                                        class="h-5 mr-2">
                                                @else
                                                    <img src="data:image/png;base64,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" alt="Delta"
                                                        class="h-5 mr-2">
                                                @endif
                                            </span>
                                        </td>
                                        <td data-toggle="tooltip" data-placement="top" title="{{ $document->product_description }}">
                                            {{ Str::limit($document->product_description, 50) }}
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if ($document->user_guide_path)
                                                    <a href="{{ route('documents.view', ['type' => 'user_guide', 'id' => $document->id]) }}"
                                                        target="_blank" class="btn btn-sm btn-outline-primary file-btn"
                                                        data-toggle="tooltip" title="User Guide">
                                                        <i class="fas fa-book mr-1"></i> Guide
                                                    </a>
                                                @endif
                                                @if ($document->datasheet_path)
                                                    <a href="{{ route('documents.view', ['type' => 'datasheet', 'id' => $document->id]) }}"
                                                        target="_blank" class="btn btn-sm btn-outline-secondary file-btn"
                                                        data-toggle="tooltip" title="Datasheet">
                                                        <i class="fas fa-file-alt mr-1"></i> Sheet
                                                    </a>
                                                @endif
                                                @if ($document->brochure_path)
                                                    <a href="{{ route('documents.view', ['type' => 'brochure', 'id' => $document->id]) }}"
                                                        target="_blank" class="btn btn-sm btn-outline-info file-btn"
                                                        data-toggle="tooltip" title="Brochure">
                                                        <i class="fas fa-file-pdf mr-1"></i> Brochure
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                                    data-target="#editDocumentModal" data-document="{{ json_encode($document) }}"
                                                    data-edit-url="{{ route('documents.update', $document->id) }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('documents.destroy', $document->id) }}"
                                                    method="POST" style="display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure?')" data-toggle="tooltip"
                                                        title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $documents->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="floating-action">
        <button type="button" class="btn btn-primary btn-lg rounded-circle shadow-lg" data-toggle="modal" data-target="#createDocumentModal">
            <i class="fas fa-plus"></i>
        </button>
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

    <!-- Create Document Modal -->
    <div class="modal fade" id="createDocumentModal" tabindex="-1" role="dialog" aria-labelledby="createDocumentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createDocumentModalLabel"><i class="fas fa-plus-circle mr-2"></i> Add New Document</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" id="createDocumentForm">
                        @csrf
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product_name">Product Name <span class="text-danger">*</span></label>
                                    <input id="product_name" type="text"
                                        class="form-control @error('product_name') is-invalid @enderror" name="product_name"
                                        value="{{ old('product_name') }}" required>
                                    @error('product_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product_description">Product Description</label>
                                    <textarea id="product_description" class="form-control @error('product_description') is-invalid @enderror"
                                        name="product_description" rows="1">{{ old('product_description') }}</textarea>
                                    @error('product_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="brand">Brand <span class="text-danger">*</span></label>
                                    <select id="brand" name="brand" class="form-control @error('brand') is-invalid @enderror"
                                        required>
                                        <option value="">Select Brand</option>
                                        <option value="Schneider" {{ old('brand') == 'Schneider' ? 'selected' : '' }}>
                                            Schneider
                                        </option>
                                        <option value="Vertiv" {{ old('brand') == 'Vertiv' ? 'selected' : '' }}>Vertiv
                                        </option>
                                        <option value="Delta" {{ old('brand') == 'Delta' ? 'selected' : '' }}>Delta
                                        </option>
                                    </select>
                                    @error('brand')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="external_link">Product External Link</label>
                                    <input id="external_link" type="url"
                                        class="form-control @error('external_link') is-invalid @enderror"
                                        name="external_link" value="{{ old('external_link') }}"
                                        placeholder="https://www.example.com/product-info">
                                    @error('external_link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">This link will be attached to the product name in the
                                        documents list</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Brochure (PDF, DOC, JPEG)</label>
                                    <div class="file-upload-container" id="brochureContainer">
                                        <i class="feather icon-upload"></i>
                                        <div class="file-info">Click to upload or drag & drop</div>
                                        <input type="file" id="brochure" name="brochure" class="d-none"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg">
                                        <button type="button" class="btn btn-sm btn-primary btn-upload"
                                            onclick="document.getElementById('brochure').click()">
                                            Browse Files
                                        </button>
                                        <div class="file-preview" id="brochurePreview"></div>
                                    </div>
                                    @error('brochure')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>User Guide (PDF, DOC, JPEG)</label>
                                    <div class="file-upload-container" id="userGuideContainer">
                                        <i class="feather icon-upload"></i>
                                        <div class="file-info">Click to upload or drag & drop</div>
                                        <input type="file" id="user_guide" name="user_guide" class="d-none"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg">
                                        <button type="button" class="btn btn-sm btn-primary btn-upload"
                                            onclick="document.getElementById('user_guide').click()">
                                            Browse Files
                                        </button>
                                        <div class="file-preview" id="userGuidePreview"></div>
                                    </div>
                                    @error('user_guide')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Datasheet (PDF, DOC, JPEG)</label>
                                    <div class="file-upload-container" id="datasheetContainer">
                                        <i class="feather icon-upload"></i>
                                        <div class="file-info">Click to upload or drag & drop</div>
                                        <input type="file" id="datasheet" name="datasheet" class="d-none"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg">
                                        <button type="button" class="btn btn-sm btn-primary btn-upload"
                                            onclick="document.getElementById('datasheet').click()">
                                            Browse Files
                                        </button>
                                        <div class="file-preview" id="datasheetPreview"></div>
                                    </div>
                                    @error('datasheet')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            
                        </div>

                        <div class="upload-progress" id="uploadProgress">
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                    style="width: 0%"></div>
                            </div>
                            <p class="text-center mt-2">Uploading files, please wait...</p>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Close
                    </button>
                    <button type="submit" form="createDocumentForm" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Save Document
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Document Modal -->
    <div class="modal fade" id="editDocumentModal" tabindex="-1" role="dialog" aria-labelledby="editDocumentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editDocumentModalLabel"><i class="fas fa-edit mr-2"></i> Edit Document</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="" enctype="multipart/form-data" id="editDocumentForm">
                        @csrf
                        @method('PUT')
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_product_name">Product Name <span class="text-danger">*</span></label>
                                    <input id="edit_product_name" type="text"
                                        class="form-control @error('product_name') is-invalid @enderror" name="product_name"
                                        value="{{ old('product_name') }}" required>
                                    @error('product_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_product_description">Product Description</label>
                                    <textarea id="edit_product_description" class="form-control @error('product_description') is-invalid @enderror"
                                        name="product_description" rows="1">{{ old('product_description') }}</textarea>
                                    @error('product_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_brand">Brand <span class="text-danger">*</span></label>
                                    <select id="edit_brand" name="brand" class="form-control @error('brand') is-invalid @enderror"
                                        required>
                                        <option value="">Select Brand</option>
                                        <option value="Schneider">Schneider</option>
                                        <option value="Vertiv">Vertiv</option>
                                        <option value="Delta">Delta</option>
                                    </select>
                                    @error('brand')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="edit_external_link">Product External Link</label>
                                    <input id="edit_external_link" type="url"
                                        class="form-control @error('external_link') is-invalid @enderror"
                                        name="external_link" value="{{ old('external_link') }}"
                                        placeholder="https://www.example.com/product-info">
                                    @error('external_link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Brochure (PDF, DOC, JPEG)</label>
                                    <div class="file-upload-container" id="editBrochureContainer">
                                        <i class="feather icon-upload"></i>
                                        <div class="file-info">Click to upload or drag & drop</div>
                                        <input type="file" id="edit_brochure" name="brochure" class="d-none"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg">
                                        <button type="button" class="btn btn-sm btn-primary btn-upload"
                                            onclick="document.getElementById('edit_brochure').click()">
                                            Browse Files
                                        </button>
                                        <div class="file-preview" id="editBrochurePreview"></div>
                                        <div class="mt-2" id="currentBrochure"></div>
                                    </div>
                                    @error('brochure')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>User Guide (PDF, DOC, JPEG)</label>
                                    <div class="file-upload-container" id="editUserGuideContainer">
                                        <i class="feather icon-upload"></i>
                                        <div class="file-info">Click to upload or drag & drop</div>
                                        <input type="file" id="edit_user_guide" name="user_guide" class="d-none"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg">
                                        <button type="button" class="btn btn-sm btn-primary btn-upload"
                                            onclick="document.getElementById('edit_user_guide').click()">
                                            Browse Files
                                        </button>
                                        <div class="file-preview" id="editUserGuidePreview"></div>
                                        <div class="mt-2" id="currentUserGuide"></div>
                                    </div>
                                    @error('user_guide')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Datasheet (PDF, DOC, JPEG)</label>
                                    <div class="file-upload-container" id="editDatasheetContainer">
                                        <i class="feather icon-upload"></i>
                                        <div class="file-info">Click to upload or drag & drop</div>
                                        <input type="file" id="edit_datasheet" name="datasheet" class="d-none"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg">
                                        <button type="button" class="btn btn-sm btn-primary btn-upload"
                                            onclick="document.getElementById('edit_datasheet').click()">
                                            Browse Files
                                        </button>
                                        <div class="file-preview" id="editDatasheetPreview"></div>
                                        <div class="mt-2" id="currentDatasheet"></div>
                                    </div>
                                    @error('datasheet')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            
                        </div>

                        <div class="upload-progress" id="editUploadProgress">
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                    style="width: 0%"></div>
                            </div>
                            <p class="text-center mt-2">Uploading files, please wait...</p>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Close
                    </button>
                    <button type="submit" form="editDocumentForm" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Update Document
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            // Initialize tooltips with custom options
            $('[data-toggle="tooltip"]').tooltip({
                trigger: 'hover',
                delay: { "show": 300, "hide": 100 }
            });

            // Add animation to table rows
            $('tbody tr').hover(
                function() {
                    $(this).addClass('shadow-sm');
                },
                function() {
                    $(this).removeClass('shadow-sm');
                }
            );

            // File upload handling for create modal
            function setupFileUpload(inputId, containerId, previewId) {
                const input = document.getElementById(inputId);
                const container = document.getElementById(containerId);
                const preview = document.getElementById(previewId);
                const icon = container.querySelector('i.feather.icon-upload');
                const info = container.querySelector('.file-info');
                const btn = container.querySelector('.btn-upload');

                // Only clicking icon or info triggers file input
                [icon, info].forEach(el => {
                    el.addEventListener('click', function(e) {
                        e.stopPropagation();
                        input.click();
                    });
                });

                // Prevent click on button from bubbling to container
                if (btn) {
                    btn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        input.click();
                    });
                }

                // Change handler
                input.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        container.classList.add('active');
                        preview.innerHTML = `
                            <strong>${file.name}</strong>
                            <br>${(file.size / 1024).toFixed(2)} KB
                            <br>${file.type}
                        `;
                    }
                });

                // Drag and drop handlers
                container.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    container.classList.add('active');
                });

                container.addEventListener('dragleave', function() {
                    container.classList.remove('active');
                });

                container.addEventListener('drop', function(e) {
                    e.preventDefault();
                    container.classList.remove('active');

                    if (e.dataTransfer.files.length) {
                        input.files = e.dataTransfer.files;
                        const file = e.dataTransfer.files[0];
                        preview.innerHTML = `
                            <strong>${file.name}</strong>
                            <br>${(file.size / 1024).toFixed(2)} KB
                            <br>${file.type}
                        `;
                    }
                });
            }

            // Initialize file uploads when create modal is shown
            $('#createDocumentModal').on('shown.bs.modal', function() {
                setupFileUpload('user_guide', 'userGuideContainer', 'userGuidePreview');
                setupFileUpload('datasheet', 'datasheetContainer', 'datasheetPreview');
                setupFileUpload('brochure', 'brochureContainer', 'brochurePreview');
            });

            // Form submission with real progress for create form
            $('#createDocumentForm').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                const submitBtn = $('button[form="createDocumentForm"]');
                const progressBar = $('#uploadProgress .progress-bar');
                const uploadProgress = $('#uploadProgress');
                const formData = new FormData(form);

                // Show progress bar
                uploadProgress.show();
                submitBtn.prop('disabled', true);
                submitBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Uploading...');

                // Create XMLHttpRequest for upload with progress
                const xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);

                // Progress event
                xhr.upload.addEventListener('progress', function(e) {
                    if (e.lengthComputable) {
                        const percentComplete = Math.round((e.loaded / e.total) * 100);
                        progressBar.css('width', percentComplete + '%');
                        progressBar.attr('aria-valuenow', percentComplete);
                    }
                });

                // Completion handler
                xhr.onload = function() {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        // Success - reload the page
                        window.location.reload();
                    } else {
                        // Error handling
                        uploadProgress.hide();
                        submitBtn.prop('disabled', false);
                        submitBtn.html('<i class="fas fa-save mr-1"></i> Save Document');
                        alert('Upload failed. Please try again.');
                    }
                };

                // Error handler
                xhr.onerror = function() {
                    uploadProgress.hide();
                    submitBtn.prop('disabled', false);
                    submitBtn.html('<i class="fas fa-save mr-1"></i> Save Document');
                    alert('Upload failed. Please check your connection and try again.');
                };

                xhr.send(formData);
            });

            // Reset form when create modal is hidden
            $('#createDocumentModal').on('hidden.bs.modal', function() {
                $('#createDocumentForm')[0].reset();
                $('.file-preview').empty();
                $('.file-upload-container').removeClass('active');
                $('#uploadProgress').hide();
                $('button[form="createDocumentForm"]').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Document');
            });

            // EDIT MODAL FUNCTIONALITY
            // Handle edit modal show event
            $('#editDocumentModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const documentData = button.data('document');
                const editUrl = button.data('edit-url');

                const modal = $(this);
                modal.find('#editDocumentForm').attr('action', editUrl);

                // Populate form fields
                modal.find('#edit_product_name').val(documentData.product_name);
                modal.find('#edit_product_description').val(documentData.product_description);
                modal.find('#edit_brand').val(documentData.brand);
                modal.find('#edit_external_link').val(documentData.external_link);

                // Clear file previews
                modal.find('.file-preview').empty();
                modal.find('.file-upload-container').removeClass('active');

                // Display current files
                if (documentData.user_guide_path) {
                    $('#currentUserGuide').html(`<div class="mt-2"><strong>Current file:</strong> ${documentData.user_guide_path.split('/').pop()}</div>`);
                }
                if (documentData.datasheet_path) {
                    $('#currentDatasheet').html(`<div class="mt-2"><strong>Current file:</strong> ${documentData.datasheet_path.split('/').pop()}</div>`);
                }
                if (documentData.brochure_path) {
                    $('#currentBrochure').html(`<div class="mt-2"><strong>Current file:</strong> ${documentData.brochure_path.split('/').pop()}</div>`);
                }
            });

            // Initialize file uploads when edit modal is shown
            $('#editDocumentModal').on('shown.bs.modal', function() {
                setupFileUpload('edit_user_guide', 'editUserGuideContainer', 'editUserGuidePreview');
                setupFileUpload('edit_datasheet', 'editDatasheetContainer', 'editDatasheetPreview');
                setupFileUpload('edit_brochure', 'editBrochureContainer', 'editBrochurePreview');
            });

            // Form submission for edit form with progress
            $('#editDocumentForm').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                const submitBtn = $('button[form="editDocumentForm"]');
                const progressBar = $('#editUploadProgress .progress-bar');
                const uploadProgress = $('#editUploadProgress');
                const formData = new FormData(form);

                // Show progress bar
                uploadProgress.show();
                submitBtn.prop('disabled', true);
                submitBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');

                // Create XMLHttpRequest for upload with progress
                const xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-HTTP-Method-Override', 'PUT');

                // Progress event
                xhr.upload.addEventListener('progress', function(e) {
                    if (e.lengthComputable) {
                        const percentComplete = Math.round((e.loaded / e.total) * 100);
                        progressBar.css('width', percentComplete + '%');
                        progressBar.attr('aria-valuenow', percentComplete);
                    }
                });

                // Completion handler
                xhr.onload = function() {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        // Success - reload the page
                        window.location.reload();
                    } else {
                        // Error handling
                        uploadProgress.hide();
                        submitBtn.prop('disabled', false);
                        submitBtn.html('<i class="fas fa-save mr-1"></i> Update Document');
                        alert('Update failed. Please try again.');
                    }
                };

                // Error handler
                xhr.onerror = function() {
                    uploadProgress.hide();
                    submitBtn.prop('disabled', false);
                    submitBtn.html('<i class="fas fa-save mr-1"></i> Update Document');
                    alert('Update failed. Please check your connection and try again.');
                };

                xhr.send(formData);
            });

            // Reset edit modal when hidden
            $('#editDocumentModal').on('hidden.bs.modal', function() {
                $('#editDocumentForm')[0].reset();
                $('.file-preview').empty();
                $('.file-upload-container').removeClass('active');
                $('#editUploadProgress').hide();
                $('button[form="editDocumentForm"]').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Document');

                // Clear current file indicators
                $('#currentUserGuide').empty();
                $('#currentDatasheet').empty();
                $('#currentBrochure').empty();
            });
        });
    </script>
@endsection
