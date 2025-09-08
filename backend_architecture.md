# Arsitektur Backend Laravel - Aplikasi Manajemen Dokumen

## 1. Struktur Folder Laravel

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DocumentController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── DashboardController.php
│   │   │   └── UserController.php
│   │   ├── Api/
│   │   │   ├── DocumentController.php
│   │   │   └── SearchController.php
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   └── RegisterController.php
│   │   └── DocumentController.php (untuk user)
│   ├── Middleware/
│   │   ├── AdminMiddleware.php
│   │   └── RoleMiddleware.php
│   ├── Requests/
│   │   ├── DocumentUploadRequest.php
│   │   └── DocumentSearchRequest.php
│   └── Resources/
│       ├── DocumentResource.php
│       └── DocumentCollection.php
├── Models/
│   ├── User.php
│   ├── Document.php
│   ├── Category.php
│   ├── DocumentType.php
│   ├── Tag.php
│   └── DownloadHistory.php
├── Services/
│   ├── DocumentService.php
│   ├── FileUploadService.php
│   └── SearchService.php
└── Repositories/
    ├── DocumentRepository.php
    └── CategoryRepository.php
```

## 2. Models & Relationships

### User Model
```php
class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role'];
    
    public function documents()
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }
    
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
```

### Document Model
```php
class Document extends Model
{
    protected $fillable = [
        'title', 'description', 'original_filename', 'stored_filename',
        'file_path', 'file_size', 'mime_type', 'file_extension',
        'category_id', 'document_type_id', 'uploaded_by', 'level',
        'upload_date', 'status'
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }
    
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
    
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'document_tags');
    }
    
    public function downloadHistory()
    {
        return $this->hasMany(DownloadHistory::class);
    }
}
```

## 3. Services Layer

### DocumentService.php
```php
class DocumentService
{
    public function uploadDocument($request, $user)
    {
        // Handle file upload
        // Create document record
        // Update metadata
        // Return document instance
    }
    
    public function searchDocuments($filters)
    {
        // Build query with filters
        // Return paginated results
    }
    
    public function getDocumentStatistics()
    {
        // Count documents by category
        // Calculate storage usage
        // Return statistics array
    }
}
```

### FileUploadService.php
```php
class FileUploadService
{
    public function uploadFile($file, $directory = 'documents')
    {
        // Generate unique filename
        // Store file securely
        // Return file information
    }
    
    public function deleteFile($filePath)
    {
        // Remove file from storage
        // Clean up related records
    }
}
```

## 4. Repository Pattern

### DocumentRepository.php
```php
class DocumentRepository
{
    public function findByFilters($filters)
    {
        $query = Document::with(['category', 'documentType', 'uploader']);
        
        if (!empty($filters['search'])) {
            $query->where('title', 'LIKE', '%' . $filters['search'] . '%');
        }
        
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        
        if (!empty($filters['level'])) {
            $query->where('level', $filters['level']);
        }
        
        return $query->paginate(20);
    }
}
```

## 5. Middleware

### AdminMiddleware.php
```php
class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access');
        }
        
        return $next($request);
    }
}
```

## 6. Configuration

### config/filesystems.php
```php
'disks' => [
    'documents' => [
        'driver' => 'local',
        'root' => storage_path('app/documents'),
        'url' => env('APP_URL') . '/storage/documents',
        'visibility' => 'private',
    ],
]
```

### .env Configuration
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaanbkk
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=documents
MAX_UPLOAD_SIZE=10240
ALLOWED_FILE_TYPES=pdf,doc,docx,xls,xlsx,ppt,pptx
```