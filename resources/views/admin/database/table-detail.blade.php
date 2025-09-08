@extends('layouts.app')

@section('title', 'Table: ' . $table)

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Table: <code>{{ $table }}</code></h1>
        <a href="{{ route('admin.database.tables') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Tables
        </a>
    </div>

    <!-- Table Structure -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Table Structure</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Column</th>
                                    <th>Type</th>
                                    <th>Nullable</th>
                                    <th>Default</th>
                                    <th>Key</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($columns as $column)
                                <tr>
                                    <td><code>{{ $column['name'] }}</code></td>
                                    <td>{{ $column['type_name'] }}</td>
                                    <td>
                                        @if($column['nullable'])
                                            <span class="badge badge-warning">YES</span>
                                        @else
                                            <span class="badge badge-success">NO</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(is_null($column['default']))
                                            <em class="text-muted">NULL</em>
                                        @else
                                            <code>{{ $column['default'] }}</code>
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($column['primary']) && $column['primary'])
                                            <span class="badge badge-primary">PRIMARY</span>
                                        @endif
                                        @if(isset($column['unique']) && $column['unique'])
                                            <span class="badge badge-info">UNIQUE</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Data -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Table Data ({{ $data->total() }} records)</h6>
                    <small class="text-muted">Showing {{ $data->count() }} of {{ $data->total() }} records</small>
                </div>
                <div class="card-body">
                    @if($data->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        @foreach(array_keys((array)$data->first()) as $column)
                                            <th>{{ $column }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data as $row)
                                        <tr>
                                            @foreach((array)$row as $value)
                                                <td>
                                                    @if(is_null($value))
                                                        <em class="text-muted">NULL</em>
                                                    @elseif(is_bool($value))
                                                        {{ $value ? 'TRUE' : 'FALSE' }}
                                                    @elseif(strlen($value) > 50)
                                                        <span title="{{ $value }}">
                                                            {{ Str::limit($value, 50) }}
                                                        </span>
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

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $data->links() }}
                        </div>
                    @else
                        <div class="alert alert-info" role="alert">
                            <strong>No data found</strong> in this table.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection