<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DatabaseController extends Controller
{
    public function index()
    {
        $dbConfig = config('database.default');
        $connection = config('database.connections.' . $dbConfig);
        
        $tables = $this->getTables();
        $dbSize = $this->getDatabaseSize();
        $migrationStatus = $this->getMigrationStatus();
        
        return view('admin.database.index', compact(
            'dbConfig',
            'connection', 
            'tables',
            'dbSize',
            'migrationStatus'
        ));
    }
    
    public function tables()
    {
        $tables = $this->getTables();
        $tableData = [];
        
        foreach ($tables as $table) {
            $rowCount = DB::table($table)->count();
            $columns = Schema::getColumns($table);
            
            $tableData[] = [
                'name' => $table,
                'rows' => $rowCount,
                'columns' => count($columns),
                'size' => $this->getTableSize($table)
            ];
        }
        
        return view('admin.database.tables', compact('tableData'));
    }
    
    public function showTable($table)
    {
        if (!in_array($table, $this->getTables())) {
            abort(404, 'Table not found');
        }
        
        $columns = Schema::getColumns($table);
        $data = DB::table($table)->paginate(50);
        
        return view('admin.database.table-detail', compact('table', 'columns', 'data'));
    }
    
    public function migrations()
    {
        $migrations = $this->getMigrationStatus();
        $pendingMigrations = $this->getPendingMigrations();
        
        return view('admin.database.migrations', compact('migrations', 'pendingMigrations'));
    }
    
    public function runMigration(Request $request)
    {
        try {
            if ($request->action === 'migrate') {
                Artisan::call('migrate', ['--force' => true]);
                $output = Artisan::output();
            } elseif ($request->action === 'rollback') {
                Artisan::call('migrate:rollback', ['--force' => true]);
                $output = Artisan::output();
            } else {
                return back()->with('error', 'Invalid migration action');
            }
            
            return back()->with('success', 'Migration completed successfully')
                        ->with('output', $output);
        } catch (\Exception $e) {
            return back()->with('error', 'Migration failed: ' . $e->getMessage());
        }
    }
    
    public function seeders()
    {
        $seedersPath = database_path('seeders');
        $seeders = [];
        
        if (File::exists($seedersPath)) {
            $files = File::files($seedersPath);
            foreach ($files as $file) {
                if ($file->getExtension() === 'php') {
                    $seeders[] = $file->getFilenameWithoutExtension();
                }
            }
        }
        
        return view('admin.database.seeders', compact('seeders'));
    }
    
    public function runSeeder(Request $request)
    {
        $request->validate([
            'seeder' => 'required|string'
        ]);
        
        try {
            if ($request->seeder === 'DatabaseSeeder') {
                Artisan::call('db:seed', ['--force' => true]);
            } else {
                Artisan::call('db:seed', [
                    '--class' => $request->seeder,
                    '--force' => true
                ]);
            }
            
            $output = Artisan::output();
            
            return back()->with('success', 'Seeder ran successfully')
                        ->with('output', $output);
        } catch (\Exception $e) {
            return back()->with('error', 'Seeder failed: ' . $e->getMessage());
        }
    }
    
    public function backup()
    {
        try {
            $dbConfig = config('database.default');
            $fileName = 'backup_' . date('Y_m_d_H_i_s') . '.sql';
            $backupPath = storage_path('app/backups/' . $fileName);
            
            if (!File::exists(dirname($backupPath))) {
                File::makeDirectory(dirname($backupPath), 0755, true);
            }
            
            if ($dbConfig === 'sqlite') {
                $dbPath = config('database.connections.sqlite.database');
                File::copy($dbPath, $backupPath);
            } else {
                return back()->with('error', 'Backup only supported for SQLite databases');
            }
            
            return response()->download($backupPath, $fileName);
        } catch (\Exception $e) {
            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }
    
    public function optimize()
    {
        try {
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');
            
            if (config('database.default') === 'sqlite') {
                DB::statement('VACUUM;');
                DB::statement('ANALYZE;');
            }
            
            return back()->with('success', 'Database and application optimized successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Optimization failed: ' . $e->getMessage());
        }
    }
    
    public function query(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'query' => 'required|string'
            ]);
            
            try {
                $query = trim($request->query);
                
                if (stripos($query, 'select') === 0) {
                    $results = DB::select($query);
                    return view('admin.database.query', compact('results', 'query'));
                } else {
                    $affected = DB::statement($query);
                    return back()->with('success', "Query executed. Rows affected: {$affected}");
                }
            } catch (\Exception $e) {
                return back()->with('error', 'Query failed: ' . $e->getMessage())
                            ->withInput();
            }
        }
        
        return view('admin.database.query');
    }
    
    private function getTables()
    {
        if (config('database.default') === 'sqlite') {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            return collect($tables)->pluck('name')->toArray();
        }
        
        // Get table names for MySQL
        $tables = DB::select('SHOW TABLES');
        $database = config('database.connections.mysql.database');
        return collect($tables)->pluck("Tables_in_{$database}")->toArray();
    }
    
    private function getDatabaseSize()
    {
        if (config('database.default') === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            return File::exists($dbPath) ? File::size($dbPath) : 0;
        }
        
        return 'N/A';
    }
    
    private function getTableSize($table)
    {
        if (config('database.default') === 'sqlite') {
            $result = DB::select("SELECT COUNT(*) as count FROM sqlite_master WHERE type='table' AND name=?", [$table]);
            return $result[0]->count ?? 0;
        }
        
        return 'N/A';
    }
    
    private function getMigrationStatus()
    {
        try {
            return DB::table('migrations')->orderBy('batch', 'desc')->get();
        } catch (\Exception $e) {
            return collect();
        }
    }
    
    private function getPendingMigrations()
    {
        try {
            $migrationFiles = File::files(database_path('migrations'));
            $runMigrations = DB::table('migrations')->pluck('migration')->toArray();
            
            $pending = [];
            foreach ($migrationFiles as $file) {
                $migrationName = pathinfo($file->getFilename(), PATHINFO_FILENAME);
                if (!in_array($migrationName, $runMigrations)) {
                    $pending[] = $migrationName;
                }
            }
            
            return $pending;
        } catch (\Exception $e) {
            return [];
        }
    }
}