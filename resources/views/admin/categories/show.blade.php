@extends('layouts.app')

@section('title', 'Detail Kategori - Admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #2E3C91; font-weight: bold;">
            <i class="fas fa-eye me-2"></i>Detail Kategori
        </h2>
        <div>
            <a href="{{ route('admin.categories.edit', $category) }}" 
               class="btn" 
               style="background: #2E3C91; border-color: #2E3C91; color: white; font-weight: bold;">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <a href="{{ route('admin.categories.index') }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background: #2E3C91; color: white;">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tag me-2"></i>Informasi Kategori
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Nama Kategori:</label>
                        <div class="col-sm-9">
                            <p class="form-control-plaintext">{{ $category->name }}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Slug:</label>
                        <div class="col-sm-9">
                            <p class="form-control-plaintext">{{ $category->slug }}</p>
                        </div>
                    </div>
                    
                    @if($category->description)
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Deskripsi:</label>
                        <div class="col-sm-9">
                            <p class="form-control-plaintext">{{ $category->description }}</p>
                        </div>
                    </div>
                    @endif
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Dibuat:</label>
                        <div class="col-sm-9">
                            <p class="form-control-plaintext">{{ $category->created_at->format('d/m/Y H:i:s') }}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Terakhir Diupdate:</label>
                        <div class="col-sm-9">
                            <p class="form-control-plaintext">{{ $category->updated_at->format('d/m/Y H:i:s') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background: #2E3C91; color: white;">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Statistik
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <h3 class="text-primary">{{ $category->documents_count ?? 0 }}</h3>
                        <p class="text-muted mb-0">Total Dokumen</p>
                    </div>
                </div>
            </div>
            
            @if($category->documents_count > 0)
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header" style="background: #2E3C91; color: white;">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-alt me-2"></i>Dokumen Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    @if($category->documents)
                        @foreach($category->documents->take(5) as $document)
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-file-pdf text-danger me-2"></i>
                            <small>{{ Str::limit($document->title, 30) }}</small>
                        </div>
                        @endforeach
                    @endif
                    
                    @if($category->documents_count > 5)
                    <a href="{{ route('admin.documents.index', ['category' => $category->id]) }}" 
                       class="btn btn-sm btn-outline-primary">
                        Lihat Semua Dokumen
                    </a>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection