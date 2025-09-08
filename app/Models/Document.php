<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 
        'kode_surat',
        'description', 
        'original_filename', 
        'stored_filename',
        'file_path', 
        'file_size', 
        'mime_type', 
        'file_extension',
        'category_id', 
        'document_type_id', 
        'uploaded_by', 
        'upload_date', 
        'status',
        'tanggal_nonaktif',
        'download_count',
        'is_featured'
    ];

    protected $casts = [
        'upload_date' => 'date',
        'tanggal_nonaktif' => 'date',
        'is_featured' => 'boolean',
        'download_count' => 'integer',
        'file_size' => 'integer'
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

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }


    public function getFileSizeFormattedAttribute()
    {
        if ($this->file_size < 1024) {
            return $this->file_size . ' B';
        } elseif ($this->file_size < 1048576) {
            return round($this->file_size / 1024, 2) . ' KB';
        } else {
            return round($this->file_size / 1048576, 2) . ' MB';
        }
    }
}
