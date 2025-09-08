@extends('layouts.app')

@section('title', 'Database Seeders')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Database Seeders</h1>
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

    <!-- Seeder Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Run Seeders</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning" role="alert">
                        <strong>Warning:</strong> Running seeders will insert data into your database. Make sure you understand what each seeder does before running it.
                    </div>
                    
                    <form action="{{ route('admin.database.run-seeder') }}" method="POST" class="mb-3">
                        @csrf
                        <div class="row">
                            <div class="col-md-8">
                                <select name="seeder" class="form-control" required>
                                    <option value="">Select a seeder to run</option>
                                    <option value="DatabaseSeeder">DatabaseSeeder (Run all seeders)</option>
                                    @foreach($seeders as $seeder)
                                        @if($seeder !== 'DatabaseSeeder')
                                            <option value="{{ $seeder }}">{{ $seeder }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-success" 
                                        onclick="return confirm('Are you sure you want to run this seeder?')">
                                    <i class="fas fa-play"></i> Run Seeder
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Seeders -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Available Seeders</h6>
                </div>
                <div class="card-body">
                    @if(count($seeders) > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Seeder Class</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($seeders as $seeder)
                                    <tr>
                                        <td><code>{{ $seeder }}</code></td>
                                        <td>
                                            @switch($seeder)
                                                @case('DatabaseSeeder')
                                                    <span class="text-primary">Runs all available seeders in sequence</span>
                                                    @break
                                                @case('UserSeeder')
                                                    <span class="text-info">Seeds the users table with sample data</span>
                                                    @break
                                                @case('CategorySeeder')
                                                    <span class="text-success">Seeds the categories table with default categories</span>
                                                    @break
                                                @case('DocumentTypeSeeder')
                                                    <span class="text-warning">Seeds the document_types table with default types</span>
                                                    @break
                                                @default
                                                    <span class="text-muted">Custom seeder class</span>
                                            @endswitch
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.database.run-seeder') }}" method="POST" style="display: inline;">
                                                @csrf
                                                <input type="hidden" name="seeder" value="{{ $seeder }}">
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        onclick="return confirm('Are you sure you want to run {{ $seeder }}?')">
                                                    <i class="fas fa-play"></i> Run
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info" role="alert">
                            <strong>No seeders found.</strong> Create seeder classes in the <code>database/seeders</code> directory.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Seeder Information -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">About Seeders</h6>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold">What are Database Seeders?</h6>
                    <p class="mb-3">
                        Database seeders are classes that populate your database with sample or initial data. 
                        They are useful for testing, development, or setting up default data for your application.
                    </p>

                    <h6 class="font-weight-bold">Common Use Cases:</h6>
                    <ul class="mb-3">
                        <li><strong>Development:</strong> Add sample data for testing features</li>
                        <li><strong>Production:</strong> Set up default categories, user roles, or system data</li>
                        <li><strong>Testing:</strong> Create consistent test data for automated tests</li>
                    </ul>

                    <div class="alert alert-info" role="alert">
                        <strong>Tip:</strong> Always backup your database before running seeders in production!
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection