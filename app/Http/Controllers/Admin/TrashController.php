<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Category;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    public function documents()
    {
        $trashedDocuments = Document::onlyTrashed()->with(['category', 'uploader'])->paginate(20);
        
        return view('admin.trash.documents', compact('trashedDocuments'));
    }
    
    public function categories()
    {
        $trashedCategories = Category::onlyTrashed()->withCount('documents')->paginate(20);
        
        return view('admin.trash.categories', compact('trashedCategories'));
    }
    
    public function restoreDocument($id)
    {
        $document = Document::onlyTrashed()->findOrFail($id);
        $document->restore();
        
        return redirect()->back()->with('success', 'Dokumen berhasil dikembalikan dari sampah!');
    }
    
    public function restoreCategory($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();
        
        return redirect()->back()->with('success', 'Kategori berhasil dikembalikan dari sampah!');
    }
    
    public function forceDeleteDocument($id)
    {
        $document = Document::onlyTrashed()->findOrFail($id);
        
        // Delete physical file
        if ($document->file_path && \Storage::disk('public')->exists($document->file_path)) {
            \Storage::disk('public')->delete($document->file_path);
        }
        
        $document->forceDelete();
        
        return redirect()->back()->with('success', 'Dokumen berhasil dihapus permanen!');
    }
    
    public function forceDeleteCategory($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->forceDelete();
        
        return redirect()->back()->with('success', 'Kategori berhasil dihapus permanen!');
    }
}