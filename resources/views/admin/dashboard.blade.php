@extends('layouts.app')

@section('title', 'Admin Dashboard - Perpustakaan BKK')

@section('content')
    <style>
        body {
            overflow-x: hidden;
        }
        
        .container, .container-fluid {
            overflow-x: hidden;
        }
    </style>
    <!-- Welcome Header -->
    <div class="row mb-4" style="margin-top: 0px;">
        <div class="col-12">
            <div class="card border-0 text-white" style="background: linear-gradient(135deg, #007BFF 0%, #0056B3 100%); box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3); position: relative; z-index: 1;">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title mb-2">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Admin Dashboard
                            </h2>
                            <p class="card-text mb-0 opacity-75">
                                Kelola sistem manajemen dokumen Perpustakaan BKK
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <i class="fas fa-cogs fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action Buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.documents.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Upload Dokumen
                </a>
                <a href="{{ route('admin.documents.index') }}" class="btn" style="background: #007BFF; border-color: #007BFF; color: white;">
                    <i class="fas fa-folder me-2"></i>Kelola Dokumen
                </a>
                <a href="{{ route('admin.trash.documents') }}" class="btn" style="background: #dc3545; border-color: #dc3545; color: white;">
                    <i class="fas fa-trash me-2"></i>Kelola Sampah
                </a>
                <a href="{{ route('documents.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-eye me-2"></i>Lihat sebagai User
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-2" style="color: #007BFF;">
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                    <h4 class="card-title">{{ $stats['total_documents'] }}</h4>
                    <p class="card-text text-muted mb-0">Total Dokumen</p>
                    <small class="text-success">{{ $stats['active_documents'] }} aktif</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-2" style="color: #007BFF;">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <h4 class="card-title">{{ $stats['total_users'] }}</h4>
                    <p class="card-text text-muted mb-0">Total Users</p>
                    <small class="text-info">{{ $stats['admin_users'] }} admin</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-2" style="color: #007BFF;">
                        <i class="fas fa-download fa-2x"></i>
                    </div>
                    <h4 class="card-title">{{ $stats['total_downloads'] }}</h4>
                    <p class="card-text text-muted mb-0">Total Downloads</p>
                    <small class="text-success">+{{ $stats['this_month_uploads'] }} bulan ini</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-2" style="color: #007BFF;">
                        <i class="fas fa-calendar fa-2x"></i>
                    </div>
                    <h4 class="card-title">{{ $stats['this_month_uploads'] }}</h4>
                    <p class="card-text text-muted mb-0">Upload Bulan Ini</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Documents -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-clock me-2" style="color: #007BFF;"></i>Dokumen Terbaru
                            </h5>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('admin.documents.index') }}" class="btn btn-sm" style="background: #007BFF; color: white;">
                                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($recentDocuments->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-items-center table-hover" style="min-width: auto;">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Dokumen</th>
                                        <th scope="col">Kategori</th>
                                        <th scope="col">Upload</th>
                                        <th scope="col">Downloads</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentDocuments as $document)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    @if(strtolower($document->file_extension) == 'pdf')
                                                        <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                                    @elseif(in_array(strtolower($document->file_extension), ['doc', 'docx']))
                                                        <i class="fas fa-file-word fa-2x text-primary"></i>
                                                    @elseif(in_array(strtolower($document->file_extension), ['xls', 'xlsx']))
                                                        <i class="fas fa-file-excel fa-2x text-success"></i>
                                                    @else
                                                        <i class="fas fa-file fa-2x text-secondary"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">{{ Str::limit($document->title, 40) }}</h6>
                                                    <p class="text-muted mb-0 small">{{ strtoupper($document->file_extension) }} • {{ number_format($document->file_size / 1024, 0) }} KB</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $document->category->name }}</span>
                                        </td>
                                        <td>
                                            <div class="text-muted small">
                                                {{ $document->created_at->format('d/m/Y') }}<br>
                                                <small>{{ $document->uploader->name }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $document->download_count }}</span>
                                        </td>
                                        <td class="text-right">
                                            <div class="dropdown">
                                                <a class="btn btn-sm btn-icon-only text-light" href="#" role="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                    <a class="dropdown-item" href="{{ route('admin.documents.show', $document) }}">Lihat</a>
                                                    <a class="dropdown-item" href="{{ route('admin.documents.edit', $document) }}">Edit</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada dokumen</p>
                            <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Upload Dokumen Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stats Sidebar -->
        <div class="col-lg-4">
            <!-- Popular Documents -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0">
                    <h6 class="text-uppercase text-muted ls-1 mb-1">Populer</h6>
                    <h2 class="mb-0">Most Downloaded</h2>
                </div>
                <div class="card-body">
                    @if($popularDocuments->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($popularDocuments as $document)
                            <div class="list-group-item px-0">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h6 class="mb-1">{{ Str::limit($document->title, 30) }}</h6>
                                        <p class="text-muted mb-0 small">{{ $document->category->name }}</p>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-primary">{{ $document->download_count }}</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-chart-line fa-2x text-muted mb-2"></i>
                            <p class="text-muted small">Belum ada data</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Categories Overview -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h6 class="text-uppercase text-muted ls-1 mb-1">Kategori</h6>
                    <h2 class="mb-0">Document Categories</h2>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($categoriesWithCount as $category)
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">{{ $category->name }}</h6>
                            </div>
                            <span class="badge bg-secondary">{{ $category->documents_count }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <!-- Trash Management -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h6 class="text-uppercase text-muted ls-1 mb-1">Sistem</h6>
                    <h2 class="mb-0">Kelola Sampah</h2>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.trash.documents') }}" class="btn" style="background: #dc3545; color: white;">
                            <i class="fas fa-trash me-2"></i>Dokumen Terhapus
                        </a>
                        <a href="{{ route('admin.trash.categories') }}" class="btn" style="border: 2px solid #dc3545; color: #dc3545; background: white;">
                            <i class="fas fa-tags me-2"></i>Kategori Terhapus
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="btn" style="border: 2px solid #007BFF; color: #007BFF; background: white;">
                            <i class="fas fa-cog me-2"></i>Kelola Kategori
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Add some animation to cards
    $('.card').hover(
        function() { $(this).addClass('shadow-lg').removeClass('shadow-sm'); },
        function() { $(this).addClass('shadow-sm').removeClass('shadow-lg'); }
    );
});
</script>

<style>
.icon-shape {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    vertical-align: middle;
    width: 48px;
    height: 48px;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #007BFF 0%, #0056B3 100%) !important;
}

.ls-1 {
    letter-spacing: .0625rem;
}
</style>
@endsection