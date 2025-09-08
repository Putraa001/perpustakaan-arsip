@extends('layouts.app')

@section('title', 'Perpustakaan Dokumen - BKK')

@section('content')
    <style>
        body {
            overflow-x: hidden;
        }
        
        .wireframe-container {
            background: #f8f9fa;
            min-height: calc(100vh - 56px - 70px);
            padding: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
            overflow-x: auto;
        }
        
        .wireframe-search {
            border: 2px solid #007BFF;
            border-radius: 4px;
            padding: 0.75rem;
            font-size: 0.9rem;
            text-align: center;
            background: white;
            font-weight: bold;
            height: 45px;
        }
        
        .wireframe-search:focus {
            border-color: #0056B3;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            outline: 0;
        }
        
        .wireframe-filter {
            border: 2px solid #007BFF;
            border-radius: 4px;
            padding: 0.75rem;
            background: white;
            font-weight: bold;
            text-align: center;
            height: 45px;
            font-size: 0.9rem;
            color: #007BFF;
        }
        
        .wireframe-filter:hover {
            background: linear-gradient(45deg, #007BFF, #0056B3);
            color: white;
        }
        
        .wireframe-stats {
            border: 2px solid #007BFF;
            background: white;
            margin-bottom: 1.5rem;
        }
        
        .stats-header {
            background: linear-gradient(135deg, #007BFF, #0056B3);
            color: white;
            padding: 0.75rem;
            text-align: center;
            font-weight: bold;
            font-size: 0.9rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        
        .stats-body {
            padding: 1rem;
            text-align: center;
            background: white;
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Main Document Table */
        .document-table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #007BFF;
            background: white;
            margin-top: 1.5rem;
            min-width: 860px;
        }
        
        .document-table th {
            background: linear-gradient(135deg, #007BFF, #0056B3);
            color: white;
            padding: 1rem 0.5rem;
            text-align: center;
            font-weight: bold;
            font-size: 0.9rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            border: 1px solid #007BFF;
        }
        
        .document-table td {
            border: 1px solid #007BFF;
            padding: 1rem 0.5rem;
            text-align: center;
            vertical-align: middle;
            background: white;
            color: #2c3e50;
            font-size: 0.85rem;
        }
        
        .document-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .btn-action {
            background: #007BFF;
            color: white;
            border: none;
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
            border-radius: 3px;
            text-decoration: none;
            margin: 0 2px;
            display: inline-block;
        }
        
        .btn-action:hover {
            background: #0056B3;
            color: white;
            text-decoration: none;
        }
        
        .btn-action.secondary {
            background: #6c757d;
        }
        
        .btn-action.secondary:hover {
            background: #495057;
        }
    </style>
    
    <div class="wireframe-container">
        <!-- Search Section -->
        <form action="{{ route('documents.index') }}" method="GET">
            <div class="row g-2 mb-3">
                <div class="col-md-8">
                    <input type="text" class="form-control wireframe-search" placeholder="SEARCH" name="search" value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <div class="dropdown">
                        <button type="button" class="btn wireframe-filter w-100 dropdown-toggle" data-bs-toggle="dropdown">
                            FILTER SURAT
                        </button>
                        <div class="dropdown-menu w-100 p-3">
                            @foreach($categories as $category)
                            <a href="{{ route('documents.index', ['category' => $category->id]) }}" 
                               class="btn btn-sm w-100 mb-2 {{ request('category') == $category->id ? 'wireframe-filter' : 'btn-outline-secondary' }}">
                                {{ $category->name }}
                            </a>
                            @endforeach
                            
                            @if(request()->hasAny(['search', 'category']))
                            <hr>
                            <a href="{{ route('documents.index') }}" class="btn btn-danger w-100">Reset</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- Statistics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="wireframe-stats">
                    <div class="stats-header">TOTAL DOKUMEN</div>
                    <div class="stats-body">
                        <h3 class="mb-0">{{ $stats['total_documents'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="wireframe-stats">
                    <div class="stats-header">TOTAL UNDUHAN</div>
                    <div class="stats-body">
                        <h3 class="mb-0">{{ $stats['total_downloads'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Document Table -->
        <div class="table-responsive">
            <table class="document-table">
            <thead>
                <tr>
                    <th style="min-width: 120px;">KODE SURAT</th>
                    <th style="min-width: 200px;">JUDUL</th>
                    <th style="min-width: 100px;">KATEGORI</th>
                    <th style="min-width: 120px;">STATUS</th>
                    <th style="min-width: 100px;">TANGGAL</th>
                    <th style="min-width: 80px;">FILE</th>
                    <th style="min-width: 140px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @if($documents->count() > 0)
                    @foreach($documents as $index => $document)
                    <tr>
                        <td><strong>{{ $document->kode_surat ?? '-' }}</strong></td>
                        <td><strong>{{ $document->title }}</strong></td>
                        <td>
                            <span class="badge" style="background: #007BFF; color: white; padding: 4px 8px; font-size: 0.7rem;">
                                {{ $document->category->name }}
                            </span>
                        </td>
                        <td>
                            @if($document->status == 'active')
                                <span class="badge bg-success" style="padding: 4px 8px; font-size: 0.7rem;">AKTIF</span>
                            @elseif($document->status == 'inactive')
                                <div>
                                    <span class="badge bg-danger" style="padding: 4px 8px; font-size: 0.7rem;">DINONAKTIFKAN</span>
                                    @if($document->tanggal_nonaktif)
                                        <br><small class="text-muted" style="font-size: 0.65rem;">
                                            Dinonaktifkan tanggal {{ $document->tanggal_nonaktif->format('d/m/Y') }}
                                        </small>
                                    @else
                                        <br><small class="text-muted" style="font-size: 0.65rem;">
                                            Dinonaktifkan (tanggal tidak diketahui)
                                        </small>
                                    @endif
                                </div>
                            @else
                                <span class="badge bg-warning" style="padding: 4px 8px; font-size: 0.7rem;">{{ strtoupper($document->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $document->upload_date->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-secondary" style="padding: 4px 8px; font-size: 0.7rem;">
                                {{ strtoupper($document->file_extension) }}
                            </span>
                        </td>
                        <td>
                            @if($document->status == 'active')
                                <a href="{{ route('documents.download', $document) }}" class="btn-action">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            @else
                                <button class="btn-action" disabled style="background: #6c757d; cursor: not-allowed;">
                                    <i class="fas fa-ban"></i> Tidak Tersedia
                                </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" style="padding: 2rem; text-align: center;">
                            <h5 class="text-muted mb-3">Tidak ada dokumen ditemukan</h5>
                            @if(request()->hasAny(['search', 'category']))
                            <a href="{{ route('documents.index') }}" class="btn-action">
                                <i class="fas fa-refresh"></i> Reset Pencarian
                            </a>
                            @else
                            <p class="text-muted">Belum ada dokumen yang diupload</p>
                            @endif
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
        </div>

        <!-- Pagination -->
        @if($documents->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $documents->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Table row hover effects
    $('.document-table tbody tr').hover(
        function() { 
            $(this).find('td').css('background-color', '#fff3cd');
        },
        function() { 
            $(this).find('td').css('background-color', 'white');
        }
    );
});
</script>
@endsection