@extends('layouts.app')

@section('title', 'Dokumen Terhapus - Admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #dc3545; font-weight: bold;">
            <i class="fas fa-trash me-2"></i>Dokumen Terhapus
        </h2>
        <a href="{{ route('admin.dashboard') }}" 
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-left: 4px solid #dc3545 !important;">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead style="background: linear-gradient(135deg, #dc3545, #c82333); color: white;">
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Kode Surat</th>
                            <th>Kategori</th>
                            <th>Upload By</th>
                            <th>Dihapus Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trashedDocuments as $document)
                        <tr>
                            <td>
                                <span class="badge" style="background: #dc3545; color: white;">
                                    #{{ $document->id }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $document->title }}</strong>
                                <br><small class="text-muted">{{ $document->original_filename }}</small>
                            </td>
                            <td>
                                {{ $document->kode_surat ?? '-' }}
                            </td>
                            <td>
                                @if($document->category)
                                    <span class="badge bg-secondary">{{ $document->category->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($document->uploader)
                                    {{ $document->uploader->name }}
                                @else
                                    <span class="text-muted">Unknown</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $document->deleted_at->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <form method="POST" 
                                          action="{{ route('admin.trash.documents.restore', $document->id) }}" 
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-sm btn-success"
                                                onclick="return confirm('Yakin ingin mengembalikan dokumen {{ $document->title }}?')">
                                            <i class="fas fa-undo"></i> Restore
                                        </button>
                                    </form>
                                    <form method="POST" 
                                          action="{{ route('admin.trash.documents.force', $document->id) }}" 
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('PERINGATAN: Dokumen akan dihapus permanen dan tidak bisa dikembalikan! Yakin ingin melanjutkan?')">
                                            <i class="fas fa-times"></i> Hapus Permanen
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-trash fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Tidak ada dokumen di sampah</p>
                                <a href="{{ route('admin.documents.index') }}" class="btn btn-primary">
                                    <i class="fas fa-folder me-2"></i>Kelola Dokumen
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($trashedDocuments->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $trashedDocuments->links() }}
    </div>
    @endif
</div>
@endsection