@extends('layouts.app')

@section('title', 'Upload Dokumen - Admin')

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">Upload Dokumen Baru</h2>
                    <p class="text-muted mb-0">Tambahkan dokumen baru ke perpustakaan BKK</p>
                </div>
                <a href="{{ route('admin.documents.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-upload me-2 text-primary"></i>Form Upload Dokumen
                    </h5>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan:</h6>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label">Judul Dokumen <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" 
                                       placeholder="Masukkan judul dokumen" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode_surat" class="form-label">Kode Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kode_surat') is-invalid @enderror" 
                                       id="kode_surat" name="kode_surat" value="{{ old('kode_surat') }}"
                                       placeholder="Contoh: BKK/001/2025" required>
                                @error('kode_surat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Wajib diisi - Kode surat harus unik</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>


                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Masukkan deskripsi dokumen (opsional)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tags" class="form-label">Tags</label>
                            <input type="text" class="form-control @error('tags') is-invalid @enderror" 
                                   id="tags" name="tags" value="{{ old('tags') }}" 
                                   placeholder="Masukkan tags, pisahkan dengan koma (contoh: regulasi, pemerintah, surat)">
                            <small class="form-text text-muted">Tags membantu pencarian dokumen</small>
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="file" class="form-label">File Dokumen <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                       id="file" name="file" accept=".pdf" required>
                                <label class="input-group-text" for="file">
                                    <i class="fas fa-file-upload"></i>
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Format yang didukung: Hanya PDF (.pdf). 
                                Maksimal 10 MB.
                            </small>
                            @error('file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            
                            <!-- File Info Display -->
                            <div id="fileInfo" class="mt-2" style="display: none;">
                                <div class="alert alert-info d-flex align-items-center">
                                    <div class="me-3">
                                        <i id="fileIcon" class="fas fa-file fa-2x"></i>
                                    </div>
                                    <div>
                                        <strong id="fileName"></strong><br>
                                        <small id="fileSize" class="text-muted"></small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.documents.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-upload me-2"></i>Upload Dokumen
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
$(document).ready(function() {
    // File input change handler
    $('#file').on('change', function() {
        const file = this.files[0];
        if (file) {
            // Show file info
            $('#fileName').text(file.name);
            $('#fileSize').text(formatFileSize(file.size));
            
            // Set appropriate icon
            const extension = file.name.split('.').pop().toLowerCase();
            let iconClass = 'fas fa-file';
            let iconColor = 'text-secondary';
            
            if (extension === 'pdf') {
                iconClass = 'fas fa-file-pdf';
                iconColor = 'text-danger';
            } else if (['doc', 'docx'].includes(extension)) {
                iconClass = 'fas fa-file-word';
                iconColor = 'text-primary';
            } else if (['xls', 'xlsx'].includes(extension)) {
                iconClass = 'fas fa-file-excel';
                iconColor = 'text-success';
            } else if (['ppt', 'pptx'].includes(extension)) {
                iconClass = 'fas fa-file-powerpoint';
                iconColor = 'text-warning';
            }
            
            $('#fileIcon').attr('class', iconClass + ' fa-2x ' + iconColor);
            $('#fileInfo').show();
            
            // Validate file size (10MB = 10 * 1024 * 1024 bytes)
            if (file.size > 10 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 10 MB.');
                $(this).val('');
                $('#fileInfo').hide();
            }
        } else {
            $('#fileInfo').hide();
        }
    });
    
    // Form submission handler
    $('#uploadForm').on('submit', function() {
        $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Uploading...');
    });
    
    // Format file size helper function
    function formatFileSize(bytes) {
        if (bytes < 1024) {
            return bytes + ' B';
        } else if (bytes < 1048576) {
            return Math.round(bytes / 1024) + ' KB';
        } else {
            return Math.round(bytes / 1048576 * 100) / 100 + ' MB';
        }
    }
});
</script>
@endsection