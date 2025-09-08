<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocumentType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug', 
        'allowed_extensions'
    ];

    protected $casts = [
        'allowed_extensions' => 'array'
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function isExtensionAllowed($extension)
    {
        return in_array(strtolower($extension), $this->allowed_extensions);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
