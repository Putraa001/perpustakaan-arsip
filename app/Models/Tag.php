<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug'
    ];

    public function documents()
    {
        return $this->belongsToMany(Document::class, 'document_tags');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
