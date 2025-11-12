@extends('layouts.master')
@section('title', 'Edit Document')
@section('style')
<style>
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
    .card-full-height {
        min-height: calc(100vh - 200px);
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
                    <h4>Edit Document</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('documents.index') }}">Documents</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<div class="page-body">
    <div class="container-fluid">
        @if (Session::has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>Success!</strong> {{ Session::get('success') }}
        </div>
        @endif
        @if (Session::has('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>Error!</strong> {{ Session::get('error') }}
        </div>
        @endif
        @if (Session::has('external_link_status'))
        <div class="alert alert-info alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>External Link:</strong> {{ Session::get('external_link_status') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>There were some problems with your input:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="card card-info card-outline card-full-height">
            <div class="card-header">
                <h5 class="m-0">Edit Document</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('documents.update', $document->id) }}" enctype="multipart/form-data" id="documentForm">
                    @csrf
                    @method('PUT')
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="product_name">Product Name <span class="text-danger">*</span></label>
                                <input id="product_name" type="text" class="form-control @error('product_name') is-invalid @enderror"
                                       name="product_name" value="{{ old('product_name', $document->product_name) }}" required>
                                @error('product_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="product_description">Product Description</label>
                                <textarea id="product_description" class="form-control @error('product_description') is-invalid @enderror"
                                          name="product_description" rows="1">{{ old('product_description', $document->product_description) }}</textarea>
                                @error('product_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="brand">Brand <span class="text-danger">*</span></label>
                                <select id="brand" name="brand" class="form-control @error('brand') is-invalid @enderror" required>
                                    <option value="">Select Brand</option>
                                    <option value="Schneider" {{ old('brand', $document->brand) == 'Schneider' ? 'selected' : '' }}>Schneider</option>
                                    <option value="Vertiv" {{ old('brand', $document->brand) == 'Vertiv' ? 'selected' : '' }}>Vertiv</option>
                                    <option value="Delta" {{ old('brand', $document->brand) == 'Delta' ? 'selected' : '' }}>Delta</option>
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
                                <input id="external_link" type="url" class="form-control @error('external_link') is-invalid @enderror"
                                       name="external_link" value="{{ old('external_link', $document->external_link) }}"
                                       placeholder="https://www.example.com/product-info">
                                @error('external_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">This link will be attached to the product name in the documents list</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>User Guide (PDF, DOC, JPEG)</label>
                                @if($document->user_guide_path)
                                <div class="mb-2">
                                    <a href="{{ route('documents.download', ['type' => 'user_guide', 'id' => $document->id]) }}"
                                       target="_blank" class="text-primary">
                                        <i class="feather {{ $document->getFileIcon($document->user_guide_path) }}"></i>
                                        Current: {{ basename($document->user_guide_path) }}
                                    </a>
                                </div>
                                @endif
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
                                @if($document->datasheet_path)
                                <div class="mb-2">
                                    <a href="{{ route('documents.download', ['type' => 'datasheet', 'id' => $document->id]) }}"
                                       target="_blank" class="text-primary">
                                        <i class="feather {{ $document->getFileIcon($document->datasheet_path) }}"></i>
                                        Current: {{ basename($document->datasheet_path) }}
                                    </a>
                                </div>
                                @endif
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Brochure (PDF, DOC, JPEG)</label>
                                @if($document->brochure_path)
                                <div class="mb-2">
                                    <a href="{{ route('documents.download', ['type' => 'brochure', 'id' => $document->id]) }}"
                                       target="_blank" class="text-primary">
                                        <i class="feather {{ $document->getFileIcon($document->brochure_path) }}"></i>
                                        Current: {{ basename($document->brochure_path) }}
                                    </a>
                                </div>
                                @endif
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
                    </div>

                    <div class="upload-progress" id="uploadProgress">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                 role="progressbar" style="width: 0%"></div>
                        </div>
                        <p class="text-center mt-2">Uploading files, please wait...</p>
                    </div>

                    <div class="card-footer text-right">
                        <a href="{{ route('documents.index') }}" class="btn btn-secondary">
                            <i class="feather icon-x"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="feather icon-save"></i> Update Document
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // File upload preview and drag-drop functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Setup for each file input
        setupFileUpload('user_guide', 'userGuideContainer', 'userGuidePreview');
        setupFileUpload('datasheet', 'datasheetContainer', 'datasheetPreview');
        setupFileUpload('brochure', 'brochureContainer', 'brochurePreview');

        // Form submission with progress
        document.getElementById('documentForm').addEventListener('submit', function(e) {
            const form = this;
            const submitBtn = document.getElementById('submitBtn');
            const progressBar = document.querySelector('#uploadProgress .progress-bar');
            const uploadProgress = document.getElementById('uploadProgress');

            // Show progress bar
            uploadProgress.style.display = 'block';
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="feather icon-loader spin"></i> Processing...';

            // Simulate progress (in real app, use XMLHttpRequest with progress event)
            let progress = 0;
            const progressInterval = setInterval(() => {
                progress += 5;
                progressBar.style.width = progress + '%';
                if (progress >= 100) {
                    clearInterval(progressInterval);
                    form.submit();
                }
            }, 100);
        });
    });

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

        // Remove container click handler to avoid double dialog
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
</script>
@endsection
