@extends('layouts.app')

@section('title', 'Edit Kategori - Admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #2E3C91; font-weight: bold;">
            <i class="fas fa-edit me-2"></i>Edit Kategori: {{ $category->name }}
        </h2>
        <a href="{{ route('admin.categories.index') }}" 
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-left: 4px solid #2E3C91 !important;">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">
                                <i class="fas fa-tag me-1" style="color: #2E3C91;"></i>Nama Kategori
                            </label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $category->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="parent_id" class="form-label fw-bold">
                                <i class="fas fa-sitemap me-1" style="color: #2E3C91;"></i>Kategori Parent (Opsional)
                            </label>
                            <select class="form-select @error('parent_id') is-invalid @enderror" 
                                    id="parent_id" 
                                    name="parent_id">
                                <option value="">-- Pilih Parent Kategori --</option>
                                @foreach($parentCategories as $parent)
                                    <option value="{{ $parent->id }}" 
                                            {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Biarkan kosong jika ini adalah kategori utama</small>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">
                                <i class="fas fa-align-left me-1" style="color: #2E3C91;"></i>Deskripsi (Opsional)
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" 
                                    class="btn" 
                                    style="background: linear-gradient(45deg, #2E3C91, #1E2B70); color: white; font-weight: bold;">
                                <i class="fas fa-save me-1"></i>Update
                            </button>
                            <a href="{{ route('admin.categories.index') }}" 
                               class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background: linear-gradient(135deg, #2E3C91, #1E2B70); color: white;">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Kategori
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>ID:</strong> {{ $category->id }}
                    </div>
                    <div class="mb-3">
                        <strong>Slug:</strong> <code>{{ $category->slug }}</code>
                    </div>
                    <div class="mb-3">
                        <strong>Dibuat:</strong> {{ $category->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="mb-3">
                        <strong>Diperbarui:</strong> {{ $category->updated_at->format('d/m/Y H:i') }}
                    </div>
                    @if($category->documents_count > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Kategori ini memiliki {{ $category->documents_count }} dokumen
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection