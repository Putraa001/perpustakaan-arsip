@extends('layouts.app')

@section('title', $document->title . ' - Perpustakaan BKK')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <!-- Document Details -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h2 class="mb-2">{{ $document->title }}</h2>
                            <div class="text-muted">
                                <i class="fas fa-folder me-2"></i>{{ $document->category->name }}
                                <span class="mx-2">•</span>
                                <i class="fas fa-calendar me-2"></i>{{ $document->upload_date->format('d F Y') }}
                                <span class="mx-2">•</span>
                                <i class="fas fa-user me-2"></i>{{ $document->uploader->name }}
                            </div>
                        </div>
                        <div class="text-center">
                            @if(strtolower($document->file_extension) == 'pdf')
                                <i class="fas fa-file-pdf fa-4x text-danger"></i>
                            @elseif(in_array(strtolower($document->file_extension), ['doc', 'docx']))
                                <i class="fas fa-file-word fa-4x text-primary"></i>
                            @elseif(in_array(strtolower($document->file_extension), ['xls', 'xlsx']))
                                <i class="fas fa-file-excel fa-4x text-success"></i>
                            @elseif(in_array(strtolower($document->file_extension), ['ppt', 'pptx']))
                                <i class="fas fa-file-powerpoint fa-4x text-warning"></i>
                            @else
                                <i class="fas fa-file fa-4x text-secondary"></i>
                            @endif
                        </div>
                    </div>

                    @if($document->description)
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">Deskripsi:</h6>
                            <p class="text-justify">{{ $document->description }}</p>
                        </div>
                    @endif

                    @if($document->tags->count() > 0)
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">Tags:</h6>
                            @foreach($document->tags as $tag)
                                <span class="badge bg-light text-dark me-1">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="row text-center mb-4">
                        <div class="col-3">
                            <div class="border-end">
                                <h4 class="text-primary mb-1">{{ strtoupper($document->file_extension) }}</h4>
                                <small class="text-muted">Format</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="border-end">
                                <h4 class="text-info mb-1">{{ $document->file_size_formatted }}</h4>
                                <small class="text-muted">Ukuran</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="border-end">
                                <h4 class="text-success mb-1">{{ $document->download_count }}</h4>
                                <small class="text-muted">Unduhan</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <h4 class="text-warning mb-1">{{ $document->status == 'active' ? 'Aktif' : ucfirst($document->status) }}</h4>
                            <small class="text-muted">Status</small>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('documents.download', $document) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-download me-2"></i>Unduh Dokumen
                        </a>
                        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.documents.edit', $document) }}" class="btn btn-warning btn-lg">
                                <i class="fas fa-edit me-2"></i>Edit
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Related Documents -->
            @if($relatedDocuments->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-layer-group me-2"></i>Dokumen Terkait
                        </h6>
                    </div>
                    <div class="card-body">
                        @foreach($relatedDocuments as $related)
                            <div class="d-flex align-items-start mb-3">
                                <div class="me-3">
                                    @if(strtolower($related->file_extension) == 'pdf')
                                        <i class="fas fa-file-pdf fa-lg text-danger"></i>
                                    @elseif(in_array(strtolower($related->file_extension), ['doc', 'docx']))
                                        <i class="fas fa-file-word fa-lg text-primary"></i>
                                    @elseif(in_array(strtolower($related->file_extension), ['xls', 'xlsx']))
                                        <i class="fas fa-file-excel fa-lg text-success"></i>
                                    @elseif(in_array(strtolower($related->file_extension), ['ppt', 'pptx']))
                                        <i class="fas fa-file-powerpoint fa-lg text-warning"></i>
                                    @else
                                        <i class="fas fa-file fa-lg text-secondary"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <a href="{{ route('documents.show', $related) }}" class="text-decoration-none">
                                            {{ Str::limit($related->title, 40) }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        {{ $related->upload_date->format('d/m/Y') }} • 
                                        {{ $related->download_count }} unduhan
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Track download when download button is clicked
    $('.btn-primary[href*="download"]').on('click', function() {
        // Optional: Add download tracking or analytics here
        console.log('Document download initiated');
    });
});
</script>
@endsection