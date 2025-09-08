@extends('layouts.app')

@section('title', 'Perpustakaan Dokumen - BKK')

@section('sidebar')
    <!-- Search Box -->
    <div class="search-box mb-4">
        <form action="{{ route('documents.index') }}" method="GET">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Cari dokumen..." 
                       name="search" value="{{ request('search') }}" id="searchInput">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
        </form>
        <div class="search-results" id="searchResults"></div>
    </div>

    <!-- Filter Kategori -->
    <div class="mb-4">
        <h6 class="fw-bold mb-3">
            <i class="fas fa-filter me-2"></i>Filter Kategori
        </h6>
        <div class="list-group list-group-flush">
            <a href="{{ route('documents.index') }}" 
               class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                <i class="fas fa-th-large me-2"></i> Semua Kategori
                <span class="badge bg-secondary float-end">{{ $totalDocuments }}</span>
            </a>
            
            @foreach($categories as $category)
            <a href="{{ route('documents.index', ['category' => $category->id]) }}" 
               class="list-group-item list-group-item-action {{ request('category') == $category->id ? 'active' : '' }}">
                <i class="fas fa-folder me-2"></i> {{ $category->name }}
                <span class="badge bg-secondary float-end">{{ $category->documents_count }}</span>
            </a>
            @endforeach
        </div>
    </div>


    <!-- Clear Filters -->
    @if(request()->hasAny(['search', 'category']))
    <div class="d-grid">
        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-times me-2"></i>Hapus Filter
        </a>
    </div>
    @endif
@endsection

@section('content')
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Perpustakaan Dokumen</h2>
            <p class="text-muted mb-0">
                @if(request('search'))
                    Hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
                @elseif(request('category'))
                    @php $selectedCategory = $categories->firstWhere('id', request('category')) @endphp
                    Kategori: <strong>{{ $selectedCategory->name ?? 'Tidak ditemukan' }}</strong>
                @else
                    Temukan dan unduh dokumen yang Anda butuhkan
                @endif
            </p>
        </div>
        
        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Upload Dokumen
        </a>
        @endif
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="text-primary mb-1">
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                    <h5 class="card-title mb-0">{{ $stats['total_documents'] ?? 0 }}</h5>
                    <small class="text-muted">Total Dokumen</small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="text-warning mb-1">
                        <i class="fas fa-download fa-2x"></i>
                    </div>
                    <h5 class="card-title mb-0">{{ $stats['total_downloads'] ?? 0 }}</h5>
                    <small class="text-muted">Total Unduhan</small>
                </div>
            </div>
        </div>
    </div>

    <!-- All Documents List -->
    @if(!request()->hasAny(['search', 'category']) && $documents->count() > 0)
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-file-alt me-2"></i> Semua Dokumen
            </h4>
            <div class="d-flex align-items-center">
                <span class="badge bg-primary me-2">{{ $documents->count() }} dokumen</span>
            </div>
        </div>
        
        <div class="row">
            @foreach($documents as $document)
            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                <div class="card document-card h-100 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-secondary">{{ $document->category->name }}</span>
                            <small class="text-muted">{{ $document->upload_date->format('d/m/Y') }}</small>
                        </div>
                        
                        <div class="text-center mb-3">
                            @if(strtolower($document->file_extension) == 'pdf')
                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                            @elseif(in_array(strtolower($document->file_extension), ['doc', 'docx']))
                                <i class="fas fa-file-word fa-3x text-primary"></i>
                            @elseif(in_array(strtolower($document->file_extension), ['xls', 'xlsx']))
                                <i class="fas fa-file-excel fa-3x text-success"></i>
                            @elseif(in_array(strtolower($document->file_extension), ['ppt', 'pptx']))
                                <i class="fas fa-file-powerpoint fa-3x text-warning"></i>
                            @else
                                <i class="fas fa-file fa-3x text-secondary"></i>
                            @endif
                        </div>
                        
                        <h6 class="card-title" title="{{ $document->title }}">{{ Str::limit($document->title, 50) }}</h6>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-folder me-1"></i> {{ $document->category->name }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                            <span>
                                <i class="fas fa-file me-1"></i> {{ strtoupper($document->file_extension) }}
                            </span>
                            <span>{{ $document->file_size_formatted }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <small class="text-muted">
                                <i class="fas fa-download me-1"></i> {{ $document->download_count }}
                            </small>
                            <div class="btn-group" role="group">
                                <a href="{{ route('documents.show', $document) }}" 
                                   class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('documents.download', $document) }}" 
                                   class="btn btn-primary btn-sm" title="Unduh">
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

    <!-- Filtered Documents List -->
    @if(request()->hasAny(['search', 'category']) && $documents->count() > 0)
    <div class="mb-4">
        <h4 class="mb-3">
            <i class="fas fa-list me-2"></i>Hasil Pencarian
            <small class="text-muted">({{ $documents->total() }} dokumen ditemukan)</small>
        </h4>
        
        <div class="row">
            @foreach($documents as $document)
            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                <div class="card document-card h-100 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-secondary">{{ $document->category->name }}</span>
                            <small class="text-muted">{{ $document->upload_date->format('d/m/Y') }}</small>
                        </div>
                        
                        <div class="text-center mb-3">
                            @if(strtolower($document->file_extension) == 'pdf')
                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                            @elseif(in_array(strtolower($document->file_extension), ['doc', 'docx']))
                                <i class="fas fa-file-word fa-3x text-primary"></i>
                            @elseif(in_array(strtolower($document->file_extension), ['xls', 'xlsx']))
                                <i class="fas fa-file-excel fa-3x text-success"></i>
                            @elseif(in_array(strtolower($document->file_extension), ['ppt', 'pptx']))
                                <i class="fas fa-file-powerpoint fa-3x text-warning"></i>
                            @else
                                <i class="fas fa-file fa-3x text-secondary"></i>
                            @endif
                        </div>
                        
                        <h6 class="card-title" title="{{ $document->title }}">{{ Str::limit($document->title, 50) }}</h6>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-folder me-1"></i> {{ $document->category->name }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                            <span>
                                <i class="fas fa-file me-1"></i> {{ strtoupper($document->file_extension) }}
                            </span>
                            <span>{{ $document->file_size_formatted }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <small class="text-muted">
                                <i class="fas fa-download me-1"></i> {{ $document->download_count }}
                            </small>
                            <div class="btn-group" role="group">
                                <a href="{{ route('documents.show', $document) }}" 
                                   class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('documents.download', $document) }}" 
                                   class="btn btn-primary btn-sm" title="Unduh">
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

    @if((!request()->hasAny(['search', 'category']) && $documents->count() == 0) || 
        (request()->hasAny(['search', 'category']) && $documents->count() == 0))
    <div class="text-center py-5">
        <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
        <h5 class="text-muted">Tidak ada dokumen ditemukan</h5>
        @if(request()->hasAny(['search', 'category']))
        <p class="text-muted">Coba ubah filter pencarian Anda</p>
        <a href="{{ route('documents.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-refresh me-2"></i>Reset Pencarian
        </a>
        @else
        <p class="text-muted">Belum ada dokumen yang diupload</p>
        @endif
    </div>
    @endif

    <!-- Pagination -->
    @if(request()->hasAny(['search', 'category']) && $documents->hasPages())
    <div class="d-flex justify-content-center">
        {{ $documents->appends(request()->query())->links() }}
    </div>
    @endif
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Real-time search
    $('#searchInput').on('input', function() {
        const query = $(this).val();
        if (query.length >= 2) {
            $.get('{{ route("documents.search") }}', { q: query }, function(data) {
                let results = '';
                if (data.length > 0) {
                    data.forEach(function(doc) {
                        results += `
                            <a href="/documents/${doc.id}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">${doc.title}</h6>
                                    <small class="text-muted">${doc.upload_date}</small>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-folder me-1"></i>${doc.category.name}
                                </small>
                            </a>
                        `;
                    });
                    $('#searchResults').html(results).show();
                } else {
                    $('#searchResults').html(`
                        <div class="list-group-item text-muted text-center">
                            <i class="fas fa-search me-1"></i>Tidak ada hasil ditemukan
                        </div>
                    `).show();
                }
            }).fail(function() {
                $('#searchResults').hide();
            });
        } else {
            $('#searchResults').hide();
        }
    });

    // Hide search results when clicking outside
    $(document).click(function(e) {
        if (!$(e.target).closest('.search-box').length) {
            $('#searchResults').hide();
        }
    });
    
    // Card hover effects
    $('.document-card').hover(
        function() { $(this).addClass('shadow-lg').removeClass('shadow-sm'); },
        function() { $(this).addClass('shadow-sm').removeClass('shadow-lg'); }
    );
});
</script>
@endsection