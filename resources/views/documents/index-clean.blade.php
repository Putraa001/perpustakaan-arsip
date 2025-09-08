@extends('layouts.app')

@section('title', 'Perpustakaan Dokumen - BKK')

@section('content')
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1 fw-bold">Perpustakaan Dokumen</h2>
            <p class="text-muted mb-0">Temukan dan unduh dokumen yang Anda butuhkan</p>
        </div>
        
        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.documents.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus me-2"></i> Upload Dokumen
        </a>
        @endif
    </div>

    <!-- Search and Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <form action="{{ route('documents.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <!-- Search Box -->
                    <div class="col-lg-8">
                        <div class="position-relative">
                            <input type="text" class="form-control form-control-lg ps-5" 
                                   placeholder="SEARCH" name="search" 
                                   value="{{ request('search') }}" 
                                   style="height: 60px; border-radius: 10px; border: 2px solid #e9ecef; font-weight: 500;">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted fs-5"></i>
                        </div>
                    </div>
                    
                    <!-- Filter and Search Button -->
                    <div class="col-lg-4">
                        <div class="d-flex gap-2">
                            <!-- Filter Dropdown -->
                            <div class="dropdown flex-grow-1">
                                <button class="btn btn-outline-secondary btn-lg w-100 d-flex justify-content-between align-items-center" 
                                        type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                        style="height: 60px; border-radius: 10px; border: 2px solid #6c757d;">
                                    <span>
                                        <i class="fas fa-filter me-2"></i>FILTER SURAT
                                    </span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end shadow-lg" style="width: 300px;">
                                    <div class="p-3">
                                        <h6 class="dropdown-header px-0 fw-bold">Kategori</h6>
                                        <div class="list-group list-group-flush mb-3">
                                            <a class="list-group-item list-group-item-action border-0 {{ !request('category') ? 'active' : '' }}" 
                                               href="{{ route('documents.index') }}">
                                                <i class="fas fa-th-large me-2"></i>Semua Kategori
                                            </a>
                                            @foreach($categories as $category)
                                            <a class="list-group-item list-group-item-action border-0 {{ request('category') == $category->id ? 'active' : '' }}" 
                                               href="{{ route('documents.index', ['category' => $category->id]) }}">
                                                <i class="fas fa-folder me-2"></i>{{ $category->name }}
                                                <span class="badge bg-secondary float-end">{{ $category->documents_count }}</span>
                                            </a>
                                            @endforeach
                                        </div>
                                        
                                        @if(request()->hasAny(['search', 'category']))
                                        <hr>
                                        <a class="btn btn-outline-danger btn-sm w-100" href="{{ route('documents.index') }}">
                                            <i class="fas fa-times me-2"></i>Reset Filter
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Search Button -->
                            <button type="submit" class="btn btn-primary btn-lg px-4"
                                    style="height: 60px; border-radius: 10px;">
                                <i class="fas fa-search fs-5"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Active Filters Display -->
                @if(request()->hasAny(['search', 'category']))
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <small class="text-muted fw-medium">Filter aktif:</small>
                        @if(request('search'))
                            <span class="badge bg-primary fs-6 px-3 py-2">
                                <i class="fas fa-search me-1"></i>Search: "{{ request('search') }}"
                                <a href="{{ route('documents.index', request()->except('search')) }}" class="text-white ms-2">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        @if(request('category'))
                            @php $selectedCategory = $categories->firstWhere('id', request('category')) @endphp
                            <span class="badge bg-info fs-6 px-3 py-2">
                                <i class="fas fa-folder me-1"></i>{{ $selectedCategory->name ?? 'Unknown' }}
                                <a href="{{ route('documents.index', request()->except('category')) }}" class="text-white ms-2">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        <a href="{{ route('documents.index') }}" class="badge bg-danger text-decoration-none fs-6 px-3 py-2">
                            <i class="fas fa-trash me-1"></i>Hapus Semua
                        </a>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="text-primary mb-3">
                        <i class="fas fa-file-alt" style="font-size: 2.5rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $stats['total_documents'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Dokumen</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="text-warning mb-3">
                        <i class="fas fa-download" style="font-size: 2.5rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $stats['total_downloads'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Unduhan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- KONTEN Area -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-4">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-folder-open me-3 text-primary"></i>KONTEN
                </h4>
                <div class="d-flex align-items-center gap-3">
                    @if(request()->hasAny(['search', 'category', 'level']) && $documents->count() > 0)
                        <span class="badge bg-primary fs-6 px-3 py-2">
                            {{ $documents->total() }} dokumen ditemukan
                        </span>
                    @endif
                    <!-- View Toggle -->
                    <div class="btn-group" role="group">
                        <input type="radio" class="btn-check" name="viewType" id="gridView" checked>
                        <label class="btn btn-outline-secondary" for="gridView">
                            <i class="fas fa-th"></i> Grid
                        </label>
                        <input type="radio" class="btn-check" name="viewType" id="listView">
                        <label class="btn btn-outline-secondary" for="listView">
                            <i class="fas fa-list"></i> List
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <!-- Document Sections - Only show when no filters applied -->
            @if(!request()->hasAny(['search', 'category', 'level']))
                @if($documentsPusat->count() > 0)
                <div class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="text-primary mb-0 fw-bold">
                            <i class="fas fa-building me-2"></i> Dokumen Tingkat Pusat
                        </h5>
                        <a href="{{ route('documents.index', ['level' => 'pusat']) }}" class="btn btn-outline-primary">
                            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    
                    <div class="row g-4" id="documentsGrid">
                        @foreach($documentsPusat as $document)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="card document-card border-0 shadow-sm h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <span class="badge bg-primary px-3 py-2">Pusat</span>
                                        <small class="text-muted">{{ $document->upload_date->format('d/m/Y') }}</small>
                                    </div>
                                    
                                    <div class="text-center mb-3">
                                        @if(strtolower($document->file_extension) == 'pdf')
                                            <i class="fas fa-file-pdf text-danger" style="font-size: 3rem;"></i>
                                        @elseif(in_array(strtolower($document->file_extension), ['doc', 'docx']))
                                            <i class="fas fa-file-word text-primary" style="font-size: 3rem;"></i>
                                        @elseif(in_array(strtolower($document->file_extension), ['xls', 'xlsx']))
                                            <i class="fas fa-file-excel text-success" style="font-size: 3rem;"></i>
                                        @elseif(in_array(strtolower($document->file_extension), ['ppt', 'pptx']))
                                            <i class="fas fa-file-powerpoint text-warning" style="font-size: 3rem;"></i>
                                        @else
                                            <i class="fas fa-file text-secondary" style="font-size: 3rem;"></i>
                                        @endif
                                    </div>
                                    
                                    <h6 class="card-title fw-bold mb-2" title="{{ $document->title }}">{{ Str::limit($document->title, 45) }}</h6>
                                    <p class="text-muted small mb-3">
                                        <i class="fas fa-folder me-1"></i> {{ $document->category->name }}
                                    </p>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-download me-1"></i> {{ $document->download_count }} unduhan
                                        </small>
                                        <div class="btn-group">
                                            <a href="{{ route('documents.show', $document) }}" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('documents.download', $document) }}" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($documentsDaerah->count() > 0)
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="text-success mb-0 fw-bold">
                            <i class="fas fa-map-marker-alt me-2"></i> Dokumen Tingkat Daerah
                        </h5>
                        <a href="{{ route('documents.index', ['level' => 'daerah']) }}" class="btn btn-outline-success">
                            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    
                    <div class="row g-4">
                        @foreach($documentsDaerah as $document)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="card document-card border-0 shadow-sm h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <span class="badge bg-success px-3 py-2">Daerah</span>
                                        <small class="text-muted">{{ $document->upload_date->format('d/m/Y') }}</small>
                                    </div>
                                    
                                    <div class="text-center mb-3">
                                        @if(strtolower($document->file_extension) == 'pdf')
                                            <i class="fas fa-file-pdf text-danger" style="font-size: 3rem;"></i>
                                        @elseif(in_array(strtolower($document->file_extension), ['doc', 'docx']))
                                            <i class="fas fa-file-word text-primary" style="font-size: 3rem;"></i>
                                        @elseif(in_array(strtolower($document->file_extension), ['xls', 'xlsx']))
                                            <i class="fas fa-file-excel text-success" style="font-size: 3rem;"></i>
                                        @elseif(in_array(strtolower($document->file_extension), ['ppt', 'pptx']))
                                            <i class="fas fa-file-powerpoint text-warning" style="font-size: 3rem;"></i>
                                        @else
                                            <i class="fas fa-file text-secondary" style="font-size: 3rem;"></i>
                                        @endif
                                    </div>
                                    
                                    <h6 class="card-title fw-bold mb-2" title="{{ $document->title }}">{{ Str::limit($document->title, 45) }}</h6>
                                    <p class="text-muted small mb-3">
                                        <i class="fas fa-folder me-1"></i> {{ $document->category->name }}
                                    </p>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-download me-1"></i> {{ $document->download_count }} unduhan
                                        </small>
                                        <div class="btn-group">
                                            <a href="{{ route('documents.show', $document) }}" 
                                               class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('documents.download', $document) }}" 
                                               class="btn btn-success btn-sm">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endif

            <!-- Filtered Results -->
            @if(request()->hasAny(['search', 'category', 'level']) && $documents->count() > 0)
            <div class="row g-4">
                @foreach($documents as $document)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card document-card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-{{ $document->level == 'pusat' ? 'primary' : 'success' }} px-3 py-2">
                                    {{ ucfirst($document->level) }}
                                </span>
                                <small class="text-muted">{{ $document->upload_date->format('d/m/Y') }}</small>
                            </div>
                            
                            <div class="text-center mb-3">
                                @if(strtolower($document->file_extension) == 'pdf')
                                    <i class="fas fa-file-pdf text-danger" style="font-size: 3rem;"></i>
                                @elseif(in_array(strtolower($document->file_extension), ['doc', 'docx']))
                                    <i class="fas fa-file-word text-primary" style="font-size: 3rem;"></i>
                                @elseif(in_array(strtolower($document->file_extension), ['xls', 'xlsx']))
                                    <i class="fas fa-file-excel text-success" style="font-size: 3rem;"></i>
                                @elseif(in_array(strtolower($document->file_extension), ['ppt', 'pptx']))
                                    <i class="fas fa-file-powerpoint text-warning" style="font-size: 3rem;"></i>
                                @else
                                    <i class="fas fa-file text-secondary" style="font-size: 3rem;"></i>
                                @endif
                            </div>
                            
                            <h6 class="card-title fw-bold mb-2" title="{{ $document->title }}">{{ Str::limit($document->title, 45) }}</h6>
                            <p class="text-muted small mb-3">
                                <i class="fas fa-folder me-1"></i> {{ $document->category->name }}
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-download me-1"></i> {{ $document->download_count }} unduhan
                                </small>
                                <div class="btn-group">
                                    <a href="{{ route('documents.show', $document) }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('documents.download', $document) }}" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Empty State -->
            @if((!request()->hasAny(['search', 'category', 'level']) && $documentsPusat->count() == 0 && $documentsDaerah->count() == 0) || 
                (request()->hasAny(['search', 'category', 'level']) && $documents->count() == 0))
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-file-alt text-muted" style="font-size: 4rem;"></i>
                </div>
                <h4 class="text-muted mb-3">Tidak ada dokumen ditemukan</h4>
                @if(request()->hasAny(['search', 'category']))
                <p class="text-muted mb-4">Coba ubah filter pencarian Anda</p>
                <a href="{{ route('documents.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-refresh me-2"></i>Reset Pencarian
                </a>
                @else
                <p class="text-muted">Belum ada dokumen yang diupload</p>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    @if(request()->hasAny(['search', 'category', 'level']) && $documents->hasPages())
    <div class="d-flex justify-content-center mt-5">
        {{ $documents->appends(request()->query())->links() }}
    </div>
    @endif
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Card hover effects
    $('.document-card').hover(
        function() { 
            $(this).addClass('shadow-lg').removeClass('shadow-sm');
            $(this).css('transform', 'translateY(-5px)');
        },
        function() { 
            $(this).addClass('shadow-sm').removeClass('shadow-lg');
            $(this).css('transform', 'translateY(0)');
        }
    );
    
    // Smooth transitions for cards
    $('.document-card').css('transition', 'all 0.3s ease');
});
</script>
@endsection