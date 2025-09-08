@extends('layouts.app')

@section('title', 'Database Migrations')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Database Migrations</h1>
        <a href="{{ route('admin.database.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Database
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            @if(session('output'))
                <hr>
                <pre class="mb-0">{{ session('output') }}</pre>
            @endif
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Migration Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Migration Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <form action="{{ route('admin.database.run-migration') }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="action" value="migrate">
                                <button type="submit" class="btn btn-success btn-block" 
                                        onclick="return confirm('Are you sure you want to run migrations?')">
                                    <i class="fas fa-play"></i> Run Migrations
                                </button>
                            </form>
                        </div>
                        <div class="col-md-4 mb-3">
                            <form action="{{ route('admin.database.run-migration') }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="action" value="rollback">
                                <button type="submit" class="btn btn-warning btn-block" 
                                        onclick="return confirm('Are you sure you want to rollback the last migration batch?')">
                                    <i class="fas fa-undo"></i> Rollback Last Batch
                                </button>
                            </form>
                        </div>
                        <div class="col-md-4 mb-3">
                            <button class="btn btn-info btn-block" onclick="location.reload()">
                                <i class="fas fa-sync"></i> Refresh Status
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Migrations -->
    @if(count($pendingMigrations) > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-left-warning shadow">
                <div class="card-header py-3 bg-warning">
                    <h6 class="m-0 font-weight-bold text-white">Pending Migrations</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning" role="alert">
                        <strong>Warning!</strong> You have {{ count($pendingMigrations) }} pending migration(s) that need to be run.
                    </div>
                    <ul class="list-unstyled">
                        @foreach($pendingMigrations as $migration)
                            <li class="mb-2">
                                <i class="fas fa-exclamation-triangle text-warning"></i> 
                                <code>{{ $migration }}</code>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Migration History -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Migration History</h6>
                </div>
                <div class="card-body">
                    @if($migrations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Migration</th>
                                        <th>Batch</th>
                                        <th>Executed At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($migrations as $migration)
                                    <tr>
                                        <td><code>{{ $migration->migration }}</code></td>
                                        <td>
                                            <span class="badge badge-primary">{{ $migration->batch }}</span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($migration->created_at ?? now())->format('Y-m-d H:i:s') }}
                                            </small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info" role="alert">
                            No migrations have been run yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.bg-warning {
    background-color: #f6c23e !important;
}
</style>
@endsection