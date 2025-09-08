@extends('layouts.app')

@section('title', 'Perpustakaan Dokumen - BKK')

@section('content')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --glass-bg: rgba(255, 255, 255, 0.25);
            --glass-border: rgba(255, 255, 255, 0.18);
        }
        
        .modern-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #667eea 100%);
            min-height: calc(100vh - 56px - 70px);
            margin: 0 -2rem 0 -2rem;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }
        
        .modern-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(ellipse at center, rgba(255,255,255,0.03) 0%, rgba(255,255,255,0.01) 50%, transparent 100%);
            pointer-events: none;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.3);
            position: relative;
            z-index: 1;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 1;
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(31, 38, 135, 0.4);
        }
        
        .modern-search {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 25px;
            height: 60px;
            font-size: 18px;
            padding-left: 60px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .modern-search:focus {
            outline: none;
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
            transform: translateY(-2px);
        }
        
        .modern-btn {
            background: var(--primary-gradient);
            border: none;
            border-radius: 20px;
            color: white;
            font-weight: 600;
            padding: 15px 30px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .modern-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .filter-btn {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(102, 126, 234, 0.3);
            border-radius: 20px;
            color: #667eea;
            font-weight: 600;
            padding: 15px 25px;
            transition: all 0.3s ease;
        }
        
        .filter-btn:hover {
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
            color: #667eea;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.2);
            position: relative;
            z-index: 2;
            opacity: 1;
        }
        
        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(31, 38, 135, 0.3);
        }
        
        .document-card-modern {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            overflow: hidden;
            position: relative;
            z-index: 2;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
        }
        
        .document-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s;
        }
        
        .document-card-modern:hover::before {
            left: 100%;
        }
        
        .document-card-modern:hover {
            transform: translateY(-15px) rotateY(5deg);
            box-shadow: 0 30px 60px rgba(31, 38, 135, 0.25);
        }
        
        .content-header {
            background: var(--primary-gradient);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 1.5rem 2rem;
            position: relative;
            z-index: 2;
        }
        
        .badge-modern {
            background: var(--primary-gradient);
            color: white;
            border-radius: 15px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .badge-success-modern {
            background: var(--success-gradient);
            color: white;
            border-radius: 15px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .icon-modern {
            font-size: 3.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 20px;
        }
        
        .floating-header {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 12px 40px rgba(31, 38, 135, 0.2);
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
            opacity: 1;
        }
        
        .floating-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
            border-radius: 30px;
            z-index: -1;
        }
        
        .gradient-text {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }
        
        /* Dropdown Styles */
        .dropdown-menu {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            box-shadow: 0 10px 40px rgba(31, 38, 135, 0.2) !important;
        }
        
        .dropdown-menu .list-group-item {
            background: transparent !important;
            border: none !important;
            transition: all 0.2s ease;
        }
        
        .dropdown-menu .list-group-item:hover {
            background: rgba(102, 126, 234, 0.1) !important;
            transform: translateX(5px);
        }
        
        .dropdown-menu .list-group-item.active {
            background: rgba(102, 126, 234, 0.15) !important;
            color: #667eea !important;
            font-weight: 600;
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .modern-container {
                margin: -1rem;
                padding: 1rem;
            }
            
            .floating-header {
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }
            
            .floating-header h1 {
                font-size: 1.8rem !important;
            }
            
            .floating-header .d-flex {
                flex-direction: column;
                gap: 1rem;
            }
            
            .modern-search {
                height: 50px !important;
                font-size: 16px;
                padding-left: 50px;
            }
            
            .search-icon {
                font-size: 16px;
            }
            
            .filter-btn, .modern-btn {
                padding: 12px 20px;
                font-size: 14px;
            }
            
            .stat-card {
                padding: 1.5rem;
                margin-bottom: 1rem;
            }
            
            .icon-modern {
                font-size: 2.5rem;
            }
            
            .document-card-modern:hover {
                transform: translateY(-5px) rotateY(0deg);
            }
            
            .dropdown-menu {
                width: 280px !important;
            }
        }
        
        @media (max-width: 576px) {
            .floating-header h1 {
                font-size: 1.5rem !important;
            }
            
            .modern-search {
                height: 45px !important;
                font-size: 14px;
            }
            
            .stat-card h2 {
                font-size: 1.5rem;
            }
            
            .content-header h3 {
                font-size: 1.2rem;
            }
            
            .document-card-modern .p-4 {
                padding: 1rem !important;
            }
        }
    </style>

    <div class="modern-container">
        <!-- Floating Header -->
        <div class="floating-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-2" style="background: linear-gradient(45deg, #ffffff 0%, #e3f2fd 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 800; font-size: 2.5rem;">Perpustakaan Dokumen</h1>
                    <p class="mb-0 fs-5" style="color: rgba(255,255,255,0.9); font-weight: 500;">Temukan dan unduh dokumen dengan mudah</p>
                </div>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.documents.create') }}" class="modern-btn">
                    <i class="fas fa-plus me-2"></i> Upload Dokumen
                </a>
                @endif
            </div>
        </div>

        <!-- Search Section -->
        <div class="glass-card p-4 mb-4">
            <form action="{{ route('documents.index') }}" method="GET">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-8">
                        <div class="position-relative">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" class="form-control modern-search" 
                                   placeholder="Search documents..." 
                                   name="search" value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-flex gap-3">
                            <div class="dropdown flex-grow-1">
                                <button class="btn filter-btn w-100 d-flex justify-content-between align-items-center" 
                                        type="button" data-bs-toggle="dropdown">
                                    <span><i class="fas fa-filter me-2"></i>Filter Dokumen</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu shadow-lg border-0" style="width: 320px; border-radius: 15px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
                                    <div class="p-4">
                                        <h6 class="fw-bold mb-3" style="color: #667eea;">
                                            <i class="fas fa-layer-group me-2"></i>Kategori
                                        </h6>
                                        <div class="list-group list-group-flush mb-4">
                                            <a href="{{ route('documents.index') }}" 
                                               class="list-group-item list-group-item-action border-0 rounded-3 mb-1 {{ !request('category') ? 'active' : '' }}" style="background: {{ !request('category') ? 'rgba(102, 126, 234, 0.1)' : 'transparent' }};">
                                                <i class="fas fa-th-large me-2"></i>Semua Kategori
                                            </a>
                                            @foreach($categories as $category)
                                            <a href="{{ route('documents.index', ['category' => $category->id]) }}" 
                                               class="list-group-item list-group-item-action border-0 rounded-3 mb-1 {{ request('category') == $category->id ? 'active' : '' }}" style="background: {{ request('category') == $category->id ? 'rgba(102, 126, 234, 0.1)' : 'transparent' }};">
                                                <i class="fas fa-folder me-2"></i>{{ $category->name }}
                                                <span class="badge text-dark float-end" style="background: rgba(102, 126, 234, 0.2);">{{ $category->documents_count }}</span>
                                            </a>
                                            @endforeach
                                        </div>
                                        
                                        @if(request()->hasAny(['search', 'category']))
                                        <hr style="border-color: rgba(102, 126, 234, 0.2);">
                                        <a href="{{ route('documents.index') }}" class="btn btn-danger w-100 rounded-3">
                                            <i class="fas fa-trash me-2"></i>Reset Filter
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn modern-btn px-4">
                                <i class="fas fa-search fs-5"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center">
                    <div class="icon-modern mb-3">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h2 class="fw-bold mb-1">{{ $stats['total_documents'] ?? 0 }}</h2>
                    <p class="text-muted mb-0 fw-medium">Total Dokumen</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center">
                    <div class="icon-modern mb-3">
                        <i class="fas fa-building"></i>
                    </div>
                    <h2 class="fw-bold mb-1">{{ $stats['pusat_documents'] ?? 0 }}</h2>
                    <p class="text-muted mb-0 fw-medium">Tingkat Pusat</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center">
                    <div class="icon-modern mb-3">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h2 class="fw-bold mb-1">{{ $stats['daerah_documents'] ?? 0 }}</h2>
                    <p class="text-muted mb-0 fw-medium">Tingkat Daerah</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center">
                    <div class="icon-modern mb-3">
                        <i class="fas fa-download"></i>
                    </div>
                    <h2 class="fw-bold mb-1">{{ $stats['total_downloads'] ?? 0 }}</h2>
                    <p class="text-muted mb-0 fw-medium">Total Unduhan</p>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="glass-card">
            <div class="content-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0 fw-bold">
                        <i class="fas fa-folder-open me-3"></i>DOKUMEN
                    </h3>
                    <div class="d-flex align-items-center gap-3">
                        @if(request()->hasAny(['search', 'category', 'level']) && $documents->count() > 0)
                            <span class="badge bg-light text-dark px-3 py-2 rounded-3">
                                {{ $documents->total() }} dokumen ditemukan
                            </span>
                        @endif
                        <div class="btn-group">
                            <input type="radio" class="btn-check" name="viewMode" id="gridMode" checked>
                            <label class="btn btn-outline-light" for="gridMode">
                                <i class="fas fa-th"></i>
                            </label>
                            <input type="radio" class="btn-check" name="viewMode" id="listMode">
                            <label class="btn btn-outline-light" for="listMode">
                                <i class="fas fa-list"></i>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <!-- Document Sections -->
                @if(!request()->hasAny(['search', 'category', 'level']))
                    @if($documentsPusat->count() > 0)
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold text-primary">
                                <i class="fas fa-building me-2"></i>Dokumen Tingkat Pusat
                            </h4>
                            <a href="{{ route('documents.index', ['level' => 'pusat']) }}" class="btn btn-outline-primary rounded-3">
                                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                        
                        <div class="row g-4">
                            @foreach($documentsPusat as $document)
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="document-card-modern h-100">
                                    <div class="p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="badge-modern">Pusat</span>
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
                                        
                                        <h6 class="fw-bold mb-2" title="{{ $document->title }}">{{ Str::limit($document->title, 40) }}</h6>
                                        <p class="text-muted small mb-3">
                                            <i class="fas fa-folder me-1"></i> {{ $document->category->name }}
                                        </p>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-download me-1"></i> {{ $document->download_count }}
                                            </small>
                                            <div class="btn-group">
                                                <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-primary rounded-3">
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
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold text-success">
                                <i class="fas fa-map-marker-alt me-2"></i>Dokumen Tingkat Daerah
                            </h4>
                            <a href="{{ route('documents.index', ['level' => 'daerah']) }}" class="btn btn-outline-success rounded-3">
                                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                        
                        <div class="row g-4">
                            @foreach($documentsDaerah as $document)
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="document-card-modern h-100">
                                    <div class="p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="badge-success-modern">Daerah</span>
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
                                        
                                        <h6 class="fw-bold mb-2" title="{{ $document->title }}">{{ Str::limit($document->title, 40) }}</h6>
                                        <p class="text-muted small mb-3">
                                            <i class="fas fa-folder me-1"></i> {{ $document->category->name }}
                                        </p>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-download me-1"></i> {{ $document->download_count }}
                                            </small>
                                            <div class="btn-group">
                                                <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-outline-success rounded-3">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-success rounded-3">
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
                        <div class="document-card-modern h-100">
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge-{{ $document->level == 'pusat' ? 'modern' : 'success-modern' }}">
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
                                
                                <h6 class="fw-bold mb-2" title="{{ $document->title }}">{{ Str::limit($document->title, 40) }}</h6>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-folder me-1"></i> {{ $document->category->name }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-download me-1"></i> {{ $document->download_count }}
                                    </small>
                                    <div class="btn-group">
                                        <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-primary rounded-3">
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
                        <i class="icon-modern fas fa-search"></i>
                    </div>
                    <h3 class="gradient-text mb-3">Tidak ada dokumen ditemukan</h3>
                    @if(request()->hasAny(['search', 'category']))
                    <p class="text-muted mb-4 fs-5">Coba ubah pencarian atau filter Anda</p>
                    <a href="{{ route('documents.index') }}" class="modern-btn">
                        <i class="fas fa-refresh me-2"></i>Reset Pencarian
                    </a>
                    @else
                    <p class="text-muted fs-5">Belum ada dokumen yang tersedia</p>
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
    </div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Check if GSAP is loaded, if not use fallback
    if (typeof gsap !== 'undefined') {
        // Simple entrance animations without ScrollTrigger
        gsap.set(".floating-header, .glass-card, .stat-card, .document-card-modern", {opacity: 1, y: 0});
        
        gsap.from(".floating-header", {
            duration: 0.8,
            y: -30,
            opacity: 0,
            ease: "power2.out"
        });
        
        gsap.from(".glass-card", {
            duration: 0.6,
            y: 20,
            opacity: 0,
            ease: "power2.out",
            delay: 0.2
        });
        
        gsap.from(".stat-card", {
            duration: 0.5,
            y: 20,
            opacity: 0,
            ease: "power2.out",
            delay: 0.3,
            stagger: 0.1
        });
        
        gsap.from(".document-card-modern", {
            duration: 0.4,
            y: 20,
            opacity: 0,
            ease: "power2.out",
            delay: 0.5,
            stagger: 0.05
        });
    } else {
        // Fallback if GSAP fails to load
        $('.floating-header, .glass-card, .stat-card, .document-card-modern').css('opacity', 1);
    }
    
    // Enhanced hover effects for document cards
    $('.document-card-modern').hover(
        function() {
            $(this).css({
                'transform': 'translateY(-10px) scale(1.02)',
                'box-shadow': '0 25px 50px rgba(31, 38, 135, 0.3)',
                'transition': 'all 0.3s ease'
            });
        },
        function() {
            $(this).css({
                'transform': 'translateY(0) scale(1)',
                'box-shadow': '0 8px 32px rgba(31, 38, 135, 0.15)',
                'transition': 'all 0.3s ease'
            });
        }
    );
    
    // Animate stats cards on hover
    $('.stat-card').hover(
        function() {
            $(this).css({
                'transform': 'translateY(-10px) scale(1.02)',
                'transition': 'all 0.3s ease'
            });
        },
        function() {
            $(this).css({
                'transform': 'translateY(0) scale(1)',
                'transition': 'all 0.3s ease'
            });
        }
    );
    
    // Smooth scroll animations
    $('html').css('scroll-behavior', 'smooth');
    
    // Add pulse animation to buttons
    $('.modern-btn, .filter-btn').on('click', function() {
        const $btn = $(this);
        $btn.addClass('loading');
        
        $btn.css('transform', 'scale(0.95)');
        setTimeout(() => {
            $btn.css('transform', 'scale(1)');
        }, 100);
        
        setTimeout(() => {
            $btn.removeClass('loading');
        }, 1000);
    });
});
</script>
@endsection