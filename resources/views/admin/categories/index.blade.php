@extends('layouts.app')

@section('title', 'Kelola Kategori - Admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #2E3C91; font-weight: bold;">
            <i class="fas fa-tags me-2"></i>Kelola Kategori
        </h2>
        <a href="{{ route('admin.categories.create') }}" 
           class="btn" 
           style="background: #2E3C91; border-color: #2E3C91; color: white; font-weight: bold;">
            <i class="fas fa-plus me-1"></i>Tambah Kategori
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

    <div class="card border-0 shadow-sm" style="border-left: 4px solid #2E3C91 !important;">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead style="background: linear-gradient(135deg, #2E3C91, #1E2B70); color: white;">
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Parent</th>
                            <th>Jumlah Dokumen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td>
                                <span class="badge" style="background: #2E3C91; color: white;">
                                    #{{ $category->id }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                                @if($category->children->count() > 0)
                                    <br><small class="text-muted">{{ $category->children->count() }} sub kategori</small>
                                @endif
                            </td>
                            <td>
                                {{ Str::limit($category->description, 50) ?? '-' }}
                            </td>
                            <td>
                                @if($category->parent)
                                    <span class="badge bg-secondary">{{ $category->parent->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge" style="background: #2E3C91; color: white;">{{ $category->documents_count }} dokumen</span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.categories.show', $category) }}" 
                                       class="btn btn-sm" style="border: 1px solid #2E3C91; color: #2E3C91;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.categories.edit', $category) }}" 
                                       class="btn btn-sm" 
                                       style="border: 1px solid #2E3C91; color: #2E3C91;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" 
                                          action="{{ route('admin.categories.destroy', $category) }}" 
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada kategori</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($categories->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection