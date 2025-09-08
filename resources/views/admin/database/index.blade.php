@extends('layouts.app')

@section('title', 'Database Management')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Database Management</h1>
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

    <div class="row">
        <!-- Database Info -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Database Type</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ strtoupper($dbConfig) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-database fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Tables -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Tables</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($tables) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-table fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Database Size -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Database Size</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ is_numeric($dbSize) ? number_format($dbSize / 1024, 2) . ' KB' : $dbSize }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hard-drive fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Migrations -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Migrations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($migrationStatus) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-code-branch fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <a href="{{ route('admin.database.tables') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-table"></i> View Tables
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="{{ route('admin.database.migrations') }}" class="btn btn-info btn-block">
                                <i class="fas fa-code-branch"></i> Migrations
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="{{ route('admin.database.seeders') }}" class="btn btn-success btn-block">
                                <i class="fas fa-seedling"></i> Seeders
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="{{ route('admin.database.query') }}" class="btn btn-warning btn-block">
                                <i class="fas fa-terminal"></i> Query
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <form action="{{ route('admin.database.backup') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-block">
                                    <i class="fas fa-download"></i> Backup
                                </button>
                            </form>
                        </div>
                        <div class="col-md-2 mb-3">
                            <form action="{{ route('admin.database.optimize') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-dark btn-block" onclick="return confirm('Are you sure you want to optimize the database?')">
                                    <i class="fas fa-rocket"></i> Optimize
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Database Connection Info -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Database Connection Details</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td class="font-weight-bold">Driver</td>
                                    <td>{{ $connection['driver'] ?? 'N/A' }}</td>
                                </tr>
                                @if(isset($connection['host']))
                                <tr>
                                    <td class="font-weight-bold">Host</td>
                                    <td>{{ $connection['host'] }}</td>
                                </tr>
                                @endif
                                @if(isset($connection['port']))
                                <tr>
                                    <td class="font-weight-bold">Port</td>
                                    <td>{{ $connection['port'] }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="font-weight-bold">Database</td>
                                    <td>{{ $connection['database'] ?? 'N/A' }}</td>
                                </tr>
                                @if(isset($connection['username']))
                                <tr>
                                    <td class="font-weight-bold">Username</td>
                                    <td>{{ $connection['username'] }}</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
</style>
@endsection