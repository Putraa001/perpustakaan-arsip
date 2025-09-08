@extends('layouts.app')

@section('title', 'Database Query Tool')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Database Query Tool</h1>
        <a href="{{ route('admin.database.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Database
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Query Form -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Execute Query</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.database.query') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="query">SQL Query:</label>
                            <textarea name="query" id="query" class="form-control" rows="8" 
                                      placeholder="Enter your SQL query here..."
                                      required>{{ old('query', $query ?? '') }}</textarea>
                            @error('query')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="alert alert-warning" role="alert">
                            <strong>Warning:</strong> Be careful when executing queries. Changes to the database cannot be undone easily.
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-play"></i> Execute Query
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="clearQuery()">
                                    <i class="fas fa-trash"></i> Clear
                                </button>
                            </div>
                            <div class="col-md-6 text-right">
                                <small class="text-muted">
                                    Tip: Use SELECT queries to view data safely
                                </small>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Query Templates -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Query Templates</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-primary btn-sm btn-block" 
                                    onclick="setQuery('SELECT * FROM documents LIMIT 10;')">
                                View Documents
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-primary btn-sm btn-block" 
                                    onclick="setQuery('SELECT * FROM users LIMIT 10;')">
                                View Users
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-primary btn-sm btn-block" 
                                    onclick="setQuery('SELECT * FROM categories;')">
                                View Categories
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-primary btn-sm btn-block" 
                                    onclick="setQuery('SHOW TABLES;')">
                                Show Tables
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-info btn-sm btn-block" 
                                    onclick="setQuery('SELECT COUNT(*) as total FROM documents;')">
                                Count Documents
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-info btn-sm btn-block" 
                                    onclick="setQuery('SELECT COUNT(*) as total FROM users;')">
                                Count Users
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-success btn-sm btn-block" 
                                    onclick="setQuery('SELECT * FROM download_history ORDER BY created_at DESC LIMIT 20;')">
                                Recent Downloads
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-secondary btn-sm btn-block" 
                                    onclick="setQuery('PRAGMA table_info(documents);')">
                                Table Structure
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Query Results -->
    @if(isset($results))
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Query Results</h6>
                </div>
                <div class="card-body">
                    @if(count($results) > 0)
                        <p class="text-muted mb-3">Found {{ count($results) }} result(s)</p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        @foreach(array_keys((array)$results[0]) as $column)
                                            <th>{{ $column }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($results as $row)
                                        <tr>
                                            @foreach((array)$row as $value)
                                                <td>
                                                    @if(is_null($value))
                                                        <em class="text-muted">NULL</em>
                                                    @elseif(is_bool($value))
                                                        {{ $value ? 'TRUE' : 'FALSE' }}
                                                    @else
                                                        {{ $value }}
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info" role="alert">
                            Query executed successfully but returned no results.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function setQuery(query) {
    document.getElementById('query').value = query;
}

function clearQuery() {
    document.getElementById('query').value = '';
}

// Auto-resize textarea
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('query');
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.max(200, this.scrollHeight) + 'px';
    });
});
</script>
@endsection