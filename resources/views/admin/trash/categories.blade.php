@extends('layouts.app')

@section('title', 'Kategori Terhapus - Admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #dc3545; font-weight: bold;">
            <i class="fas fa-tags me-2"></i>Kategori Terhapus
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
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Dokumen</th>
                            <th>Dihapus Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trashedCategories as $category)
                        <tr>
                            <td>
                                <span class="badge" style="background: #dc3545; color: white;">
                                    #{{ $category->id }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                            </td>
                            <td>
                                {{ Str::limit($category->description, 50) ?? '-' }}
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $category->documents_count }} dokumen</span>
                            </td>
                            <td>
                                <small>{{ $category->deleted_at->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <form method="POST" 
                                          action="{{ route('admin.trash.categories.restore', $category->id) }}" 
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-sm btn-success"
                                                onclick="return confirm('Yakin ingin mengembalikan kategori {{ $category->name }}?')">
                                            <i class="fas fa-undo"></i> Restore
                                        </button>
                                    </form>
                                    <form method="POST" 
                                          action="{{ route('admin.trash.categories.force', $category->id) }}" 
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('PERINGATAN: Kategori akan dihapus permanen dan tidak bisa dikembalikan! Yakin ingin melanjutkan?')">
                                            <i class="fas fa-times"></i> Hapus Permanen
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Tidak ada kategori di sampah</p>
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">
                                    <i class="fas fa-tags me-2"></i>Kelola Kategori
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
    @if($trashedCategories->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $trashedCategories->links() }}
    </div>
    @endif
</div>
@endsection