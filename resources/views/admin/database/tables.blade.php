@extends('layouts.app')

@section('title', 'Database Tables')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Database Tables</h1>
        <a href="{{ route('admin.database.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Database
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tables Overview</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Table Name</th>
                            <th>Rows</th>
                            <th>Columns</th>
                            <th>Size</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tableData as $table)
                        <tr>
                            <td class="font-weight-bold">{{ $table['name'] }}</td>
                            <td>{{ number_format($table['rows']) }}</td>
                            <td>{{ $table['columns'] }}</td>
                            <td>{{ $table['size'] }}</td>
                            <td>
                                <a href="{{ route('admin.database.table', $table['name']) }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTable if available
    if (typeof $('#dataTable').DataTable === 'function') {
        $('#dataTable').DataTable({
            "pageLength": 25,
            "order": [[ 1, "desc" ]],
            "language": {
                "search": "Search tables:",
                "lengthMenu": "Show _MENU_ tables per page",
                "info": "Showing _START_ to _END_ of _TOTAL_ tables",
                "paginate": {
                    "first": "First",
                    "last": "Last",
                    "next": "Next",
                    "previous": "Previous"
                }
            }
        });
    }
});
</script>
@endsection