@extends('layouts.app')

@section('title', 'Kelola Dokumen - Admin')

@section('sidebar')
    <!-- Quick Stats -->
    <div class="mb-4">
        <h6 class="fw-bold mb-3">Statistik Dokumen</h6>
        <div class="card">
            <div class="card-body p-3">
                <div class="row text-center">
                    <div class="col-6">
                        <div style="color: #2E3C91;">
                            <h4>{{ $stats['total'] ?? 0 }}</h4>
                            <small>Total</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="color: #28a745;">
                            <h4>{{ $stats['this_month'] ?? 0 }}</h4>
                            <small>Bulan Ini</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Options -->
    <div class="mb-4">
        <h6 class="fw-bold mb-3">Filter</h6>
        <form action="{{ route('admin.documents.index') }}" method="GET">
            <div class="mb-3">
                <label class="form-label small">Kategori</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            
            <div class="mb-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-sm w-100" style="background: #2E3C91; border-color: #2E3C91; color: white; font-weight: bold;">
                <i class="fas fa-filter me-1"></i> Terapkan Filter
            </button>
            <a href="{{ route('admin.documents.index') }}" class="btn btn-outline-secondary btn-sm w-100 mt-2">
                <i class="fas fa-times me-1"></i> Reset Filter
            </a>
            
            <hr class="my-3">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm w-100" style="border: 2px solid #2E3C91; color: #2E3C91; background: white;">
                <i class="fas fa-tags me-1"></i> Kelola Kategori
            </a>
        </form>
    </div>
@endsection

@section('content')
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Kelola Dokumen</h2>
            <p class="text-muted mb-0">Upload, edit, dan hapus dokumen</p>
        </div>
        
        <div>
            <a href="{{ route('admin.documents.create') }}" class="btn me-2" style="background: #2E3C91; border-color: #2E3C91; color: white;">
                <i class="fas fa-plus me-2"></i> Upload Dokumen
            </a>
            <button class="btn" style="border: 2px solid #2E3C91; color: #2E3C91; background: white;" data-bs-toggle="modal" data-bs-target="#bulkActionModal">
                <i class="fas fa-cog me-2"></i> Aksi Bulk
            </button>
        </div>
    </div>

    <!-- Search -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form action="{{ route('admin.documents.index') }}" method="GET" class="d-flex">
                <input type="text" class="form-control" placeholder="Cari dokumen..." 
                       name="search" value="{{ request('search') }}">
                <button class="btn ms-2" style="background: #2E3C91; border-color: #2E3C91; color: white;" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <small class="text-muted">
                Menampilkan {{ $documents->firstItem() ?? 0 }}-{{ $documents->lastItem() ?? 0 }} 
                dari {{ $documents->total() }} dokumen
            </small>
        </div>
    </div>

    <!-- Documents Table -->
    <div class="card">
        <div class="card-body">
            @if($documents->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="40">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th>ID</th>
                                <th>Kode Surat</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Tipe</th>
                                <th>Ukuran</th>
                                <th>Status</th>
                                <th>Upload</th>
                                <th>Downloads</th>
                                <th width="140">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documents as $document)
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input document-checkbox" 
                                           value="{{ $document->id }}">
                                </td>
                                <td>
                                    <span class="badge" style="background: linear-gradient(45deg, #DC143C, #8B0000); color: white; font-weight: bold;">
                                        #{{ $document->id }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $document->kode_surat ?? '-' }}</span>
                                </td>
                                <td>
                                    <div>
                                        <h6 class="mb-1">{{ Str::limit($document->title, 40) }}</h6>
                                        @if($document->description)
                                            <small class="text-muted">{{ Str::limit($document->description, 50) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $document->category->name }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ strtoupper($document->file_extension) }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ number_format($document->file_size / 1024, 0) }} KB</small>
                                </td>
                                <td>
                                    @if($document->status == 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @elseif($document->status == 'inactive')
                                        <span class="badge bg-warning">Tidak Aktif</span>
                                    @else
                                        <span class="badge bg-dark">Diarsipkan</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $document->upload_date->format('d/m/Y') }}<br>
                                        oleh {{ $document->uploader->name }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $document->download_count }}</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('documents.show', $document) }}" 
                                           class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.documents.edit', $document) }}" 
                                           class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="confirmDelete({{ $document->id }}, '{{ $document->title }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Menampilkan {{ $documents->firstItem() }}-{{ $documents->lastItem() }} dari {{ $documents->total() }} hasil
                        </small>
                    </div>
                    <div>
                        {{ $documents->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada dokumen ditemukan</h5>
                    <p class="text-muted">Mulai dengan mengupload dokumen pertama</p>
                    <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Upload Dokumen
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus dokumen <strong id="documentTitle"></strong>?</p>
                    <p class="text-warning small">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Tindakan ini tidak dapat dibatalkan dan file akan dihapus secara permanen.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Action Modal -->
    <div class="modal fade" id="bulkActionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Aksi Bulk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="bulkActionForm">
                        <div class="mb-3">
                            <label class="form-label">Pilih Aksi:</label>
                            <select name="action" class="form-select" required>
                                <option value="">Pilih aksi...</option>
                                <option value="activate">Aktifkan</option>
                                <option value="deactivate">Non-aktifkan</option>
                                <option value="archive">Arsipkan</option>
                                <option value="delete">Hapus</option>
                            </select>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-1"></i>
                            Pilih dokumen dengan centang checkbox terlebih dahulu
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="processBulkAction()">
                        <i class="fas fa-check me-1"></i> Jalankan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function confirmDelete(id, title) {
    $('#documentTitle').text(title);
    $('#deleteForm').attr('action', `/admin/documents/${id}`);
    $('#deleteModal').modal('show');
}

// Select All functionality
$('#selectAll').change(function() {
    $('.document-checkbox').prop('checked', this.checked);
});

// Update select all when individual checkboxes change
$('.document-checkbox').change(function() {
    const total = $('.document-checkbox').length;
    const checked = $('.document-checkbox:checked').length;
    $('#selectAll').prop('checked', total === checked);
});

function processBulkAction() {
    const selectedIds = $('.document-checkbox:checked').map(function() {
        return this.value;
    }).get();
    
    const action = $('select[name="action"]').val();
    
    if (selectedIds.length === 0) {
        alert('Pilih minimal satu dokumen');
        return;
    }
    
    if (!action) {
        alert('Pilih aksi yang akan dilakukan');
        return;
    }
    
    if (confirm(`Apakah Anda yakin ingin melakukan aksi "${action}" pada ${selectedIds.length} dokumen?`)) {
        // Process bulk action
        $.post('{{ route("admin.documents.bulk") }}', {
            _token: '{{ csrf_token() }}',
            action: action,
            ids: selectedIds
        }).done(function(response) {
            location.reload();
        }).fail(function() {
            alert('Terjadi kesalahan saat memproses aksi bulk');
        });
    }
}
</script>
@endsection